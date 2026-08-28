const http = require('http');
const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const CHROME_PATH = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const PORT = 9222;
const TARGET_URL = 'http://127.0.0.1:3015';
const OUTPUT_DIR = path.join(__dirname, 'screenshots');

if (!fs.existsSync(OUTPUT_DIR)) {
  fs.mkdirSync(OUTPUT_DIR, { recursive: true });
}

function sleep(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

function getJson(url) {
  return new Promise((resolve, reject) => {
    http.get(url, (res) => {
      let data = '';
      res.on('data', chunk => data += chunk);
      res.on('end', () => {
        try {
          resolve(JSON.parse(data));
        } catch (e) {
          reject(e);
        }
      });
    }).on('error', reject);
  });
}

class CDPClient {
  constructor(wsUrl) {
    this.wsUrl = wsUrl;
    this.ws = null;
    this.id = 1;
    this.callbacks = new Map();
  }

  connect() {
    return new Promise((resolve, reject) => {
      this.ws = new WebSocket(this.wsUrl);
      this.ws.onopen = () => resolve();
      this.ws.onerror = (err) => reject(err);
      this.ws.onmessage = (event) => {
        const msg = JSON.parse(event.data);
        if (msg.id && this.callbacks.has(msg.id)) {
          const cb = this.callbacks.get(msg.id);
          this.callbacks.delete(msg.id);
          if (msg.error) cb.reject(new Error(msg.error.message));
          else cb.resolve(msg.result);
        }
      };
    });
  }

  send(method, params = {}) {
    return new Promise((resolve, reject) => {
      const id = this.id++;
      this.callbacks.set(id, { resolve, reject });
      this.ws.send(JSON.stringify({ id, method, params }));
    });
  }

  close() {
    if (this.ws) this.ws.close();
  }
}

async function runAudit() {
  console.log('Launching Headless Chrome for mobile audit...');
  const chromeProcess = spawn(CHROME_PATH, [
    '--headless=new',
    `--remote-debugging-port=${PORT}`,
    '--disable-gpu',
    '--no-sandbox',
    '--user-data-dir=C:\\temp\\chrome-mobile-audit',
    'about:blank'
  ]);

  // Wait for Chrome remote debugging port to be ready
  let version = null;
  for (let i = 0; i < 30; i++) {
    await sleep(300);
    try {
      version = await getJson(`http://127.0.0.1:${PORT}/json/version`);
      if (version && version.webSocketDebuggerUrl) break;
    } catch (e) {}
  }

  if (!version || !version.webSocketDebuggerUrl) {
    console.error('Failed to connect to Chrome debugging port');
    chromeProcess.kill();
    process.exit(1);
  }

  // Query /json/list to find the open page or create target via browser WS
  const targets = await getJson(`http://127.0.0.1:${PORT}/json/list`);
  let pageTarget = targets.find(t => t.type === 'page');
  
  if (!pageTarget) {
    // Connect to browser target to create a page
    const browserClient = new CDPClient(version.webSocketDebuggerUrl);
    await browserClient.connect();
    const created = await browserClient.send('Target.createTarget', { url: TARGET_URL });
    const targetInfo = await getJson(`http://127.0.0.1:${PORT}/json/list`);
    pageTarget = targetInfo.find(t => t.id === created.targetId);
    browserClient.close();
  }

  const client = new CDPClient(pageTarget.webSocketDebuggerUrl);
  await client.connect();

  await client.send('Page.enable');
  await client.send('DOM.enable');

  const viewports = [
    { name: 'iphone-14-390', width: 390, height: 844, scale: 2 },
    { name: 'iphone-se-375', width: 375, height: 667, scale: 2 },
    { name: 'ipad-tablet-768', width: 768, height: 1024, scale: 2 }
  ];

  for (const vp of viewports) {
    console.log(`\n========================================`);
    console.log(`Auditing Viewport: ${vp.name} (${vp.width}x${vp.height})`);
    console.log(`========================================`);

    await client.send('Emulation.setDeviceMetricsOverride', {
      width: vp.width,
      height: vp.height,
      deviceScaleFactor: vp.scale,
      mobile: vp.width < 768
    });

    await client.send('Page.navigate', { url: TARGET_URL });
    await sleep(2000); // Allow fonts, animations, layout to settle

    // 1. Audit Horizontal Overflow
    const overflowReport = await client.send('Runtime.evaluate', {
      expression: `
        (() => {
          const docWidth = document.documentElement.clientWidth;
          const scrollWidth = document.documentElement.scrollWidth;
          const overflowing = [];

          const allElements = document.querySelectorAll('*');
          for (const el of allElements) {
            const rect = el.getBoundingClientRect();
            if (rect.right > docWidth + 1) {
              overflowing.push({
                tag: el.tagName.toLowerCase(),
                id: el.id,
                className: typeof el.className === 'string' ? el.className.slice(0, 50) : '',
                right: Math.round(rect.right),
                width: Math.round(rect.width),
                overflowAmount: Math.round(rect.right - docWidth)
              });
            }
          }

          return {
            docWidth,
            scrollWidth,
            hasHorizontalScroll: scrollWidth > docWidth,
            overflowCount: overflowing.length,
            topOverflowing: overflowing.slice(0, 15)
          };
        })()
      `,
      returnByValue: true
    });

    console.log('Horizontal Overflow Status:', JSON.stringify(overflowReport.result.value, null, 2));

    // 2. Capture Section-by-Section Screenshots
    const sections = ['hero', 'process', 'services', 'capabilities', 'portfolio', 'why-us', 'testimonials', 'blog', 'cta', 'footer'];
    
    for (const secId of sections) {
      const elBox = await client.send('Runtime.evaluate', {
        expression: `
          (() => {
            const el = document.getElementById('${secId}') || document.querySelector('${secId}');
            if (!el) return null;
            el.scrollIntoView({ block: 'start', behavior: 'instant' });
            window.scrollBy(0, -70); // account for fixed sticky header
            const rect = el.getBoundingClientRect();
            return {
              x: Math.max(0, rect.x),
              y: Math.max(0, window.scrollY + rect.top),
              width: rect.width,
              height: rect.height
            };
          })()
        `,
        returnByValue: true
      });

      if (elBox.result.value) {
        await sleep(600); // Allow render/scroll
        const secShot = await client.send('Page.captureScreenshot', {
          format: 'png',
          captureBeyondViewport: false
        });
        const secFile = path.join(OUTPUT_DIR, `${vp.name}-${secId}.png`);
        fs.writeFileSync(secFile, Buffer.from(secShot.data, 'base64'));
        console.log(`Captured: ${secFile}`);
      }
    }
  }

  client.close();
  chromeProcess.kill();
  console.log('\nAudit complete!');
}

runAudit().catch(err => {
  console.error('Error during audit:', err);
  process.exit(1);
});

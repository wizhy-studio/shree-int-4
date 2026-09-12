const http = require('http');
const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const CHROME_PATH = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const PORT = 9224;
const TARGET_URL = 'http://127.0.0.1:3015';
const OUTPUT_DIR = path.join(__dirname, 'screenshots');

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
          if (msg.error) cb.reject(msg.error);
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

async function testViewport(client, width, height, vpName) {
  console.log(`\nTesting ${vpName} (${width}x${height})...`);
  await client.send('Emulation.setDeviceMetricsOverride', {
    width,
    height,
    deviceScaleFactor: 2,
    mobile: width < 768
  });

  await client.send('Page.navigate', { url: TARGET_URL });
  // Wait until document is ready
  for (let i = 0; i < 30; i++) {
    const readyState = await client.send('Runtime.evaluate', { expression: 'document.readyState' });
    if (readyState.result.value === 'complete') break;
    await sleep(200);
  }
  await sleep(1000);

  // Click the Living Room button
  console.log('Clicking Living Room pill...');
  const clickRes = await client.send('Runtime.evaluate', {
    expression: `
      (() => {
        const preloader = document.getElementById('preloader');
        if (preloader) preloader.remove();
        const livingPill = document.querySelector('.hero-pill[data-category="living"]');
        if (livingPill) {
          livingPill.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, view: window }));
          return { found: true, text: livingPill.textContent, active: livingPill.classList.contains('active') };
        }
        return { found: false };
      })()
    `,
    returnByValue: true
  });
  console.log('Click result:', clickRes.result.value);

  // Wait for 350ms fade transition + 1000ms render
  await sleep(1500);

  const heroStatus = await client.send('Runtime.evaluate', {
    expression: `
      (() => {
        const bgImg = document.getElementById('heroBgImg');
        const deskWebp = document.getElementById('heroBgDesktopWebp');
        const mobWebp = document.getElementById('heroBgMobileWebp');
        const activePill = document.querySelector('.hero-pill.active');
        return {
          activeCategory: activePill ? activePill.getAttribute('data-category') : null,
          currentImgSrc: bgImg ? bgImg.src : null,
          currentImgCurrentSrc: bgImg ? bgImg.currentSrc : null,
          desktopWebpSrcset: deskWebp ? deskWebp.srcset : null,
          mobileWebpSrcset: mobWebp ? mobWebp.srcset : null
        };
      })()
    `,
    returnByValue: true
  });

  console.log('Hero Status after clicking Living Room:', JSON.stringify(heroStatus.result.value, null, 2));

  // Capture screenshot
  const shot = await client.send('Page.captureScreenshot', { format: 'png' });
  const filename = path.join(OUTPUT_DIR, `${vpName}-living-room-clicked.png`);
  fs.writeFileSync(filename, Buffer.from(shot.data, 'base64'));
  console.log(`Captured screenshot: ${filename}`);

  return heroStatus.result.value;
}

async function main() {
  const os = require('os');
  const tmpDir = fs.mkdtempSync(path.join(os.tmpdir(), 'chrome-test-'));
  const chrome = spawn(CHROME_PATH, [
    '--headless=new',
    '--remote-debugging-port=' + PORT,
    '--user-data-dir=' + tmpDir,
    '--no-first-run',
    '--no-default-browser-check',
    '--disable-gpu',
    'about:blank'
  ]);

  let targets = null;
  for (let i = 0; i < 10; i++) {
    await sleep(500);
    try {
      targets = await getJson(`http://127.0.0.1:${PORT}/json/list`);
      if (targets && targets.length) break;
    } catch (e) {}
  }
  if (!targets) throw new Error('Could not connect to Chrome debugging port');
  const pageTarget = targets.find(t => t.type === 'page') || targets[0];
  const client = new CDPClient(pageTarget.webSocketDebuggerUrl);
  await client.connect();

  await client.send('Page.enable');
  await client.send('Runtime.enable');

  // Test Desktop
  const deskResult = await testViewport(client, 1440, 900, 'desktop-1440');
  
  // Test Mobile
  const mobResult = await testViewport(client, 390, 844, 'iphone-14-390');

  client.close();
  chrome.kill();

  console.log('\nVerification Summary:');
  console.log('Desktop srcset:', deskResult.desktopWebpSrcset);
  console.log('Mobile srcset:', mobResult.mobileWebpSrcset);
  const passed = deskResult.desktopWebpSrcset.includes('Living_Room') && mobResult.mobileWebpSrcset.includes('Living_Room');
  console.log('TEST PASSED:', passed);
  if (!passed) {
    process.exit(1);
  }
}

main().catch(err => {
  console.error(err);
  process.exit(1);
});

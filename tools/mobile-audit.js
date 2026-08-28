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

    // --- Specific Verification 1: Mobile Drawer & Action Buttons ---
    console.log(`\n--- Testing Mobile Drawer on ${vp.name} ---`);
    await client.send('Runtime.evaluate', {
      expression: `
        document.querySelector('.header__hamburger').click();
      `
    });
    await sleep(500);

    const drawerStatus = await client.send('Runtime.evaluate', {
      expression: `
        (() => {
          const drawer = document.querySelector('.mobile-drawer');
          const actions = document.querySelector('.mobile-drawer__actions');
          const btns = Array.from(actions ? actions.querySelectorAll('.mobile-action-btn') : []);
          const vh = window.innerHeight;
          const btnInfo = btns.map(b => {
            const r = b.getBoundingClientRect();
            return { text: b.textContent.trim(), top: r.top, bottom: r.bottom, visible: r.bottom <= vh && r.top >= 0 };
          });
          return {
            isOpen: drawer.classList.contains('mobile-drawer--open'),
            buttonCount: btns.length,
            buttons: btnInfo,
            allButtonsVisible: btnInfo.every(b => b.visible)
          };
        })()
      `,
      returnByValue: true
    });
    console.log('Drawer Status:', JSON.stringify(drawerStatus.result.value, null, 2));

    const drawerShot = await client.send('Page.captureScreenshot', { format: 'png' });
    fs.writeFileSync(path.join(OUTPUT_DIR, `${vp.name}-drawer-open.png`), Buffer.from(drawerShot.data, 'base64'));
    console.log(`Captured drawer screenshot: ${vp.name}-drawer-open.png`);

    // Close drawer using close button
    await client.send('Runtime.evaluate', {
      expression: `
        const closeBtn = document.getElementById('mobileDrawerClose');
        if (closeBtn) closeBtn.click();
        else document.querySelector('.header__hamburger').click();
      `
    });
    await sleep(400);

    // --- Specific Verification 2: Service Card Click (Must NOT open modal) ---
    console.log(`\n--- Testing Service Card Click on ${vp.name} ---`);
    const modalBeforeClick = await client.send('Runtime.evaluate', {
      expression: `document.getElementById('enquiryModal').classList.contains('modal--open')`,
      returnByValue: true
    });

    await client.send('Runtime.evaluate', {
      expression: `
        const firstCard = document.querySelector('.services-grid__card');
        if (firstCard) firstCard.click();
      `
    });
    await sleep(300);

    const modalAfterClick = await client.send('Runtime.evaluate', {
      expression: `document.getElementById('enquiryModal').classList.contains('modal--open')`,
      returnByValue: true
    });
    console.log(`Service card click test: Modal open before = ${modalBeforeClick.result.value}, Modal open after = ${modalAfterClick.result.value} (Expected: false)`);

    // --- Specific Verification 3: Testimonials Stacking Cards on Scroll ---
    console.log(`\n--- Testing Testimonials Stacking on ${vp.name} ---`);
    await client.send('Runtime.evaluate', {
      expression: `
        const testSec = document.getElementById('testimonials');
        if (testSec) {
          testSec.scrollIntoView({ block: 'start', behavior: 'instant' });
          window.scrollBy(0, 320); // scroll into the stacking cards
        }
      `
    });
    await sleep(500);

    const stackingStatus = await client.send('Runtime.evaluate', {
      expression: `
        (() => {
          const cards = Array.from(document.querySelectorAll('.stack-card'));
          return cards.map((c, i) => {
            const r = c.getBoundingClientRect();
            const comp = window.getComputedStyle(c);
            return {
              card: i + 1,
              position: comp.position,
              topCss: comp.top,
              rectTop: Math.round(r.top),
              rectBottom: Math.round(r.bottom)
            };
          });
        })()
      `,
      returnByValue: true
    });
    console.log('Stacking Cards Status on Scroll:', JSON.stringify(stackingStatus.result.value, null, 2));

    const stackShot = await client.send('Page.captureScreenshot', { format: 'png' });
    fs.writeFileSync(path.join(OUTPUT_DIR, `${vp.name}-testimonials-stacked.png`), Buffer.from(stackShot.data, 'base64'));
    console.log(`Captured: ${vp.name}-testimonials-stacked.png`);

    // --- Specific Verification 4: Floating Action Buttons De-Collision ---
    console.log(`\n--- Testing Floating Action Buttons Collision on ${vp.name} ---`);
    const fabStatus = await client.send('Runtime.evaluate', {
      expression: `
        (() => {
          const wa = document.querySelector('.side-rail__link--whatsapp');
          const email = document.querySelector('.side-rail__link--email');
          const scrollTop = document.querySelector('.scroll-top');

          const getR = el => el ? el.getBoundingClientRect() : null;
          const rWa = getR(wa);
          const rEmail = getR(email);
          const rScroll = getR(scrollTop);

          const intersects = (a, b) => {
            if (!a || !b) return false;
            return !(a.right < b.left || a.left > b.right || a.bottom < b.top || a.top > b.bottom);
          };

          return {
            wa: rWa ? { x: Math.round(rWa.x), y: Math.round(rWa.y), w: Math.round(rWa.width), h: Math.round(rWa.height) } : null,
            email: rEmail ? { x: Math.round(rEmail.x), y: Math.round(rEmail.y), w: Math.round(rEmail.width), h: Math.round(rEmail.height) } : null,
            scrollTop: rScroll ? { x: Math.round(rScroll.x), y: Math.round(rScroll.y), w: Math.round(rScroll.width), h: Math.round(rScroll.height) } : null,
            waEmailOverlap: intersects(rWa, rEmail),
            waScrollOverlap: intersects(rWa, rScroll),
            emailScrollOverlap: intersects(rEmail, rScroll)
          };
        })()
      `,
      returnByValue: true
    });
    console.log('Floating Action Buttons Status:', JSON.stringify(fabStatus.result.value, null, 2));
  }

  client.close();
  chromeProcess.kill();
  console.log('\nAudit complete!');
}

runAudit().catch(err => {
  console.error('Error during audit:', err);
  process.exit(1);
});

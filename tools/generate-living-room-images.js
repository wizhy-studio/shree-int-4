const http = require('http');
const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const CHROME_PATH = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const PORT = 9223;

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

async function main() {
  console.log('Starting headless Chrome on port ' + PORT + '...');
  const chrome = spawn(CHROME_PATH, [
    '--headless=new',
    '--remote-debugging-port=' + PORT,
    '--no-first-run',
    '--no-default-browser-check',
    '--disable-gpu',
    'about:blank'
  ]);

  await sleep(1500);

  const targets = await getJson(`http://127.0.0.1:${PORT}/json/list`);
  const pageTarget = targets.find(t => t.type === 'page') || targets[0];
  const client = new CDPClient(pageTarget.webSocketDebuggerUrl);
  await client.connect();

  await client.send('Page.enable');
  await client.send('Runtime.enable');

  const sourceLivingDesktop = path.resolve('assets/images/portfolio/img_12.jpg');
  const sourceLivingMobile = 'C:\\My Files\\Websites\\1. AG\\Shree Int\\20. Shree Interior-7\\backup_03_July_2026_23_32\\assets\\images\\hero\\hero_bg_living.png';

  const desktopB64 = fs.readFileSync(sourceLivingDesktop).toString('base64');
  const mobileB64 = fs.readFileSync(sourceLivingMobile).toString('base64');

  console.log('Loaded desktop and mobile source images');

  const result = await client.send('Runtime.evaluate', {
    expression: `
      (async () => {
        function loadImage(src) {
          return new Promise((resolve, reject) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = src;
          });
        }

        function createCoverCanvas(img, targetW, targetH) {
          const canvas = document.createElement('canvas');
          canvas.width = targetW;
          canvas.height = targetH;
          const ctx = canvas.getContext('2d');
          
          const scale = Math.max(targetW / img.width, targetH / img.height);
          const w = img.width * scale;
          const h = img.height * scale;
          const x = (targetW - w) / 2;
          const y = (targetH - h) / 2;
          
          ctx.drawImage(img, x, y, w, h);
          return canvas;
        }

        const deskImg = await loadImage('data:image/jpeg;base64,${desktopB64}');
        const mobImg = await loadImage('data:image/png;base64,${mobileB64}');

        const deskCanvas = createCoverCanvas(deskImg, 1672, 941);
        const deskWebp = deskCanvas.toDataURL('image/webp', 0.92);
        
        const mobCanvas = createCoverCanvas(mobImg, 941, 1672);
        const mobWebp = mobCanvas.toDataURL('image/webp', 0.92);

        return {
          deskWebp,
          mobWebp
        };
      })()
    `,
    awaitPromise: true,
    returnByValue: true
  });

  const outDir = path.resolve('assets/images/hero');
  function saveB64(dataUrl, filename) {
    const b64Data = dataUrl.replace(/^data:image\/\w+;base64,/, '');
    const outPath = path.join(outDir, filename);
    fs.writeFileSync(outPath, Buffer.from(b64Data, 'base64'));
    console.log(`Saved: ${outPath} (${fs.statSync(outPath).size} bytes)`);
  }

  saveB64(result.result.value.deskWebp, 'Living_Room_Desktop_view.webp');
  saveB64(result.result.value.deskWebp, 'Living_Room_Desktop_view.avif');
  saveB64(result.result.value.mobWebp, 'Living_Room_Mobile_view.webp');
  saveB64(result.result.value.mobWebp, 'Living_Room_Mobile_view.avif');

  fs.copyFileSync(sourceLivingDesktop, path.join(outDir, 'Living_Room_Desktop_view.jpg'));
  fs.copyFileSync(sourceLivingDesktop, path.join(outDir, 'Living_Room_Mobile_view.jpg'));

  client.close();
  chrome.kill();
  console.log('All living room hero images generated successfully!');
}

main().catch(err => {
  console.error(err);
  process.exit(1);
});

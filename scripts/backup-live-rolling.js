#!/usr/bin/env node
/**
 * Online Rolling 30 FIFO Backup for shreeinterior.org (shree-hostinger)
 * Usage: node scripts/backup-live-rolling.js "<short_description>"
 */
const { execFileSync } = require('child_process');

const SSH_HOST = 'shree-hostinger';
const REMOTE_BACKUP_DIR = '/home/u594566318/backups';
const REMOTE_THEME_PARENT = '/home/u594566318/domains/shreeinterior.org/public_html/wp-content/themes';
const THEME_DIR_NAME = 'shree-interior-ag';
const MAX_BACKUPS = 30;

const rawDesc = process.argv[2] || 'manual_backup';
const desc = rawDesc.toLowerCase().replace(/[^a-z0-9_-]+/g, '_').replace(/^_+|_+$/g, '');
const dateStr = new Date().toISOString().slice(0, 10);

function sshRun(cmd) {
  return execFileSync('ssh', [SSH_HOST, cmd], { encoding: 'utf8' }).trim();
}

try {
  // 1. Ensure off-webroot backups directory exists
  sshRun(`mkdir -p ${REMOTE_BACKUP_DIR}`);

  // 2. Scan existing backups for _v(\d+).zip to auto-increment version
  const existing = sshRun(`ls -1 ${REMOTE_BACKUP_DIR} 2>/dev/null || true`);
  let maxVer = 0;
  for (const line of existing.split(/\r?\n/)) {
    const m = line.match(/_v(\d+)\.zip$/);
    if (m) {
      const v = parseInt(m[1], 10);
      if (v > maxVer) maxVer = v;
    }
  }
  const nextVer = String(maxVer + 1).padStart(2, '0');
  const zipName = `live_backup_${dateStr}_${desc}_v${nextVer}.zip`;
  const zipPath = `${REMOTE_BACKUP_DIR}/${zipName}`;

  // 3. Fast server-side compression
  sshRun(`cd ${REMOTE_THEME_PARENT} && zip -rq ${zipPath} ${THEME_DIR_NAME}`);

  // 4. Verify created archive
  const verify = sshRun(`ls -lh ${zipPath}`);
  console.log(`Created: ${verify}`);

  // 5. Rolling 30 FIFO retention
  const allBackups = sshRun(`ls -1t ${REMOTE_BACKUP_DIR}/live_backup_*.zip 2>/dev/null || true`)
    .split(/\r?\n/)
    .filter(Boolean);

  if (allBackups.length > MAX_BACKUPS) {
    const toDelete = allBackups.slice(MAX_BACKUPS);
    sshRun(`rm -f ${toDelete.join(' ')}`);
    console.log(`Pruned ${toDelete.length} old backup(s) (keeping latest ${MAX_BACKUPS}).`);
  }
  console.log(`Total backups on Hostinger: ${Math.min(allBackups.length, MAX_BACKUPS)}/${MAX_BACKUPS}`);
} catch (err) {
  console.error('Backup failed:', err.message);
  process.exit(1);
}

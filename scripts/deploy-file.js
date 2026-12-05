#!/usr/bin/env node
/**
 * Single-File Deployment + Remote Syntax Verification for shreeinterior.org
 * Usage: node scripts/deploy-file.js <local_path_inside_shree-interior-ag>
 * Example: node scripts/deploy-file.js shree-interior-ag/header.php
 */
const { execFileSync } = require('child_process');
const path = require('path');

const SSH_HOST = 'shree-hostinger';
const REMOTE_THEME_ROOT = '/home/u594566318/domains/shreeinterior.org/public_html/wp-content/themes/shree-interior-ag';

const localFile = process.argv[2];
if (!localFile) {
  console.error('Usage: node scripts/deploy-file.js <path/to/file>');
  process.exit(1);
}

const normalized = localFile.replace(/\\/g, '/');
const prefix = 'shree-interior-ag/';
if (!normalized.startsWith(prefix)) {
  console.error(`File must be inside ${prefix}`);
  process.exit(1);
}

const relPath = normalized.slice(prefix.length);
const remoteFile = `${REMOTE_THEME_ROOT}/${relPath}`;

try {
  execFileSync('scp', [localFile, `${SSH_HOST}:${remoteFile}`], { stdio: 'inherit' });
  console.log(`Deployed: ${relPath} -> ${SSH_HOST}:${remoteFile}`);

  if (path.extname(relPath) === '.php') {
    const out = execFileSync('ssh', [SSH_HOST, `php -l ${remoteFile}`], { encoding: 'utf8' }).trim();
    console.log(out);
  } else if (path.extname(relPath) === '.js') {
    execFileSync('node', ['--check', localFile], { stdio: 'inherit' });
    console.log(`node --check passed: ${localFile}`);
  }
} catch (err) {
  console.error('Deploy failed:', err.message);
  process.exit(1);
}

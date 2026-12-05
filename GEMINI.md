# Shree Interior (`shreeinterior.org`) — Workspace Rules

1. **Always consult `.agents/rules/PROJECT_LANDSCAPE.md` first** before searching or editing files. Jump directly to the mapped file and line range.
2. **Keep minified & source files synced**: `index.html` loads `css/style.min.css` and `js/main.min.js`. Always keep `css/style.css` ↔ `css/style.min.css` and `js/main.js` ↔ `js/main.min.js` in sync.
3. **Never search excluded folders**: `Archive/`, `backup_*/`, `Hero_section_images/`, `tools/`, `can be deleted/`, `node_modules/`, and media/archive files.
4. **Online Rolling 30 FIFO Backup & Single-File Deploy**: Before any modification or deployment, run `node scripts/backup-live-rolling.js "<short_description>"` (stores off-webroot in `/home/u594566318/backups/` on `shree-hostinger`, keeping latest 30) and ensure a local Git snapshot. Deploy modified theme files with `node scripts/deploy-file.js <file>`.
5. **Update `.agents/CHANGELOG.md`** and **output the `🛡️ Safety & Execution Summary` card** at the end of every execution.

import { execSync, spawn } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';

const rootDir = process.cwd();
const dbPath = path.join(rootDir, 'database', 'e2e.sqlite');

if (!fs.existsSync(dbPath)) {
  fs.writeFileSync(dbPath, '');
}

const env = {
  ...process.env,
  APP_ENV: 'local',
  DB_CONNECTION: 'sqlite',
  DB_DATABASE: dbPath,
  SESSION_DRIVER: 'file',
  CACHE_STORE: 'file',
  MAIL_MAILER: 'log',
};

execSync('php artisan migrate:fresh --seed --force', { stdio: 'inherit', env });

const server = spawn('php', ['artisan', 'serve', '--host=127.0.0.1', '--port=8088'], {
  stdio: 'inherit',
  env,
});

const shutdown = () => {
  server.kill();
  process.exit(0);
};

process.on('SIGINT', shutdown);
process.on('SIGTERM', shutdown);
server.on('exit', (code) => process.exit(code ?? 0));

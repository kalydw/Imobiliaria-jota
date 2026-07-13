'use strict';

// Entrypoint do site Jota Imoveis (Node.js / Express + SQLite).
const app = require('./src/app');
const config = require('./src/config');

const server = app.listen(config.PORT, config.HOST, () => {
  console.log(`[jota] ouvindo em http://${config.HOST}:${config.PORT} (env=${config.NODE_ENV})`);
});

function shutdown(sig) {
  console.log(`\n[jota] ${sig} recebido, encerrando...`);
  server.close(() => process.exit(0));
  setTimeout(() => process.exit(0), 3000).unref();
}
process.on('SIGINT', () => shutdown('SIGINT'));
process.on('SIGTERM', () => shutdown('SIGTERM'));

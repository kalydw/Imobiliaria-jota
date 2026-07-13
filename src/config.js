'use strict';

const path = require('path');

const ROOT = path.join(__dirname, '..');

module.exports = {
  ROOT,
  PORT: parseInt(process.env.PORT || '8787', 10),
  HOST: process.env.HOST || '0.0.0.0',
  NODE_ENV: process.env.NODE_ENV || 'production',

  // URL pública (definida pelo Nginx Proxy Manager). Vazio = deriva do request.
  BASE_URL: (process.env.BASE_URL || '').replace(/\/+$/, ''),

  SESSION_SECRET: process.env.SESSION_SECRET || 'troque-este-segredo-em-producao',

  DB_PATH: process.env.DB_PATH || path.join(ROOT, 'data', 'jota.db'),

  UPLOAD_DIR: path.join(ROOT, 'uploads'),
  UPLOAD_IMOVEIS: path.join(ROOT, 'uploads', 'imoveis'),
  UPLOAD_SITE: path.join(ROOT, 'uploads', 'site'),
  MAX_IMAGE_BYTES: 5 * 1024 * 1024,

  // Contato / marca (espelha os valores fixos do site PHP).
  WHATSAPP: process.env.WHATSAPP || '5581981547659',
  INSTAGRAM: 'https://www.instagram.com/imoveisjotacde/',

  // Senha do admin no primeiro seed. TROQUE depois de publicar.
  SEED_ADMIN_USER: 'admin',
  SEED_ADMIN_PASSWORD: process.env.SEED_ADMIN_PASSWORD || 'Trocar@123',
};

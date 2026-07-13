'use strict';

const path = require('path');
const express = require('express');
const session = require('express-session');
const SqliteStore = require('better-sqlite3-session-store')(session);

const config = require('./config');
const db = require('./db');
const mw = require('./middleware');

const app = express();

// Atrás do Nginx Proxy Manager.
app.set('trust proxy', 1);

app.set('view engine', 'ejs');
app.set('views', path.join(config.ROOT, 'views'));

// Estáticos (CSS/JS/imagens e uploads).
const staticOpts = { maxAge: '7d' };
app.use('/assets', express.static(path.join(config.ROOT, 'assets'), staticOpts));
app.use('/uploads', express.static(config.UPLOAD_DIR, staticOpts));
app.get('/robots.txt', (req, res) => res.sendFile(path.join(config.ROOT, 'robots.txt')));
app.get('/sitemap.xml', (req, res) => res.sendFile(path.join(config.ROOT, 'sitemap.xml')));
app.get('/favicon.ico', (req, res) => res.sendFile(path.join(config.ROOT, 'assets', 'icons', 'favicon.png')));

app.use(express.urlencoded({ extended: true, limit: '2mb' }));

app.use(session({
  store: new SqliteStore({ client: db, expired: { clear: true, intervalMs: 900000 } }),
  secret: config.SESSION_SECRET,
  resave: false,
  saveUninitialized: false,
  rolling: true,
  cookie: {
    httpOnly: true,
    sameSite: 'lax',
    secure: 'auto',
    maxAge: 1000 * 60 * 60 * 12,
  },
}));

// Cabeçalhos de segurança básicos.
app.use((req, res, next) => {
  res.setHeader('X-Content-Type-Options', 'nosniff');
  res.setHeader('X-Frame-Options', 'SAMEORIGIN');
  res.setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
  next();
});

app.use(mw.locale);
app.use(mw.locals);

// Healthcheck para o proxy.
app.get('/__health', (req, res) => res.type('text').send('ok'));

app.use('/', require('./routes/auth'));
app.use('/', require('./routes/public'));
app.use('/admin', require('./routes/admin'));

// 404
app.use((req, res) => {
  res.status(404).render('404');
});

// Erros
app.use((err, req, res, next) => {
  console.error('[app] erro:', err.message);
  if (res.headersSent) return next(err);
  res.status(500).type('text').send('Erro interno.');
});

module.exports = app;

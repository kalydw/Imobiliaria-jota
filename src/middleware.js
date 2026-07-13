'use strict';

const crypto = require('crypto');
const config = require('./config');
const { IDIOMAS, makeT, idiomaHtml } = require('./i18n');
const helpers = require('./helpers');

function parseCookies(req) {
  const out = {};
  const raw = req.headers.cookie;
  if (!raw) return out;
  for (const part of raw.split(';')) {
    const i = part.indexOf('=');
    if (i < 0) continue;
    out[part.slice(0, i).trim()] = decodeURIComponent(part.slice(i + 1).trim());
  }
  return out;
}

function baseUrlFromReq(req) {
  if (config.BASE_URL) return config.BASE_URL;
  const proto = (req.headers['x-forwarded-proto'] || req.protocol || 'http').split(',')[0].trim();
  const host = (req.headers['x-forwarded-host'] || req.headers.host || 'localhost').split(',')[0].trim();
  return `${proto}://${host}`;
}

// Define idioma a partir de ?lang ou cookie jota_lang e grava o cookie.
function locale(req, res, next) {
  const cookies = parseCookies(req);
  const solicitado = String(req.query.lang || '').toLowerCase().trim();
  const doCookie = String(cookies.jota_lang || '').toLowerCase().trim();
  const lang = IDIOMAS.includes(solicitado) ? solicitado : (IDIOMAS.includes(doCookie) ? doCookie : 'pt');

  if (IDIOMAS.includes(solicitado) && solicitado !== doCookie) {
    res.cookie('jota_lang', solicitado, {
      maxAge: 31536000 * 1000,
      path: '/',
      httpOnly: false,
      sameSite: 'lax',
      secure: (req.headers['x-forwarded-proto'] || req.protocol) === 'https',
    });
  }
  req.lang = lang;
  next();
}

// Injeta helpers e dados comuns em res.locals (equivale às funções globais do PHP).
function locals(req, res, next) {
  const lang = req.lang || 'pt';
  const t = makeT(lang);
  const base = baseUrlFromReq(req);

  const urlComIdioma = (p, params = {}) => {
    const q = new URLSearchParams();
    for (const [k, v] of Object.entries(params)) q.set(k, String(v));
    q.set('lang', lang);
    return `${p}?${q.toString()}`;
  };
  const urlTrocarIdioma = (idioma) => {
    const alvo = IDIOMAS.includes(idioma) ? idioma : 'pt';
    const q = new URLSearchParams(req.query);
    q.set('lang', alvo);
    return `${req.path}?${q.toString()}`;
  };
  const urlAbsolutaSite = (caminho) => {
    if (/^https?:\/\//i.test(caminho)) return caminho;
    return `${base}/${String(caminho).replace(/^\/+/, '')}`;
  };
  const urlSeoPublica = (rota = '', idioma = lang) => {
    let url = base.replace(/\/+$/, '') + '/';
    if (rota) url += String(rota).replace(/^\/+|\/+$/g, '');
    if (idioma === 'es') url += (url.includes('?') ? '&' : '?') + 'lang=es';
    return url;
  };

  const escapeHtml = (s) => String(s == null ? '' : s)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  const nl2br = (s) => escapeHtml(s).replace(/\r\n|\r|\n/g, '<br>');

  // CSRF: garante token na sessão.
  if (!req.session.csrfToken) req.session.csrfToken = crypto.randomBytes(32).toString('hex');

  // Flash (consome).
  const flash = req.session.flash || null;
  if (req.session.flash) delete req.session.flash;

  Object.assign(res.locals, {
    lang,
    t,
    htmlLang: idiomaHtml(lang),
    idiomaAtual: lang,
    baseUrl: base,
    urlComIdioma,
    urlTrocarIdioma,
    urlAbsolutaSite,
    urlSeoPublica,
    formatarPreco: helpers.formatarPreco,
    numberFormat: helpers.numberFormat,
    rotuloStatusImovel: (status) => helpers.rotuloStatusImovel(status, t),
    formatarDataPainel: helpers.formatarDataPainel,
    formatarDataHoraPainel: helpers.formatarDataHoraPainel,
    obterEmbedYoutube: helpers.obterEmbedYoutube,
    escapeHtml,
    nl2br,
    assetSrc: (p) => (p ? (/^https?:\/\//i.test(p) ? p : '/' + String(p).replace(/^\/+/, '')) : ''),
    classeStatusAdmin: (status) => {
      switch (String(status).toLowerCase()) {
        case 'alugado': case 'inativo': return 'status-vendido';
        case 'reservado': case 'em_atendimento': return 'status-pendente';
        default: return 'status-ativo';
      }
    },
    rotuloStatusAdmin: (status) => {
      const s = String(status).toLowerCase();
      if (s === 'disponivel') return 'Disponível';
      if (s === 'em_atendimento') return 'Em atendimento';
      const r = String(status).replace(/_/g, ' ');
      return r.charAt(0).toUpperCase() + r.slice(1);
    },
    imagemCardPadrao: helpers.imagemCardPadrao(),
    imagemHeroPadrao: helpers.imagemHeroPadrao(),
    WHATSAPP: config.WHATSAPP,
    INSTAGRAM: config.INSTAGRAM,
    adminLogado: !!(req.session && req.session.usuario),
    usuario: (req.session && req.session.usuario) || null,
    csrfToken: req.session.csrfToken,
    flash,
    currentPath: req.path,
    query: req.query,
  });
  next();
}

function validarCsrf(req) {
  const token = req.body && req.body.csrf_token;
  const session = req.session && req.session.csrfToken;
  if (typeof token !== 'string' || !session) return false;
  const a = Buffer.from(token);
  const b = Buffer.from(session);
  return a.length === b.length && crypto.timingSafeEqual(a, b);
}

function setFlash(req, tipo, mensagem) {
  req.session.flash = { tipo: tipo === 'sucesso' ? 'sucesso' : 'erro', mensagem };
}

function requireLogin(req, res, next) {
  if (req.session && req.session.usuario) return next();
  return res.redirect('/login');
}

module.exports = { locale, locals, validarCsrf, setFlash, requireLogin, baseUrlFromReq };

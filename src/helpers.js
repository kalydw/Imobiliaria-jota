'use strict';

const crypto = require('crypto');

// number_format(valor, 2, ',', '.') do PHP.
function numberFormat(valor, decimais = 2) {
  const n = Number(valor) || 0;
  const partes = n.toFixed(decimais).split('.');
  partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  return partes.join(',');
}

function formatarPreco(preco, moeda = 'USD') {
  const simbolos = { USD: 'USD', PYG: 'Gs.', BRL: 'R$' };
  const codigo = String(moeda || 'USD').toUpperCase();
  const simbolo = simbolos[codigo] || codigo;
  return `${simbolo} ${numberFormat(preco, 2)}`;
}

function rotuloStatusImovel(status, t) {
  switch (status) {
    case 'disponivel': return t ? t('catalog.available_status') : 'Disponível';
    case 'reservado': return t ? t('catalog.reserved_status') : 'Reservado';
    case 'alugado': return 'Alugado';
    case 'inativo': return 'Inativo';
    default: return status ? status.charAt(0).toUpperCase() + status.slice(1) : '';
  }
}

function imagemHeroPadrao() {
  return 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1600&q=80';
}

function imagemCardPadrao() {
  return 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=900&q=80';
}

function slugLinkCurto(texto) {
  let t = String(texto || '')
    .normalize('NFD').replace(/[̀-ͯ]/g, '') // remove acentos
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');
  if (t === '') t = 'imovel';
  return t.slice(0, 55);
}

function formatarDataPainel(data) {
  if (!data) return '-';
  const d = new Date(String(data).replace(' ', 'T') + 'Z');
  if (isNaN(d)) return '-';
  return d.toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit', year: 'numeric', timeZone: 'UTC' });
}

function formatarDataHoraPainel(data) {
  if (!data) return '-';
  const d = new Date(String(data).replace(' ', 'T') + 'Z');
  if (isNaN(d)) return '-';
  return d.toLocaleString('pt-BR', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', timeZone: 'UTC' });
}

// Normaliza e classifica um vídeo (espelha normalizarVideoImovel do PHP).
function normalizarVideoImovel(titulo, url) {
  titulo = String(titulo || '').trim();
  url = String(url || '').trim();
  if (titulo === '' || url === '') throw new Error('Preencha o título e a URL de cada vídeo.');
  if ([...titulo].length > 160 || url.length > 2048) throw new Error('O título ou a URL do vídeo excede o tamanho permitido.');

  let parsed;
  try { parsed = new URL(url); } catch { throw new Error('Informe uma URL de vídeo válida.'); }
  const esquema = parsed.protocol.replace(':', '').toLowerCase();
  const host = parsed.hostname.toLowerCase();
  if (!['http', 'https'].includes(esquema) || host === '') throw new Error('A URL do vídeo deve usar HTTP ou HTTPS.');

  const h = host.replace(/^(www\.|m\.)/, '');
  const pathname = parsed.pathname || '';
  let tipo = 'link';
  if (h === 'youtu.be' || h.endsWith('.youtube.com') || h === 'youtube.com') tipo = 'youtube';
  else if (h === 'instagram.com' || h.endsWith('.instagram.com')) tipo = 'instagram';
  else if (h === 'tiktok.com' || h.endsWith('.tiktok.com')) tipo = 'tiktok';
  else if (h === 'drive.google.com') tipo = 'google_drive';
  else if (/\.(mp4|webm|ogg)$/i.test(pathname)) tipo = 'direto';

  return { titulo, url, tipo };
}

function obterEmbedYoutube(url) {
  let parsed;
  try { parsed = new URL(url); } catch { return null; }
  let host = parsed.hostname.toLowerCase().replace(/^(www\.|m\.)/, '');
  const caminho = (parsed.pathname || '').replace(/^\/+|\/+$/g, '');
  let videoId = null;

  if (host === 'youtu.be') {
    videoId = caminho.split('/')[0] || null;
  } else if (host === 'youtube.com' || host.endsWith('.youtube.com')) {
    if (caminho === 'watch') {
      videoId = parsed.searchParams.get('v');
    } else {
      const m = caminho.match(/^(?:embed|shorts)\/([^/]+)/);
      if (m) videoId = m[1];
    }
  }
  if (!videoId || !/^[a-zA-Z0-9_-]{11}$/.test(videoId)) return null;
  return 'https://www.youtube-nocookie.com/embed/' + videoId;
}

function randomHex(bytes) {
  return crypto.randomBytes(bytes).toString('hex');
}

module.exports = {
  numberFormat,
  formatarPreco,
  rotuloStatusImovel,
  imagemHeroPadrao,
  imagemCardPadrao,
  slugLinkCurto,
  formatarDataPainel,
  formatarDataHoraPainel,
  normalizarVideoImovel,
  obterEmbedYoutube,
  randomHex,
};

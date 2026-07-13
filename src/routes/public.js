'use strict';

const express = require('express');
const repo = require('../repo');
const helpers = require('../helpers');
const mw = require('../middleware');

const router = express.Router();
const LOGO = 'assets/images/logo-dark.png';

// ---------- Home ----------
router.get('/', (req, res) => {
  let destaques = [];
  let erroDestaques = false;
  let heroRaw = null;
  try {
    destaques = repo.listarDestaquesPublicos(3);
    heroRaw = repo.obterImagemHero();
  } catch (e) {
    console.error('[home]', e.message);
    erroDestaques = true;
  }

  const heroImage = heroRaw
    ? (/^https?:\/\//i.test(heroRaw) ? heroRaw : '/' + heroRaw.replace(/^\/+/, ''))
    : helpers.imagemHeroPadrao();
  const ogImage = res.locals.urlAbsolutaSite(heroImage);
  const canonical = res.locals.urlSeoPublica('');
  const logoSeo = res.locals.urlAbsolutaSite(LOGO);

  const dados = {
    '@context': 'https://schema.org',
    '@graph': [
      {
        '@type': ['Organization', 'RealEstateAgent'],
        '@id': canonical + '#organization',
        name: 'JOTA Imóveis',
        url: canonical,
        logo: { '@type': 'ImageObject', url: logoSeo },
        telephone: '+5581981547659',
        areaServed: { '@type': 'City', name: 'Ciudad del Este' },
        sameAs: ['https://www.instagram.com/imoveisjotacde/'],
      },
      {
        '@type': 'WebSite',
        '@id': canonical + '#website',
        url: canonical,
        name: 'JOTA Imóveis',
        publisher: { '@id': canonical + '#organization' },
        inLanguage: ['pt-BR', 'es'],
      },
    ],
  };
  const headExtra = '<script type="application/ld+json">' + JSON.stringify(dados) + '</script>';

  res.render('home', { destaques, erroDestaques, heroImage, ogImage, headExtra });
});

// ---------- Catálogo ----------
router.get('/imoveis', (req, res) => {
  const query = new URLSearchParams(req.query).toString();
  res.redirect(301, '/catalogo' + (query ? '?' + query : ''));
});

router.get('/catalogo', (req, res) => {
  const campos = ['busca', 'regiao', 'faculdade_proxima', 'tipo', 'quartos', 'preco_min',
    'preco_max', 'area_min', 'area_max', 'status', 'faixa_preco', 'ordem'];
  const filtros = {};
  for (const c of campos) filtros[c] = String(req.query[c] || '').trim();

  let imoveis = [];
  let opcoes = { regiao: [], faculdade_proxima: [], tipo: [] };
  let erroCatalogo = false;
  try {
    imoveis = repo.listarImoveisPublicos(filtros);
    opcoes = repo.obterOpcoesCatalogo();
  } catch (e) {
    console.error('[catalogo]', e.message);
    erroCatalogo = true;
  }

  const mapa = imoveis.map((i) => ({
    id: i.id, titulo: i.titulo, regiao: i.regiao, preco: Number(i.preco), moeda: i.moeda,
    latitude: i.latitude != null ? Number(i.latitude) : null,
    longitude: i.longitude != null ? Number(i.longitude) : null,
  }));

  res.render('catalogo', {
    filtros, imoveis, opcoes, erroCatalogo,
    mapaJson: JSON.stringify(mapa),
    ogImage: res.locals.urlAbsolutaSite(LOGO),
  });
});

// ---------- Detalhe do imóvel ----------
router.get('/imovel/:id', (req, res) => {
  const id = parseInt(req.params.id, 10);
  let imovel = null;
  let fotos = [];
  let videos = [];
  let codigoCurto = null;
  let erroDetalhe = false;

  if (id && id > 0) {
    try {
      imovel = repo.obterImovelPublico(id);
      if (imovel) {
        fotos = repo.obterFotosImovel(imovel.id);
        videos = repo.obterVideosImovel(imovel.id);
        try { codigoCurto = repo.obterOuCriarCodigoCurto(imovel); }
        catch (e) { console.error('[imovel] link curto:', e.message); }
      }
    } catch (e) {
      console.error('[imovel]', e.message);
      erroDetalhe = true;
    }
  }

  const galeria = [];
  if (imovel) {
    if (imovel.imagem_principal) galeria.push(imovel.imagem_principal);
    for (const f of fotos) if (!galeria.includes(f.caminho)) galeria.push(f.caminho);
    if (!galeria.length) galeria.push('https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1200&q=80');
  }

  const urlCompartilhamento = imovel
    ? (codigoCurto ? res.locals.urlAbsolutaSite('s/' + encodeURIComponent(codigoCurto)) : res.locals.urlAbsolutaSite('imovel/' + imovel.id))
    : res.locals.urlAbsolutaSite('catalogo');
  const descricaoSocial = imovel ? (imovel.descricao_curta || imovel.titulo) : res.locals.t('property.not_found');
  const ogImage = imovel && galeria.length ? res.locals.urlAbsolutaSite(galeria[0]) : res.locals.urlAbsolutaSite(LOGO);
  const rotaCanonica = imovel ? 'imovel/' + imovel.id : 'imoveis';

  if (!imovel) res.status(erroDetalhe ? 500 : 404);
  res.render('imovel', { imovel, fotos, videos, galeria, urlCompartilhamento, descricaoSocial, ogImage, rotaCanonica });
});

// ---------- Páginas estáticas ----------
router.get('/regioes', (req, res) => {
  res.render('regioes', { ogImage: res.locals.urlAbsolutaSite(LOGO) });
});
router.get('/sobre', (req, res) => {
  res.render('sobre', { ogImage: res.locals.urlAbsolutaSite('assets/images/jonas-fundador-hero.png') });
});
router.get('/links', (req, res) => {
  res.render('links', { ogImage: res.locals.urlAbsolutaSite(LOGO) });
});

// ---------- Contato ----------
router.get('/contato', (req, res) => {
  res.render('contato', { ogImage: res.locals.urlAbsolutaSite(LOGO), statusEnvio: String(req.query.envio || '') });
});

router.post('/contato', (req, res) => {
  const erro = () => res.redirect(res.locals.urlComIdioma('/contato', { envio: 'erro' }));

  if (!mw.validarCsrf(req)) return erro();

  const nome = String(req.body.nome || '').trim();
  const telefone = String(req.body.telefone || '').trim();
  const email = String(req.body.email || '').trim();
  const interesse = String(req.body.interesse || '').trim();
  const mensagem = String(req.body.mensagem || '').trim();
  const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

  if (!nome || !telefone || !email || !interesse || !mensagem || !emailOk
    || [...nome].length > 150 || [...telefone].length > 50 || [...email].length > 160
    || [...interesse].length > 255 || [...mensagem].length > 5000) {
    return erro();
  }

  try {
    repo.db.prepare(
      `INSERT INTO contatos (nome, telefone, email, assunto, mensagem, interesse, tipo_contato, status)
       VALUES (?, ?, ?, ?, ?, ?, 'site', 'novo')`
    ).run(nome, telefone, email, 'Contato pelo site', mensagem, interesse);
    res.redirect(res.locals.urlComIdioma('/contato', { envio: 'sucesso' }));
  } catch (e) {
    console.error('[contato]', e.message);
    erro();
  }
});

// ---------- Link curto ----------
router.get('/s/:codigo', (req, res) => {
  const codigo = String(req.params.codigo || '').trim();
  if (!codigo || codigo.length > 80 || !/^[a-zA-Z0-9_-]+$/.test(codigo)) return res.redirect('/catalogo');
  try {
    const link = repo.obterLinkPorCodigo(codigo);
    if (!link) return res.redirect('/catalogo');
    repo.registrarCliqueLink(link.id);
    return res.redirect('/imovel/' + link.imovel_id);
  } catch (e) {
    console.error('[s]', e.message);
    return res.redirect('/catalogo');
  }
});

module.exports = router;

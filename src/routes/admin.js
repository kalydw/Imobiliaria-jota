'use strict';

const express = require('express');
const repo = require('../repo');
const mw = require('../middleware');
const helpers = require('../helpers');
const upload = require('../upload');

const router = express.Router();
router.use(mw.requireLogin);

function dataAsuncion() {
  return new Intl.DateTimeFormat('pt-BR', {
    day: '2-digit', month: '2-digit', year: 'numeric', timeZone: 'America/Asuncion',
  }).format(new Date());
}

// Embrulha o multer capturando erros (tamanho/tipo) sem derrubar o processo.
function comUpload(middleware) {
  return (req, res, next) => middleware(req, res, (err) => {
    if (err) req.uploadError = err.message || 'Falha no upload.';
    next();
  });
}

function limparUploads(req) {
  if (!req.files) return;
  for (const campo of Object.keys(req.files)) {
    for (const f of req.files[campo]) upload.removerImagemLocal('uploads/imoveis/' + f.filename);
  }
}

// ===================== Abas (GET) =====================
router.get('/', (req, res) => {
  let dados = { contagens: {}, ultimos_imoveis: [], ultimos_contatos: [] };
  let erroDashboard = false;
  try { dados = repo.obterDadosDashboard(); }
  catch (e) { console.error('[admin dashboard]', e.message); erroDashboard = true; }
  res.render('admin/dashboard', { dados, erroDashboard, dataAtualizacao: dataAsuncion() });
});

router.get('/imoveis', (req, res) => {
  const filtros = {
    busca: String(req.query.busca || '').trim(),
    status: String(req.query.status || '').trim(),
    regiao: String(req.query.regiao || '').trim(),
    tipo: String(req.query.tipo || '').trim(),
    faculdade_proxima: String(req.query.faculdade_proxima || '').trim(),
    destaque: String(req.query.destaque || ''),
  };
  const acao = ['novo', 'editar'].includes(req.query.acao) ? req.query.acao : '';

  let imoveis = [];
  let opcoes = { regiao: [], tipo: [], faculdade_proxima: [] };
  let imovel = null;
  let fotos = [];
  let videos = [];
  let erroImoveis = false;
  try {
    imoveis = repo.listarImoveisAdmin(filtros);
    opcoes = repo.obterOpcoesFiltrosImoveis();
    if (acao === 'editar') {
      const id = parseInt(req.query.id, 10);
      imovel = id ? repo.obterImovelAdmin(id) : null;
      if (!imovel) { mw.setFlash(req, 'erro', 'Imóvel não encontrado.'); return res.redirect('/admin/imoveis'); }
      fotos = repo.obterFotosImovel(imovel.id);
      videos = repo.obterVideosImovel(imovel.id);
    }
  } catch (e) {
    console.error('[admin imoveis]', e.message);
    erroImoveis = true;
  }
  res.render('admin/imoveis', { filtros, imoveis, opcoes, acao, imovel, fotos, videos, erroImoveis });
});

router.get('/clientes', (req, res) => {
  const acao = ['novo', 'editar'].includes(req.query.acao) ? req.query.acao : '';
  let clientes = [];
  let cliente = null;
  let erroClientes = false;
  try {
    clientes = repo.listarClientesAdmin();
    if (acao === 'editar') {
      const id = parseInt(req.query.id, 10);
      cliente = id ? repo.obterClienteAdmin(id) : null;
      if (!cliente) { mw.setFlash(req, 'erro', 'Cliente não encontrado.'); return res.redirect('/admin/clientes'); }
    }
  } catch (e) {
    console.error('[admin clientes]', e.message);
    erroClientes = true;
  }
  res.render('admin/clientes', { clientes, cliente, acao, erroClientes });
});

router.get('/relatorios', (req, res) => {
  let contatos = [];
  let erroContatos = false;
  try { contatos = repo.listarContatosAdmin(); }
  catch (e) { console.error('[admin relatorios]', e.message); erroContatos = true; }
  res.render('admin/relatorios', { contatos, erroContatos });
});

router.get('/configuracoes', (req, res) => {
  let imagemHero = helpers.imagemHeroPadrao();
  let erroConfiguracoes = false;
  try { imagemHero = repo.obterImagemHero() || imagemHero; }
  catch (e) { console.error('[admin config]', e.message); erroConfiguracoes = true; }
  res.render('admin/configuracoes', { imagemHero, erroConfiguracoes });
});

// ===================== Imóveis (POST) =====================
router.post('/imoveis/salvar', comUpload(upload.uploadImovel), (req, res) => {
  const idInformado = String(req.body.id || '').trim();
  const id = idInformado === '' ? null : parseInt(idInformado, 10);
  const urlRetorno = '/admin/imoveis' + (id ? '?acao=editar&id=' + id : '?acao=novo');

  if (!mw.validarCsrf(req)) {
    limparUploads(req);
    mw.setFlash(req, 'erro', 'Sessão expirada. Atualize a página e tente novamente.');
    return res.redirect(urlRetorno);
  }
  if (req.uploadError) {
    limparUploads(req);
    mw.setFlash(req, 'erro', req.uploadError);
    return res.redirect(urlRetorno);
  }

  const b = req.body;
  const novos = [];
  const trackNovo = (caminho) => { if (caminho) novos.push(caminho); return caminho; };

  try {
    if (idInformado !== '' && (!id || id < 1)) throw new Error('Imóvel inválido.');

    for (const campo of ['titulo', 'tipo', 'finalidade', 'preco', 'regiao', 'faculdade_proxima', 'endereco', 'status']) {
      if (String(b[campo] || '').trim() === '') throw new Error('Preencha todos os campos obrigatórios.');
    }
    const titulo = String(b.titulo).trim();
    const tipo = String(b.tipo);
    const finalidade = String(b.finalidade);
    const moeda = String(b.moeda || 'USD');
    const status = String(b.status);
    if ([...titulo].length > 180) throw new Error('O título deve ter no máximo 180 caracteres.');
    if (!['Apartamento', 'Kitnet', 'Casa', 'Comercial', 'Studio'].includes(tipo)
      || !['Aluguel', 'Venda'].includes(finalidade)
      || !['USD', 'PYG', 'BRL'].includes(moeda)
      || !['disponivel', 'alugado', 'reservado', 'inativo'].includes(status)) {
      throw new Error('Um dos campos selecionados é inválido.');
    }
    const precoStr = String(b.preco);
    if (isNaN(precoStr) || Number(precoStr) < 0) throw new Error('Informe um preço válido.');

    const numDec = (campo, padrao = 0) => {
      const val = String(b[campo] || '').trim();
      if (val === '') return padrao;
      if (isNaN(val) || Number(val) < 0) throw new Error('Informe valores numéricos válidos.');
      return Number(val);
    };
    const numInt = (campo) => {
      const val = parseInt(b[campo] != null ? b[campo] : 0, 10);
      if (isNaN(val) || val < 0) throw new Error('Informe quantidades válidas.');
      return val;
    };
    const coord = (campo, min, max) => {
      const val = String(b[campo] || '').trim();
      if (val === '') return null;
      if (isNaN(val) || Number(val) < min || Number(val) > max) throw new Error('Informe coordenadas geográficas válidas.');
      return Number(val);
    };

    const dados = {
      titulo, tipo, finalidade, preco: Number(precoStr), moeda,
      regiao: String(b.regiao).trim(),
      faculdade_proxima: String(b.faculdade_proxima).trim(),
      endereco: String(b.endereco).trim(),
      area: numDec('area'),
      quartos: numInt('quartos'),
      banheiros: numInt('banheiros'),
      vagas: numInt('vagas'),
      status,
      destaque: String(b.destaque) === '1' ? 1 : 0,
      mobiliado: String(b.mobiliado) === '1' ? 1 : 0,
      descricao_curta: String(b.descricao_curta || '').trim(),
      descricao_completa: String(b.descricao_completa || '').trim(),
      latitude: coord('latitude', -90, 90),
      longitude: coord('longitude', -180, 180),
    };

    // Vídeos
    const vExistObj = b.videos_existentes && typeof b.videos_existentes === 'object' ? b.videos_existentes : {};
    const vNovosObj = b.videos_novos && typeof b.videos_novos === 'object' ? b.videos_novos : {};
    const listaExist = Object.values(vExistObj);
    const listaNovos = Object.values(vNovosObj);
    if (listaExist.length > 50 || listaNovos.length > 10) throw new Error('A lista de vídeos enviada é inválida.');

    const videosExistentes = [];
    for (const vi of listaExist) {
      if (!vi || typeof vi !== 'object') throw new Error('Os dados de um vídeo são inválidos.');
      const vid = parseInt(vi.id, 10);
      if (!vid || vid < 1) throw new Error('Vídeo inválido.');
      if (String(vi.remover || '') === '1') { videosExistentes.push({ id: vid, remover: true }); continue; }
      const norm = helpers.normalizarVideoImovel(vi.titulo || '', vi.url || '');
      videosExistentes.push(Object.assign({ id: vid, remover: false }, norm));
    }
    const videosNovos = [];
    for (const vn of listaNovos) {
      if (!vn || typeof vn !== 'object') throw new Error('Os dados de um vídeo são inválidos.');
      const tv = String(vn.titulo || '').trim();
      const uv = String(vn.url || '').trim();
      if (tv === '' && uv === '') continue;
      videosNovos.push(helpers.normalizarVideoImovel(tv, uv));
    }

    // Uploads
    const filesPrincipal = req.files && req.files.imagem_principal ? req.files.imagem_principal : [];
    const filesAdicionais = req.files && req.files.fotos_adicionais ? req.files.fotos_adicionais : [];
    if (filesAdicionais.length > 10) throw new Error('Envie no máximo 10 fotos adicionais por vez.');

    const imagemNova = filesPrincipal.length ? trackNovo(upload.caminhoRelativoImovel(filesPrincipal[0])) : null;
    const fotosNovas = filesAdicionais.map((f) => trackNovo(upload.caminhoRelativoImovel(f)));

    let imovelAtual = null;
    let imagemAntiga = null;
    if (id) {
      imovelAtual = repo.obterImovelAdmin(id);
      if (!imovelAtual) throw new Error('Imóvel não encontrado.');
      imagemAntiga = imovelAtual.imagem_principal;
    }
    dados.imagem_principal = imagemNova || imagemAntiga || null;

    const tx = repo.transacao(() => {
      let imovelId;
      if (id) { repo.atualizarImovel(id, dados); imovelId = id; }
      else { imovelId = repo.inserirImovel(dados); }

      let ordem = repo.proximaOrdemFoto(imovelId);
      for (const foto of fotosNovas) repo.inserirFoto(imovelId, foto, ++ordem);

      if (id) {
        for (const vid of videosExistentes) {
          if (vid.remover) repo.excluirVideo(vid.id, imovelId);
          else repo.atualizarVideo(vid.id, imovelId, vid);
        }
      }
      let ordemV = repo.proximaOrdemVideo(imovelId);
      for (const vn of videosNovos) repo.inserirVideo(imovelId, vn, ++ordemV);
      return imovelId;
    });
    tx();

    if (imagemNova && imagemAntiga && imagemNova !== imagemAntiga) upload.removerImagemLocal(imagemAntiga);

    mw.setFlash(req, 'sucesso', id ? 'Imóvel atualizado com sucesso.' : 'Imóvel cadastrado com sucesso.');
    return res.redirect('/admin/imoveis');
  } catch (e) {
    for (const c of novos) upload.removerImagemLocal(c);
    console.error('[admin salvar imovel]', e.message);
    mw.setFlash(req, 'erro', e.message || 'Erro ao salvar imóvel. Tente novamente.');
    return res.redirect(urlRetorno);
  }
});

router.post('/imoveis/excluir', (req, res) => {
  if (!mw.validarCsrf(req)) { mw.setFlash(req, 'erro', 'Sessão expirada. Atualize a página e tente novamente.'); return res.redirect('/admin/imoveis'); }
  const id = parseInt(req.body.id, 10);
  if (!id || id < 1) { mw.setFlash(req, 'erro', 'Imóvel inválido.'); return res.redirect('/admin/imoveis'); }
  try {
    const resultado = repo.excluirImovel(id);
    if (!resultado) throw new Error('Imóvel não encontrado.');
    upload.removerImagemLocal(resultado.imagemPrincipal);
    for (const f of resultado.fotos) upload.removerImagemLocal(f);
    mw.setFlash(req, 'sucesso', 'Imóvel excluído com sucesso.');
  } catch (e) {
    console.error('[admin excluir imovel]', e.message);
    mw.setFlash(req, 'erro', e.message || 'Erro ao excluir imóvel. Tente novamente.');
  }
  res.redirect('/admin/imoveis');
});

router.post('/imoveis/foto/excluir', (req, res) => {
  const imovelId = parseInt(req.body.imovel_id, 10);
  const fotoId = parseInt(req.body.foto_id, 10);
  const urlRetorno = '/admin/imoveis' + (imovelId ? '?acao=editar&id=' + imovelId : '');
  if (!mw.validarCsrf(req)) { mw.setFlash(req, 'erro', 'Sessão expirada. Atualize a página e tente novamente.'); return res.redirect(urlRetorno); }
  if (!imovelId || !fotoId) { mw.setFlash(req, 'erro', 'Foto inválida.'); return res.redirect(urlRetorno); }
  try {
    const caminho = repo.obterCaminhoFoto(fotoId, imovelId);
    if (!caminho) throw new Error('Foto não encontrada.');
    repo.excluirFoto(fotoId, imovelId);
    upload.removerImagemLocal(caminho);
    mw.setFlash(req, 'sucesso', 'Foto excluída com sucesso.');
  } catch (e) {
    console.error('[admin excluir foto]', e.message);
    mw.setFlash(req, 'erro', e.message || 'Erro ao excluir a foto. Tente novamente.');
  }
  res.redirect(urlRetorno);
});

// ===================== Clientes (POST) =====================
router.post('/clientes/salvar', (req, res) => {
  const idInformado = String(req.body.id || '').trim();
  const id = idInformado === '' ? null : parseInt(idInformado, 10);
  const urlRetorno = '/admin/clientes' + (id ? '?acao=editar&id=' + id : '?acao=novo');
  if (!mw.validarCsrf(req)) { mw.setFlash(req, 'erro', 'Sessão expirada. Atualize a página e tente novamente.'); return res.redirect(urlRetorno); }

  try {
    if (idInformado !== '' && (!id || id < 1)) throw new Error('Cliente inválido.');
    const nome = String(req.body.nome || '').trim();
    const telefone = String(req.body.telefone || '').trim();
    const email = String(req.body.email || '').trim();
    const documento = String(req.body.documento || '').trim();
    const interesse = String(req.body.interesse || '').trim();
    const status = String(req.body.status || '').trim();
    const observacoes = String(req.body.observacoes || '').trim();

    if (!nome || !telefone || !status) throw new Error('Preencha todos os campos obrigatórios.');
    if (email !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) throw new Error('Informe um e-mail válido.');
    if (!['novo', 'em_atendimento', 'ativo', 'inativo'].includes(status)) throw new Error('Status inválido.');
    if ([...nome].length > 150 || [...telefone].length > 50 || [...email].length > 160
      || [...documento].length > 80 || [...interesse].length > 160 || [...observacoes].length > 5000) {
      throw new Error('Um ou mais campos excedem o tamanho permitido.');
    }

    const dados = {
      nome, telefone,
      email: email || null,
      documento: documento || null,
      interesse: interesse || null,
      status,
      observacoes: observacoes || null,
    };

    if (id) {
      if (!repo.obterClienteAdmin(id)) throw new Error('Cliente não encontrado.');
      repo.atualizarCliente(id, dados);
      mw.setFlash(req, 'sucesso', 'Cliente atualizado com sucesso.');
    } else {
      repo.inserirCliente(dados);
      mw.setFlash(req, 'sucesso', 'Cliente cadastrado com sucesso.');
    }
    return res.redirect('/admin/clientes');
  } catch (e) {
    console.error('[admin salvar cliente]', e.message);
    mw.setFlash(req, 'erro', e.message || 'Não foi possível salvar o cliente. Tente novamente.');
    return res.redirect(urlRetorno);
  }
});

router.post('/clientes/excluir', (req, res) => {
  if (!mw.validarCsrf(req)) { mw.setFlash(req, 'erro', 'Sessão expirada. Atualize a página e tente novamente.'); return res.redirect('/admin/clientes'); }
  const id = parseInt(req.body.id, 10);
  if (!id || id < 1) { mw.setFlash(req, 'erro', 'Cliente inválido.'); return res.redirect('/admin/clientes'); }
  try {
    if (repo.excluirCliente(id) === 0) throw new Error('Cliente não encontrado.');
    mw.setFlash(req, 'sucesso', 'Cliente excluído com sucesso.');
  } catch (e) {
    console.error('[admin excluir cliente]', e.message);
    mw.setFlash(req, 'erro', e.message || 'Não foi possível excluir o cliente. Tente novamente.');
  }
  res.redirect('/admin/clientes');
});

// ===================== Contatos (POST) =====================
router.post('/contatos/status', (req, res) => {
  if (!mw.validarCsrf(req)) { mw.setFlash(req, 'erro', 'Requisição inválida. Tente novamente.'); return res.redirect('/admin/relatorios'); }
  const id = parseInt(req.body.id, 10);
  const status = String(req.body.status || '');
  if (!id || !['novo', 'em_atendimento', 'concluido'].includes(status)) {
    mw.setFlash(req, 'erro', 'Dados do contato inválidos.');
    return res.redirect('/admin/relatorios');
  }
  try {
    repo.atualizarStatusContato(id, status);
    mw.setFlash(req, 'sucesso', 'Status do contato atualizado.');
  } catch (e) {
    console.error('[admin status contato]', e.message);
    mw.setFlash(req, 'erro', 'Não foi possível atualizar o contato.');
  }
  res.redirect('/admin/relatorios');
});

router.post('/contatos/excluir', (req, res) => {
  if (!mw.validarCsrf(req)) { mw.setFlash(req, 'erro', 'Requisição inválida. Tente novamente.'); return res.redirect('/admin/relatorios'); }
  const id = parseInt(req.body.id, 10);
  if (!id) { mw.setFlash(req, 'erro', 'Contato inválido.'); return res.redirect('/admin/relatorios'); }
  try {
    repo.excluirContato(id);
    mw.setFlash(req, 'sucesso', 'Contato excluído com sucesso.');
  } catch (e) {
    console.error('[admin excluir contato]', e.message);
    mw.setFlash(req, 'erro', 'Não foi possível excluir o contato.');
  }
  res.redirect('/admin/relatorios');
});

// ===================== Configurações (POST) =====================
router.post('/configuracoes/salvar', comUpload(upload.uploadHero), (req, res) => {
  if (!mw.validarCsrf(req)) {
    if (req.file) upload.removerImagemHero(upload.caminhoRelativoHero(req.file));
    mw.setFlash(req, 'erro', 'Sessão expirada. Atualize a página e tente novamente.');
    return res.redirect('/admin/configuracoes');
  }
  let novaImagem = null;
  try {
    if (req.uploadError) throw new Error(req.uploadError);
    if (!req.file) throw new Error('Selecione uma imagem para enviar.');
    novaImagem = upload.caminhoRelativoHero(req.file);
    const antiga = repo.salvarImagemHero(novaImagem);
    upload.removerImagemHero(antiga);
    mw.setFlash(req, 'sucesso', 'Imagem principal da home atualizada com sucesso.');
  } catch (e) {
    if (novaImagem) upload.removerImagemHero(novaImagem);
    console.error('[admin config salvar]', e.message);
    mw.setFlash(req, 'erro', e.message || 'Não foi possível atualizar a imagem. Tente novamente.');
  }
  res.redirect('/admin/configuracoes');
});

module.exports = router;

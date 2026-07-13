'use strict';

const db = require('./db');
const { slugLinkCurto, randomHex } = require('./helpers');

// ---------- Autenticação ----------
const buscarUsuarioPorLogin = db.prepare(
  `SELECT id, nome, usuario, senha_hash, nivel FROM usuarios_admin WHERE usuario = ? AND ativo = 1 LIMIT 1`
);
const marcarUltimoLogin = db.prepare(`UPDATE usuarios_admin SET ultimo_login = CURRENT_TIMESTAMP WHERE id = ?`);

// ---------- Configurações / hero ----------
function obterImagemHero() {
  const row = db.prepare('SELECT imagem_hero FROM configuracoes ORDER BY id ASC LIMIT 1').get();
  const v = row && row.imagem_hero ? String(row.imagem_hero).trim() : '';
  return v !== '' ? v : null;
}
function obterConfiguracao() {
  return db.prepare('SELECT * FROM configuracoes ORDER BY id ASC LIMIT 1').get() || null;
}

// ---------- Público: imóveis ----------
function listarDestaquesPublicos(limite = 3) {
  limite = Math.max(1, Math.min(limite, 12));
  const colunas = `id, titulo, tipo, finalidade, preco, moeda, regiao, faculdade_proxima,
                   endereco, area, quartos, banheiros, vagas, status, destaque, imagem_principal`;
  let rows = db.prepare(
    `SELECT ${colunas} FROM imoveis WHERE status = 'disponivel' AND destaque = 1
     ORDER BY criado_em DESC, id DESC LIMIT ?`
  ).all(limite);
  if (rows.length) return rows;
  return db.prepare(
    `SELECT ${colunas} FROM imoveis WHERE status = 'disponivel'
     ORDER BY criado_em DESC, id DESC LIMIT ?`
  ).all(limite);
}

function listarImoveisPublicos(filtros = {}) {
  const condicoes = ["status IN ('disponivel', 'reservado')"];
  const params = {};

  const busca = String(filtros.busca || '').trim();
  if (busca !== '') {
    condicoes.push('(titulo LIKE @busca OR endereco LIKE @busca OR regiao LIKE @busca)');
    params.busca = '%' + busca + '%';
  }
  for (const campo of ['regiao', 'faculdade_proxima', 'tipo']) {
    const valor = String(filtros[campo] || '').trim();
    if (valor !== '') { condicoes.push(`${campo} = @${campo}`); params[campo] = valor; }
  }
  const status = String(filtros.status || '');
  if (['disponivel', 'reservado'].includes(status)) { condicoes.push('status = @status_filtro'); params.status_filtro = status; }

  const quartos = parseInt(filtros.quartos, 10);
  if (Number.isInteger(quartos) && quartos >= 1) { condicoes.push('quartos >= @quartos'); params.quartos = quartos; }

  let precoMin = filtros.preco_min;
  let precoMax = filtros.preco_max;
  const faixas = { '0-300': [null, 300], '300-500': [300, 500], '500-800': [500, 800], '800+': [800, null] };
  const faixa = String(filtros.faixa_preco || '');
  if ((precoMin == null || precoMin === '') && (precoMax == null || precoMax === '') && faixas[faixa]) {
    [precoMin, precoMax] = faixas[faixa];
  }
  if (precoMin != null && precoMin !== '' && !isNaN(precoMin) && Number(precoMin) >= 0) { condicoes.push('preco >= @preco_min'); params.preco_min = Number(precoMin); }
  if (precoMax != null && precoMax !== '' && !isNaN(precoMax) && Number(precoMax) >= 0) { condicoes.push('preco <= @preco_max'); params.preco_max = Number(precoMax); }

  for (const [campo, op] of [['area_min', '>='], ['area_max', '<=']]) {
    const valor = filtros[campo];
    if (valor != null && valor !== '' && !isNaN(valor) && Number(valor) >= 0) {
      const p = campo.replace('_', '');
      condicoes.push(`area ${op} @${p}`); params[p] = Number(valor);
    }
  }

  const ordenacoes = {
    preco_asc: 'preco ASC, criado_em DESC',
    preco_desc: 'preco DESC, criado_em DESC',
    area_desc: 'area DESC, criado_em DESC',
    recentes: 'criado_em DESC, id DESC',
  };
  const ordem = ordenacoes[filtros.ordem] || 'destaque DESC, criado_em DESC, id DESC';

  const sql = `SELECT id, titulo, tipo, finalidade, preco, moeda, regiao, faculdade_proxima,
                      endereco, area, quartos, banheiros, vagas, status, destaque, mobiliado,
                      descricao_curta, descricao_completa, imagem_principal, latitude, longitude, criado_em
               FROM imoveis WHERE ${condicoes.join(' AND ')} ORDER BY ${ordem}`;
  return db.prepare(sql).all(params);
}

function obterOpcoesCatalogo() {
  const opcoes = {};
  for (const campo of ['regiao', 'faculdade_proxima', 'tipo']) {
    opcoes[campo] = db.prepare(
      `SELECT DISTINCT ${campo} AS v FROM imoveis
       WHERE status IN ('disponivel','reservado') AND ${campo} <> '' ORDER BY ${campo}`
    ).all().map((r) => r.v);
  }
  return opcoes;
}

function obterImovelPublico(id) {
  return db.prepare(
    `SELECT * FROM imoveis WHERE id = ? AND status IN ('disponivel', 'reservado') LIMIT 1`
  ).get(id) || null;
}

function obterFotosImovel(imovelId) {
  return db.prepare('SELECT id, caminho, ordem FROM imovel_fotos WHERE imovel_id = ? ORDER BY ordem, id').all(imovelId);
}
function obterVideosImovel(imovelId) {
  return db.prepare('SELECT id, titulo, url, tipo, ordem FROM imovel_videos WHERE imovel_id = ? ORDER BY ordem, id').all(imovelId);
}

// ---------- Links curtos ----------
function obterLinkPorCodigo(codigo) {
  return db.prepare('SELECT id, imovel_id FROM links_curtos WHERE codigo = ? LIMIT 1').get(codigo) || null;
}
function registrarCliqueLink(id) {
  db.prepare('UPDATE links_curtos SET cliques = cliques + 1, ultimo_acesso = CURRENT_TIMESTAMP WHERE id = ?').run(id);
}
function obterOuCriarCodigoCurto(imovel) {
  const imovelId = parseInt(imovel.id, 10);
  if (!imovelId || imovelId < 1) throw new Error('Imóvel inválido para compartilhamento.');
  const existente = db.prepare('SELECT codigo FROM links_curtos WHERE imovel_id = ? LIMIT 1').get(imovelId);
  if (existente && existente.codigo) return existente.codigo;

  const base = slugLinkCurto(`${imovel.titulo || ''} ${imovel.regiao || ''}`);
  const codigoBase = base.slice(0, 68) + '-' + imovelId;
  const inserir = db.prepare('INSERT INTO links_curtos (imovel_id, codigo) VALUES (?, ?)');
  for (let tentativa = 0; tentativa < 6; tentativa++) {
    const sufixo = tentativa === 0 ? '' : '-' + randomHex(3);
    const codigo = codigoBase.slice(0, 80 - sufixo.length) + sufixo;
    try {
      inserir.run(imovelId, codigo);
      return codigo;
    } catch (e) {
      const dup = db.prepare('SELECT codigo FROM links_curtos WHERE imovel_id = ? LIMIT 1').get(imovelId);
      if (dup && dup.codigo) return dup.codigo;
    }
  }
  throw new Error('Não foi possível gerar o link curto.');
}

// ---------- Admin: dashboard ----------
function obterDadosDashboard() {
  const contagens = db.prepare(
    `SELECT
        COUNT(*) AS total_imoveis,
        COALESCE(SUM(CASE WHEN status='disponivel' THEN 1 ELSE 0 END),0) AS imoveis_disponiveis,
        COALESCE(SUM(CASE WHEN status='alugado' THEN 1 ELSE 0 END),0) AS imoveis_alugados,
        COALESCE(SUM(CASE WHEN status='reservado' THEN 1 ELSE 0 END),0) AS imoveis_reservados,
        (SELECT COUNT(*) FROM clientes) AS total_clientes,
        (SELECT COUNT(*) FROM corretores) AS total_corretores,
        (SELECT COUNT(*) FROM contatos) AS total_contatos
     FROM imoveis`
  ).get();
  const ultimosImoveis = db.prepare(
    `SELECT id, titulo, regiao, preco, moeda, status, criado_em FROM imoveis ORDER BY criado_em DESC, id DESC LIMIT 5`
  ).all();
  const ultimosContatos = db.prepare(
    `SELECT nome, telefone, email, status, criado_em FROM contatos ORDER BY criado_em DESC, id DESC LIMIT 5`
  ).all();
  return { contagens: contagens || {}, ultimos_imoveis: ultimosImoveis, ultimos_contatos: ultimosContatos };
}

// ---------- Admin: imóveis ----------
function listarImoveisAdmin(filtros = {}) {
  const condicoes = [];
  const params = {};
  const busca = String(filtros.busca || '').trim();
  if (busca !== '') {
    condicoes.push('(titulo LIKE @busca OR endereco LIKE @busca)');
    params.busca = '%' + busca + '%';
  }
  for (const campo of ['status', 'regiao', 'tipo', 'faculdade_proxima']) {
    const valor = String(filtros[campo] || '').trim();
    if (valor !== '') { condicoes.push(`${campo} = @${campo}`); params[campo] = valor; }
  }
  const destaque = String(filtros.destaque || '');
  if (destaque === '0' || destaque === '1') { condicoes.push('destaque = @destaque'); params.destaque = parseInt(destaque, 10); }

  let sql = `SELECT id, titulo, tipo, finalidade, preco, moeda, regiao, faculdade_proxima,
                    status, destaque, imagem_principal, criado_em FROM imoveis`;
  if (condicoes.length) sql += ' WHERE ' + condicoes.join(' AND ');
  sql += ' ORDER BY criado_em DESC, id DESC';
  return db.prepare(sql).all(params);
}
function obterOpcoesFiltrosImoveis() {
  const opcoes = {};
  for (const campo of ['regiao', 'tipo', 'faculdade_proxima']) {
    opcoes[campo] = db.prepare(`SELECT DISTINCT ${campo} AS v FROM imoveis WHERE ${campo} <> '' ORDER BY ${campo}`).all().map((r) => r.v);
  }
  return opcoes;
}
function obterImovelAdmin(id) {
  return db.prepare('SELECT * FROM imoveis WHERE id = ? LIMIT 1').get(id) || null;
}

// ---------- Admin: clientes ----------
function listarClientesAdmin() {
  return db.prepare(
    `SELECT id, nome, telefone, email, documento, interesse, status, observacoes, criado_em, atualizado_em
     FROM clientes ORDER BY criado_em DESC, id DESC`
  ).all();
}
function obterClienteAdmin(id) {
  return db.prepare(
    `SELECT id, nome, telefone, email, documento, interesse, status, observacoes, criado_em, atualizado_em
     FROM clientes WHERE id = ? LIMIT 1`
  ).get(id) || null;
}

// ---------- Admin: contatos ----------
function listarContatosAdmin() {
  return db.prepare(
    `SELECT id, nome, telefone, email, assunto, mensagem, interesse, tipo_contato,
            data_reuniao, horario_reuniao, status, criado_em
     FROM contatos ORDER BY criado_em DESC, id DESC`
  ).all();
}

// ---------- Admin: escrita imóveis ----------
function inserirImovel(dados) {
  const info = db.prepare(
    `INSERT INTO imoveis (titulo, tipo, finalidade, preco, moeda, regiao, faculdade_proxima, endereco,
        area, quartos, banheiros, vagas, status, destaque, mobiliado, descricao_curta, descricao_completa,
        imagem_principal, latitude, longitude)
     VALUES (@titulo,@tipo,@finalidade,@preco,@moeda,@regiao,@faculdade_proxima,@endereco,
        @area,@quartos,@banheiros,@vagas,@status,@destaque,@mobiliado,@descricao_curta,@descricao_completa,
        @imagem_principal,@latitude,@longitude)`
  ).run(dados);
  return Number(info.lastInsertRowid);
}
function atualizarImovel(id, dados) {
  db.prepare(
    `UPDATE imoveis SET titulo=@titulo, tipo=@tipo, finalidade=@finalidade, preco=@preco, moeda=@moeda,
        regiao=@regiao, faculdade_proxima=@faculdade_proxima, endereco=@endereco, area=@area,
        quartos=@quartos, banheiros=@banheiros, vagas=@vagas, status=@status, destaque=@destaque,
        mobiliado=@mobiliado, descricao_curta=@descricao_curta, descricao_completa=@descricao_completa,
        imagem_principal=@imagem_principal, latitude=@latitude, longitude=@longitude
     WHERE id=@id`
  ).run(Object.assign({ id }, dados));
}
function proximaOrdemFoto(imovelId) {
  return Number(db.prepare('SELECT COALESCE(MAX(ordem),0) AS m FROM imovel_fotos WHERE imovel_id = ?').get(imovelId).m);
}
function inserirFoto(imovelId, caminho, ordem) {
  db.prepare('INSERT INTO imovel_fotos (imovel_id, caminho, ordem) VALUES (?, ?, ?)').run(imovelId, caminho, ordem);
}
function proximaOrdemVideo(imovelId) {
  return Number(db.prepare('SELECT COALESCE(MAX(ordem),0) AS m FROM imovel_videos WHERE imovel_id = ?').get(imovelId).m);
}
function inserirVideo(imovelId, v, ordem) {
  db.prepare('INSERT INTO imovel_videos (imovel_id, titulo, url, tipo, ordem) VALUES (?,?,?,?,?)').run(imovelId, v.titulo, v.url, v.tipo, ordem);
}
function atualizarVideo(videoId, imovelId, v) {
  db.prepare('UPDATE imovel_videos SET titulo=?, url=?, tipo=? WHERE id=? AND imovel_id=?').run(v.titulo, v.url, v.tipo, videoId, imovelId);
}
function excluirVideo(videoId, imovelId) {
  db.prepare('DELETE FROM imovel_videos WHERE id=? AND imovel_id=?').run(videoId, imovelId);
}
function obterCaminhoFoto(fotoId, imovelId) {
  const r = db.prepare('SELECT caminho FROM imovel_fotos WHERE id=? AND imovel_id=?').get(fotoId, imovelId);
  return r ? r.caminho : null;
}
function excluirFoto(fotoId, imovelId) {
  return db.prepare('DELETE FROM imovel_fotos WHERE id=? AND imovel_id=?').run(fotoId, imovelId).changes;
}
function excluirImovel(id) {
  // Coleta caminhos para remover os arquivos depois.
  const principal = db.prepare('SELECT imagem_principal FROM imoveis WHERE id=?').get(id);
  if (!principal) return null;
  const fotos = db.prepare('SELECT caminho FROM imovel_fotos WHERE imovel_id=?').all(id).map((r) => r.caminho);
  db.prepare('DELETE FROM imoveis WHERE id=?').run(id); // CASCADE remove fotos/videos/links
  return { imagemPrincipal: principal.imagem_principal, fotos };
}

// ---------- Admin: escrita clientes ----------
function inserirCliente(d) {
  db.prepare(
    `INSERT INTO clientes (nome, telefone, email, documento, interesse, status, observacoes, origem)
     VALUES (@nome,@telefone,@email,@documento,@interesse,@status,@observacoes,'admin')`
  ).run(d);
}
function atualizarCliente(id, d) {
  db.prepare(
    `UPDATE clientes SET nome=@nome, telefone=@telefone, email=@email, documento=@documento,
        interesse=@interesse, status=@status, observacoes=@observacoes WHERE id=@id`
  ).run(Object.assign({ id }, d));
}
function excluirCliente(id) {
  return db.prepare('DELETE FROM clientes WHERE id=?').run(id).changes;
}

// ---------- Admin: contatos ----------
function atualizarStatusContato(id, status) {
  db.prepare('UPDATE contatos SET status=? WHERE id=?').run(status, id);
}
function excluirContato(id) {
  db.prepare('DELETE FROM contatos WHERE id=?').run(id);
}

// ---------- Admin: configurações (hero) ----------
function salvarImagemHero(novaImagem) {
  const atual = db.prepare('SELECT id, imagem_hero FROM configuracoes ORDER BY id ASC LIMIT 1').get();
  if (atual) {
    db.prepare('UPDATE configuracoes SET imagem_hero=? WHERE id=?').run(novaImagem, atual.id);
    return atual.imagem_hero || null;
  }
  db.prepare('INSERT INTO configuracoes (nome_site, imagem_hero) VALUES (?, ?)').run('Jota Imóveis', novaImagem);
  return null;
}

const transacao = (fn) => db.transaction(fn);

module.exports = {
  db,
  transacao,
  inserirImovel,
  atualizarImovel,
  proximaOrdemFoto,
  inserirFoto,
  proximaOrdemVideo,
  inserirVideo,
  atualizarVideo,
  excluirVideo,
  obterCaminhoFoto,
  excluirFoto,
  excluirImovel,
  inserirCliente,
  atualizarCliente,
  excluirCliente,
  atualizarStatusContato,
  excluirContato,
  salvarImagemHero,
  buscarUsuarioPorLogin,
  marcarUltimoLogin,
  obterImagemHero,
  obterConfiguracao,
  listarDestaquesPublicos,
  listarImoveisPublicos,
  obterOpcoesCatalogo,
  obterImovelPublico,
  obterFotosImovel,
  obterVideosImovel,
  obterLinkPorCodigo,
  registrarCliqueLink,
  obterOuCriarCodigoCurto,
  obterDadosDashboard,
  listarImoveisAdmin,
  obterOpcoesFiltrosImoveis,
  obterImovelAdmin,
  listarClientesAdmin,
  obterClienteAdmin,
  listarContatosAdmin,
};

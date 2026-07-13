'use strict';

const fs = require('fs');
const path = require('path');
const Database = require('better-sqlite3');
const bcrypt = require('bcryptjs');
const config = require('./config');

fs.mkdirSync(path.dirname(config.DB_PATH), { recursive: true });

const db = new Database(config.DB_PATH);
db.pragma('journal_mode = WAL');
db.pragma('foreign_keys = ON');

const SCHEMA = `
CREATE TABLE IF NOT EXISTS usuarios_admin (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nome TEXT NOT NULL,
  usuario TEXT NOT NULL UNIQUE,
  email TEXT NOT NULL,
  senha_hash TEXT NOT NULL,
  nivel TEXT NOT NULL DEFAULT 'administrador',
  ativo INTEGER NOT NULL DEFAULT 1,
  ultimo_login TEXT,
  criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS imoveis (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  titulo TEXT NOT NULL,
  tipo TEXT NOT NULL DEFAULT 'Apartamento',
  finalidade TEXT NOT NULL DEFAULT 'Aluguel',
  preco REAL NOT NULL DEFAULT 0,
  moeda TEXT NOT NULL DEFAULT 'USD',
  regiao TEXT NOT NULL,
  faculdade_proxima TEXT NOT NULL,
  endereco TEXT NOT NULL,
  area REAL NOT NULL DEFAULT 0,
  quartos INTEGER NOT NULL DEFAULT 0,
  banheiros INTEGER NOT NULL DEFAULT 0,
  vagas INTEGER NOT NULL DEFAULT 0,
  status TEXT NOT NULL DEFAULT 'disponivel',
  destaque INTEGER NOT NULL DEFAULT 0,
  mobiliado INTEGER NOT NULL DEFAULT 0,
  descricao_curta TEXT,
  descricao_completa TEXT,
  imagem_principal TEXT,
  latitude REAL,
  longitude REAL,
  criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_imoveis_regiao ON imoveis(regiao);
CREATE INDEX IF NOT EXISTS idx_imoveis_faculdade ON imoveis(faculdade_proxima);
CREATE INDEX IF NOT EXISTS idx_imoveis_status ON imoveis(status);
CREATE INDEX IF NOT EXISTS idx_imoveis_destaque ON imoveis(destaque);

CREATE TABLE IF NOT EXISTS imovel_fotos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  imovel_id INTEGER NOT NULL,
  caminho TEXT NOT NULL,
  ordem INTEGER NOT NULL DEFAULT 0,
  criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (imovel_id) REFERENCES imoveis(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_imovel_fotos_imovel ON imovel_fotos(imovel_id);

CREATE TABLE IF NOT EXISTS imovel_videos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  imovel_id INTEGER NOT NULL,
  titulo TEXT NOT NULL,
  url TEXT NOT NULL,
  tipo TEXT NOT NULL DEFAULT 'link',
  ordem INTEGER NOT NULL DEFAULT 0,
  criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (imovel_id) REFERENCES imoveis(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_imovel_videos_imovel ON imovel_videos(imovel_id);

CREATE TABLE IF NOT EXISTS links_curtos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  imovel_id INTEGER NOT NULL UNIQUE,
  codigo TEXT NOT NULL UNIQUE,
  cliques INTEGER NOT NULL DEFAULT 0,
  criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ultimo_acesso TEXT,
  FOREIGN KEY (imovel_id) REFERENCES imoveis(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS clientes (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nome TEXT NOT NULL,
  telefone TEXT NOT NULL,
  email TEXT,
  documento TEXT,
  interesse TEXT,
  regiao_interesse TEXT,
  observacoes TEXT,
  origem TEXT NOT NULL DEFAULT 'site',
  status TEXT NOT NULL DEFAULT 'novo' CHECK (status IN ('novo','em_atendimento','ativo','inativo')),
  criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_clientes_status ON clientes(status);

CREATE TABLE IF NOT EXISTS corretores (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nome TEXT NOT NULL,
  telefone TEXT NOT NULL,
  email TEXT,
  foto TEXT,
  cargo TEXT NOT NULL DEFAULT 'Corretor',
  status TEXT NOT NULL DEFAULT 'ativo',
  criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_corretores_status ON corretores(status);

CREATE TABLE IF NOT EXISTS contatos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nome TEXT NOT NULL,
  telefone TEXT,
  email TEXT,
  assunto TEXT,
  mensagem TEXT NOT NULL,
  interesse TEXT,
  tipo_contato TEXT NOT NULL DEFAULT 'site',
  data_reuniao TEXT,
  horario_reuniao TEXT,
  origem TEXT NOT NULL DEFAULT 'site',
  status TEXT NOT NULL DEFAULT 'novo' CHECK (status IN ('novo','em_atendimento','concluido')),
  criado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_contatos_status ON contatos(status);

CREATE TABLE IF NOT EXISTS configuracoes (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nome_site TEXT NOT NULL,
  imagem_hero TEXT,
  whatsapp TEXT,
  telefone TEXT,
  email TEXT,
  endereco TEXT,
  instagram TEXT,
  facebook TEXT,
  horario_atendimento TEXT,
  atualizado_em TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Mantém atualizado_em em dia (equivalente ao ON UPDATE CURRENT_TIMESTAMP do MySQL).
CREATE TRIGGER IF NOT EXISTS trg_imoveis_upd AFTER UPDATE ON imoveis
  BEGIN UPDATE imoveis SET atualizado_em = CURRENT_TIMESTAMP WHERE id = NEW.id; END;
CREATE TRIGGER IF NOT EXISTS trg_clientes_upd AFTER UPDATE ON clientes
  BEGIN UPDATE clientes SET atualizado_em = CURRENT_TIMESTAMP WHERE id = NEW.id; END;
CREATE TRIGGER IF NOT EXISTS trg_corretores_upd AFTER UPDATE ON corretores
  BEGIN UPDATE corretores SET atualizado_em = CURRENT_TIMESTAMP WHERE id = NEW.id; END;
CREATE TRIGGER IF NOT EXISTS trg_config_upd AFTER UPDATE ON configuracoes
  BEGIN UPDATE configuracoes SET atualizado_em = CURRENT_TIMESTAMP WHERE id = NEW.id; END;
`;

db.exec(SCHEMA);

function seed() {
  const total = db.prepare('SELECT COUNT(*) AS n FROM usuarios_admin').get().n;
  if (total > 0) return;

  const senhaHash = bcrypt.hashSync(config.SEED_ADMIN_PASSWORD, 12);
  db.prepare(
    `INSERT INTO usuarios_admin (nome, usuario, email, senha_hash, nivel, ativo)
     VALUES (?, ?, ?, ?, 'administrador', 1)`
  ).run('Administrador Jota Imoveis', config.SEED_ADMIN_USER, 'admin@jotaimoveis.com.py', senhaHash);

  const insImovel = db.prepare(
    `INSERT INTO imoveis
       (titulo, tipo, finalidade, preco, moeda, regiao, faculdade_proxima, endereco, area, quartos, banheiros, vagas, status, destaque, mobiliado, descricao_curta, descricao_completa, imagem_principal, latitude, longitude)
     VALUES (@titulo,@tipo,@finalidade,@preco,@moeda,@regiao,@faculdade_proxima,@endereco,@area,@quartos,@banheiros,@vagas,@status,@destaque,@mobiliado,@descricao_curta,@descricao_completa,@imagem_principal,@latitude,@longitude)`
  );
  const imoveis = [
    ['Apartamento mobiliado proximo a UCP','Apartamento','Aluguel',550,'USD','Plaza City / UCP','UCP','Regiao Plaza City, Ciudad del Este',62,2,1,1,'disponivel',1,1,'Pratico para estudantes da UCP.','Apartamento mobiliado com acesso rapido a UCP, hospital, mercados e transporte.','https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=900',-25.5138,-54.6215],
    ['Apartamento na Regiao do Lago','Apartamento','Aluguel',480,'USD','Regiao do Lago','Universidad del Este','Regiao do Lago, Ciudad del Este',58,2,1,1,'disponivel',1,0,'Boa localizacao para a rotina universitaria.','Apartamento com dois quartos e acesso facilitado a faculdades e servicos da Regiao do Lago.','https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=900',-25.5059,-54.6122],
    ['Studio com acesso a UNINTER','Studio','Aluguel',380,'USD','Proximo as faculdades','UNINTER','Regiao universitaria, Ciudad del Este',35,1,1,0,'disponivel',1,1,'Studio compacto proximo a UNINTER.','Opcao mobiliada para estudante que busca praticidade e menor deslocamento.','https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=900',-25.5169,-54.6101],
    ['Apartamento na Avenida Sao Jose','Apartamento','Aluguel',420,'USD','Avenida Sao Jose','Outras faculdades','Avenida Sao Jose, Ciudad del Este',52,2,1,1,'reservado',0,0,'Localizacao com acesso a transporte e comercio.','Apartamento funcional em uma das principais vias de Ciudad del Este.','https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=900',-25.5234,-54.6248],
    ['Apartamento amplo no Centro','Apartamento','Aluguel',650,'USD','Centro','Outras faculdades','Centro, Ciudad del Este',88,3,2,1,'disponivel',0,1,'Mais espaco e praticidade no Centro.','Apartamento de tres quartos indicado para estudantes que desejam dividir o aluguel.','https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=900',-25.5095,-54.6110],
    ['Kitnet economica para estudante','Kitnet','Aluguel',290,'USD','Centro / regioes proximas','Universidad del Este','Referencia proxima ao transporte publico',28,1,1,0,'alugado',0,0,'Opcao compacta com aluguel economico.','Kitnet para uma pessoa, com facil deslocamento para faculdade e comercio.','https://images.unsplash.com/photo-1536376072261-38c75010e6c9?w=900',-25.5181,-54.6173],
  ];
  const cols = ['titulo','tipo','finalidade','preco','moeda','regiao','faculdade_proxima','endereco','area','quartos','banheiros','vagas','status','destaque','mobiliado','descricao_curta','descricao_completa','imagem_principal','latitude','longitude'];
  for (const row of imoveis) insImovel.run(Object.fromEntries(cols.map((c, i) => [c, row[i]])));

  const insFoto = db.prepare('INSERT INTO imovel_fotos (imovel_id, caminho, ordem) VALUES (?, ?, ?)');
  [[1,'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=1200',1],
   [1,'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200',2],
   [2,'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=1200',1],
   [3,'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1200',1]].forEach((r) => insFoto.run(r));

  const insCliente = db.prepare(
    `INSERT INTO clientes (nome, telefone, email, documento, interesse, regiao_interesse, observacoes, origem, status)
     VALUES (?,?,?,?,?,?,?,?,?)`
  );
  [['Mariana Souza','+595 981 100100','mariana@example.com',null,'Apartamento de dois quartos','Plaza City / UCP','Estuda na UCP e busca imovel mobiliado.','site','novo'],
   ['Carlos Ferreira','+595 982 200200','carlos@example.com',null,'Studio ou kitnet','Proximo as faculdades','Pretende mudar no proximo mes.','whatsapp','em_atendimento'],
   ['Ana Martins','+595 983 300300','ana@example.com',null,'Apartamento para dividir','Regiao do Lago','Orcamento de ate USD 600.','indicacao','ativo']].forEach((r) => insCliente.run(r));

  const insCorretor = db.prepare('INSERT INTO corretores (nome, telefone, email, foto, cargo, status) VALUES (?,?,?,?,?,?)');
  [['Ana Paula Rios','+595 984 111111','ana@jotaimoveis.com.py','uploads/corretores/ana-paula.jpg','Consultora de Locacao','ativo'],
   ['Carlos Ortega','+595 984 222222','carlos@jotaimoveis.com.py','uploads/corretores/carlos-ortega.jpg','Corretor','ativo'],
   ['Fernanda Lima','+595 984 333333','fernanda@jotaimoveis.com.py','uploads/corretores/fernanda-lima.jpg','Atendimento ao Estudante','ativo']].forEach((r) => insCorretor.run(r));

  const insContato = db.prepare(
    `INSERT INTO contatos (nome, telefone, email, assunto, mensagem, interesse, tipo_contato, origem, status)
     VALUES (?,?,?,?,?,?,?,?,?)`
  );
  [['Joao Pereira','+595 985 400400','joao@example.com','Visita a apartamento','Gostaria de agendar uma visita ao apartamento proximo a UCP.','Apartamento proximo a UCP','site','site','novo'],
   ['Beatriz Almeida','+595 986 500500','beatriz@example.com','Busca por kitnet','Busco uma kitnet mobiliada para o proximo semestre.','Kitnet mobiliada','whatsapp','whatsapp','em_atendimento']].forEach((r) => insContato.run(r));

  db.prepare(
    `INSERT INTO configuracoes (nome_site, imagem_hero, whatsapp, telefone, email, endereco, instagram, facebook, horario_atendimento)
     VALUES (?,?,?,?,?,?,?,?,?)`
  ).run('Jota Imoveis', null, '+595 21 555-0100', '(021) 555-0100', 'contato@jotaimoveis.com.py', 'Ciudad del Este, Paraguai', 'https://instagram.com/jotaimoveis', 'https://facebook.com/jotaimoveis', 'Segunda a sexta, 08:00 as 18:00; sabado, 09:00 as 13:00');
}

seed();

module.exports = db;

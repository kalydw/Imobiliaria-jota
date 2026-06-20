CREATE DATABASE IF NOT EXISTS jota_imoveis
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE jota_imoveis;

CREATE TABLE IF NOT EXISTS usuarios_admin (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    usuario VARCHAR(80) NOT NULL UNIQUE,
    email VARCHAR(160) NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    nivel VARCHAR(30) NOT NULL DEFAULT 'administrador',
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_login DATETIME NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS imoveis (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(180) NOT NULL,
    tipo VARCHAR(50) NOT NULL DEFAULT 'Apartamento',
    finalidade VARCHAR(30) NOT NULL DEFAULT 'Aluguel',
    preco DECIMAL(12,2) NOT NULL DEFAULT 0,
    moeda VARCHAR(10) NOT NULL DEFAULT 'USD',
    regiao VARCHAR(120) NOT NULL,
    faculdade_proxima VARCHAR(120) NOT NULL,
    endereco VARCHAR(255) NOT NULL,
    area DECIMAL(10,2) NOT NULL DEFAULT 0,
    quartos INT UNSIGNED NOT NULL DEFAULT 0,
    banheiros INT UNSIGNED NOT NULL DEFAULT 0,
    vagas INT UNSIGNED NOT NULL DEFAULT 0,
    status VARCHAR(40) NOT NULL DEFAULT 'disponivel',
    destaque TINYINT(1) NOT NULL DEFAULT 0,
    mobiliado TINYINT(1) NOT NULL DEFAULT 0,
    descricao_curta TEXT,
    descricao_completa TEXT,
    imagem_principal VARCHAR(255) DEFAULT NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_imoveis_regiao (regiao),
    INDEX idx_imoveis_faculdade (faculdade_proxima),
    INDEX idx_imoveis_status (status),
    INDEX idx_imoveis_destaque (destaque)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS imovel_fotos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    imovel_id INT UNSIGNED NOT NULL,
    caminho VARCHAR(255) NOT NULL,
    ordem INT UNSIGNED NOT NULL DEFAULT 0,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_imovel_fotos_imovel (imovel_id),
    CONSTRAINT fk_imovel_fotos_imovel
        FOREIGN KEY (imovel_id) REFERENCES imoveis(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS imovel_videos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    imovel_id INT UNSIGNED NOT NULL,
    titulo VARCHAR(160) NOT NULL,
    url VARCHAR(2048) NOT NULL,
    tipo VARCHAR(40) NOT NULL DEFAULT 'link',
    ordem INT UNSIGNED NOT NULL DEFAULT 0,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_imovel_videos_imovel (imovel_id),
    CONSTRAINT fk_imovel_videos_imovel
        FOREIGN KEY (imovel_id) REFERENCES imoveis(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS links_curtos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    imovel_id INT UNSIGNED NOT NULL,
    codigo VARCHAR(80) NOT NULL,
    cliques INT UNSIGNED NOT NULL DEFAULT 0,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ultimo_acesso DATETIME DEFAULT NULL,
    UNIQUE KEY uk_links_curtos_codigo (codigo),
    UNIQUE KEY uk_links_curtos_imovel (imovel_id),
    CONSTRAINT fk_links_curtos_imovel
        FOREIGN KEY (imovel_id) REFERENCES imoveis(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS clientes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    telefone VARCHAR(50) NOT NULL,
    email VARCHAR(160) DEFAULT NULL,
    documento VARCHAR(80) DEFAULT NULL,
    interesse VARCHAR(160) DEFAULT NULL,
    regiao_interesse VARCHAR(120) DEFAULT NULL,
    observacoes TEXT,
    origem VARCHAR(80) NOT NULL DEFAULT 'site',
    status ENUM('novo', 'em_atendimento', 'ativo', 'inativo') NOT NULL DEFAULT 'novo',
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_clientes_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE clientes
    ADD COLUMN IF NOT EXISTS documento VARCHAR(80) DEFAULT NULL AFTER email,
    CHANGE COLUMN IF EXISTS observacao observacoes TEXT NULL;

UPDATE clientes
SET status = 'ativo'
WHERE status NOT IN ('novo', 'em_atendimento', 'ativo', 'inativo');

ALTER TABLE clientes
    MODIFY COLUMN status ENUM('novo', 'em_atendimento', 'ativo', 'inativo') NOT NULL DEFAULT 'novo';

CREATE TABLE IF NOT EXISTS corretores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    telefone VARCHAR(50) NOT NULL,
    email VARCHAR(160) DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    cargo VARCHAR(100) NOT NULL DEFAULT 'Corretor',
    status VARCHAR(50) NOT NULL DEFAULT 'ativo',
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_corretores_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contatos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    telefone VARCHAR(50) DEFAULT NULL,
    email VARCHAR(160) DEFAULT NULL,
    assunto VARCHAR(180) DEFAULT NULL,
    mensagem TEXT NOT NULL,
    interesse VARCHAR(255) DEFAULT NULL,
    tipo_contato VARCHAR(80) NOT NULL DEFAULT 'site',
    data_reuniao DATE DEFAULT NULL,
    horario_reuniao TIME DEFAULT NULL,
    origem VARCHAR(80) NOT NULL DEFAULT 'site',
    status ENUM('novo', 'em_atendimento', 'concluido') NOT NULL DEFAULT 'novo',
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_contatos_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE contatos
    ADD COLUMN IF NOT EXISTS assunto VARCHAR(180) DEFAULT NULL AFTER email,
    ADD COLUMN IF NOT EXISTS interesse VARCHAR(255) DEFAULT NULL AFTER mensagem,
    ADD COLUMN IF NOT EXISTS tipo_contato VARCHAR(80) NOT NULL DEFAULT 'site' AFTER interesse,
    ADD COLUMN IF NOT EXISTS data_reuniao DATE DEFAULT NULL AFTER tipo_contato,
    ADD COLUMN IF NOT EXISTS horario_reuniao TIME DEFAULT NULL AFTER data_reuniao,
    MODIFY COLUMN status ENUM('novo', 'em_atendimento', 'concluido') NOT NULL DEFAULT 'novo';

CREATE TABLE IF NOT EXISTS configuracoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome_site VARCHAR(150) NOT NULL,
    imagem_hero VARCHAR(255) DEFAULT NULL,
    whatsapp VARCHAR(50) DEFAULT NULL,
    telefone VARCHAR(50) DEFAULT NULL,
    email VARCHAR(160) DEFAULT NULL,
    endereco VARCHAR(255) DEFAULT NULL,
    instagram VARCHAR(255) DEFAULT NULL,
    facebook VARCHAR(255) DEFAULT NULL,
    horario_atendimento VARCHAR(160) DEFAULT NULL,
    atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE configuracoes
    ADD COLUMN IF NOT EXISTS imagem_hero VARCHAR(255) DEFAULT NULL AFTER nome_site;

INSERT INTO usuarios_admin
    (nome, usuario, email, senha_hash, nivel, ativo)
VALUES
    ('Administrador Jota Imoveis', 'admin', 'admin@jotaimoveis.com.py', '$2y$12$dxVmxzpU3kWpFIlKSlKOgue8fxsTDDmX5cOxEBWrjf.u2iGyTy4Lq', 'administrador', 1);

INSERT INTO imoveis
    (titulo, tipo, finalidade, preco, moeda, regiao, faculdade_proxima, endereco, area, quartos, banheiros, vagas, status, destaque, mobiliado, descricao_curta, descricao_completa, imagem_principal, latitude, longitude)
VALUES
    ('Apartamento mobiliado proximo a UCP', 'Apartamento', 'Aluguel', 550.00, 'USD', 'Plaza City / UCP', 'UCP', 'Regiao Plaza City, Ciudad del Este', 62.00, 2, 1, 1, 'disponivel', 1, 1, 'Pratico para estudantes da UCP.', 'Apartamento mobiliado com acesso rapido a UCP, hospital, mercados e transporte.', 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=900', -25.5138000, -54.6215000),
    ('Apartamento na Regiao do Lago', 'Apartamento', 'Aluguel', 480.00, 'USD', 'Regiao do Lago', 'Universidad del Este', 'Regiao do Lago, Ciudad del Este', 58.00, 2, 1, 1, 'disponivel', 1, 0, 'Boa localizacao para a rotina universitaria.', 'Apartamento com dois quartos e acesso facilitado a faculdades e servicos da Regiao do Lago.', 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=900', -25.5059000, -54.6122000),
    ('Studio com acesso a UNINTER', 'Studio', 'Aluguel', 380.00, 'USD', 'Proximo as faculdades', 'UNINTER', 'Regiao universitaria, Ciudad del Este', 35.00, 1, 1, 0, 'disponivel', 1, 1, 'Studio compacto proximo a UNINTER.', 'Opcao mobiliada para estudante que busca praticidade e menor deslocamento.', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=900', -25.5169000, -54.6101000),
    ('Apartamento na Avenida Sao Jose', 'Apartamento', 'Aluguel', 420.00, 'USD', 'Avenida Sao Jose', 'Outras faculdades', 'Avenida Sao Jose, Ciudad del Este', 52.00, 2, 1, 1, 'reservado', 0, 0, 'Localizacao com acesso a transporte e comercio.', 'Apartamento funcional em uma das principais vias de Ciudad del Este.', 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=900', -25.5234000, -54.6248000),
    ('Apartamento amplo no Centro', 'Apartamento', 'Aluguel', 650.00, 'USD', 'Centro', 'Outras faculdades', 'Centro, Ciudad del Este', 88.00, 3, 2, 1, 'disponivel', 0, 1, 'Mais espaco e praticidade no Centro.', 'Apartamento de tres quartos indicado para estudantes que desejam dividir o aluguel.', 'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=900', -25.5095000, -54.6110000),
    ('Kitnet economica para estudante', 'Kitnet', 'Aluguel', 290.00, 'USD', 'Centro / regioes proximas', 'Universidad del Este', 'Referencia proxima ao transporte publico', 28.00, 1, 1, 0, 'alugado', 0, 0, 'Opcao compacta com aluguel economico.', 'Kitnet para uma pessoa, com facil deslocamento para faculdade e comercio.', 'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?w=900', -25.5181000, -54.6173000);

INSERT INTO imovel_fotos (imovel_id, caminho, ordem) VALUES
    (1, 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=1200', 1),
    (1, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200', 2),
    (2, 'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=1200', 1),
    (3, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1200', 1);

INSERT INTO clientes
    (nome, telefone, email, documento, interesse, regiao_interesse, observacoes, origem, status)
VALUES
    ('Mariana Souza', '+595 981 100100', 'mariana@example.com', NULL, 'Apartamento de dois quartos', 'Plaza City / UCP', 'Estuda na UCP e busca imovel mobiliado.', 'site', 'novo'),
    ('Carlos Ferreira', '+595 982 200200', 'carlos@example.com', NULL, 'Studio ou kitnet', 'Proximo as faculdades', 'Pretende mudar no proximo mes.', 'whatsapp', 'em_atendimento'),
    ('Ana Martins', '+595 983 300300', 'ana@example.com', NULL, 'Apartamento para dividir', 'Regiao do Lago', 'Orcamento de ate USD 600.', 'indicacao', 'ativo');

INSERT INTO corretores
    (nome, telefone, email, foto, cargo, status)
VALUES
    ('Ana Paula Rios', '+595 984 111111', 'ana@jotaimoveis.com.py', 'uploads/corretores/ana-paula.jpg', 'Consultora de Locacao', 'ativo'),
    ('Carlos Ortega', '+595 984 222222', 'carlos@jotaimoveis.com.py', 'uploads/corretores/carlos-ortega.jpg', 'Corretor', 'ativo'),
    ('Fernanda Lima', '+595 984 333333', 'fernanda@jotaimoveis.com.py', 'uploads/corretores/fernanda-lima.jpg', 'Atendimento ao Estudante', 'ativo');

INSERT INTO contatos
    (nome, telefone, email, assunto, mensagem, interesse, tipo_contato, origem, status)
VALUES
    ('Joao Pereira', '+595 985 400400', 'joao@example.com', 'Visita a apartamento', 'Gostaria de agendar uma visita ao apartamento proximo a UCP.', 'Apartamento proximo a UCP', 'site', 'site', 'novo'),
    ('Beatriz Almeida', '+595 986 500500', 'beatriz@example.com', 'Busca por kitnet', 'Busco uma kitnet mobiliada para o proximo semestre.', 'Kitnet mobiliada', 'whatsapp', 'whatsapp', 'em_atendimento');

INSERT INTO configuracoes
    (nome_site, imagem_hero, whatsapp, telefone, email, endereco, instagram, facebook, horario_atendimento)
VALUES
    ('Jota Imoveis', NULL, '+595 21 555-0100', '(021) 555-0100', 'contato@jotaimoveis.com.py', 'Ciudad del Este, Paraguai', 'https://instagram.com/jotaimoveis', 'https://facebook.com/jotaimoveis', 'Segunda a sexta, 08:00 as 18:00; sabado, 09:00 as 13:00');

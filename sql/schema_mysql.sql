CREATE DATABASE IF NOT EXISTS ugd CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ugd;

DROP TABLE IF EXISTS jogadores;
DROP TABLE IF EXISTS modalidades;
DROP TABLE IF EXISTS paises;

CREATE TABLE paises (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL UNIQUE,
    sigla CHAR(2) NOT NULL UNIQUE,
    continente VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE modalidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL UNIQUE,
    descricao VARCHAR(255) NOT NULL DEFAULT '',
    vagas INT NOT NULL,
    CONSTRAINT ck_vagas CHECK (vagas BETWEEN 1 AND 500)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE jogadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    idade SMALLINT NOT NULL,
    nivel SMALLINT NOT NULL,
    status VARCHAR(12) NOT NULL DEFAULT 'em_teste',
    pais_id INT NOT NULL,
    modalidade_id INT NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT ck_idade CHECK (idade BETWEEN 16 AND 40),
    CONSTRAINT ck_nivel CHECK (nivel BETWEEN 1 AND 100),
    CONSTRAINT ck_status CHECK (status IN ('em_teste', 'ativo', 'desligado')),
    CONSTRAINT ck_teste_nivel CHECK (status <> 'em_teste' OR nivel <= 70),
    CONSTRAINT fk_jogador_pais FOREIGN KEY (pais_id) REFERENCES paises (id) ON DELETE RESTRICT,
    CONSTRAINT fk_jogador_modalidade FOREIGN KEY (modalidade_id) REFERENCES modalidades (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO paises (nome, sigla, continente) VALUES
('Brasil', 'BR', 'América do Sul'),
('Argentina', 'AR', 'América do Sul'),
('Uruguai', 'UY', 'América do Sul'),
('Colômbia', 'CO', 'América do Sul'),
('México', 'MX', 'América do Norte'),
('Estados Unidos', 'US', 'América do Norte'),
('Portugal', 'PT', 'Europa'),
('Espanha', 'ES', 'Europa'),
('França', 'FR', 'Europa'),
('Alemanha', 'DE', 'Europa'),
('Inglaterra', 'GB', 'Europa'),
('Nigéria', 'NG', 'África'),
('Senegal', 'SN', 'África'),
('Japão', 'JP', 'Ásia'),
('Coreia do Sul', 'KR', 'Ásia'),
('Austrália', 'AU', 'Oceania');

INSERT INTO modalidades (nome, descricao, vagas) VALUES
('Futebol de Campo', 'Formação de atletas para o jogo coletivo de alto rendimento.', 30),
('Futsal', 'Velocidade, drible curto e tomada de decisão em espaço reduzido.', 20),
('E-Sports', 'Estratégia, reflexo e trabalho em equipe nas arenas digitais.', 25),
('Basquete', 'Arremesso, defesa e leitura de jogo na quadra.', 15),
('Vôlei', 'Saque, bloqueio e ataque com foco em sincronia.', 15);

INSERT INTO jogadores (nome, email, idade, nivel, status, pais_id, modalidade_id) VALUES
('Lucas Almeida', 'lucas.almeida@ugd.edu', 21, 78, 'ativo', 1, 1),
('Matías Fernández', 'matias.fernandez@ugd.edu', 23, 82, 'ativo', 2, 1),
('Diego Suárez', 'diego.suarez@ugd.edu', 25, 74, 'ativo', 3, 2),
('Camila Rojas', 'camila.rojas@ugd.edu', 19, 61, 'em_teste', 4, 3),
('Carlos Mendoza', 'carlos.mendoza@ugd.edu', 22, 66, 'em_teste', 5, 4),
('Emily Johnson', 'emily.johnson@ugd.edu', 20, 88, 'ativo', 6, 5),
('João Ferreira', 'joao.ferreira@ugd.edu', 24, 70, 'ativo', 7, 1),
('Pablo García', 'pablo.garcia@ugd.edu', 27, 85, 'ativo', 8, 2),
('Louis Dubois', 'louis.dubois@ugd.edu', 18, 55, 'em_teste', 9, 3),
('Jonas Weber', 'jonas.weber@ugd.edu', 26, 79, 'ativo', 10, 4),
('Oliver Smith', 'oliver.smith@ugd.edu', 28, 72, 'ativo', 11, 1),
('Chinedu Okafor', 'chinedu.okafor@ugd.edu', 21, 90, 'ativo', 12, 1),
('Mamadou Diop', 'mamadou.diop@ugd.edu', 22, 68, 'em_teste', 13, 2),
('Haruto Tanaka', 'haruto.tanaka@ugd.edu', 19, 92, 'ativo', 14, 3),
('Min-jun Kim', 'minjun.kim@ugd.edu', 20, 95, 'ativo', 15, 3),
('Jack Wilson', 'jack.wilson@ugd.edu', 30, 64, 'desligado', 16, 5),
('Ana Beatriz Costa', 'ana.costa@ugd.edu', 22, 77, 'ativo', 1, 5),
('Rafael Moreira', 'rafael.moreira@ugd.edu', 17, 58, 'em_teste', 1, 4),
('Sofía Martínez', 'sofia.martinez@ugd.edu', 24, 83, 'ativo', 2, 5),
('Thiago Ribeiro', 'thiago.ribeiro@ugd.edu', 23, 69, 'em_teste', 1, 3);

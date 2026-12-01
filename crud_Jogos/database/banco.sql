-- SCRIPT SQL DO PROJETO CRUD DE JOGOS
-- Execute este arquivo pelo phpMyAdmin na aba Importar.
-- Se o banco já existir, não execute este script novamente sem verificar os dados.

CREATE DATABASE IF NOT EXISTS crud_jogos
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE crud_jogos;

-- Tabela fixa 1: guarda os gêneros disponíveis.
CREATE TABLE IF NOT EXISTS generos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- Tabela fixa 2: guarda as plataformas disponíveis.
CREATE TABLE IF NOT EXISTS plataformas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- Tabela fixa 3: guarda as classificações indicativas.
CREATE TABLE IF NOT EXISTS classificacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

-- Tabela principal do CRUD. Os três campos *_id relacionam esta tabela às tabelas fixas.
CREATE TABLE IF NOT EXISTS jogos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    ano_lancamento INT NOT NULL,
    genero_id INT NOT NULL,
    plataforma_id INT NOT NULL,
    classificacao_id INT NOT NULL,
    CONSTRAINT fk_jogos_generos
        FOREIGN KEY (genero_id) REFERENCES generos(id),
    CONSTRAINT fk_jogos_plataformas
        FOREIGN KEY (plataforma_id) REFERENCES plataformas(id),
    CONSTRAINT fk_jogos_classificacoes
        FOREIGN KEY (classificacao_id) REFERENCES classificacoes(id)
) ENGINE=InnoDB;

-- Insere as opções fixas somente se ainda não existirem.
INSERT INTO generos (nome)
SELECT 'Ação' WHERE NOT EXISTS (SELECT 1 FROM generos WHERE nome = 'Ação');
INSERT INTO generos (nome)
SELECT 'Aventura' WHERE NOT EXISTS (SELECT 1 FROM generos WHERE nome = 'Aventura');
INSERT INTO generos (nome)
SELECT 'Esportes' WHERE NOT EXISTS (SELECT 1 FROM generos WHERE nome = 'Esportes');
INSERT INTO generos (nome)
SELECT 'Corrida' WHERE NOT EXISTS (SELECT 1 FROM generos WHERE nome = 'Corrida');
INSERT INTO generos (nome)
SELECT 'RPG' WHERE NOT EXISTS (SELECT 1 FROM generos WHERE nome = 'RPG');
INSERT INTO generos (nome)
SELECT 'Estratégia' WHERE NOT EXISTS (SELECT 1 FROM generos WHERE nome = 'Estratégia');

INSERT INTO plataformas (nome)
SELECT 'PC' WHERE NOT EXISTS (SELECT 1 FROM plataformas WHERE nome = 'PC');
INSERT INTO plataformas (nome)
SELECT 'PlayStation 5' WHERE NOT EXISTS (SELECT 1 FROM plataformas WHERE nome = 'PlayStation 5');
INSERT INTO plataformas (nome)
SELECT 'PlayStation 4' WHERE NOT EXISTS (SELECT 1 FROM plataformas WHERE nome = 'PlayStation 4');
INSERT INTO plataformas (nome)
SELECT 'Xbox Series X' WHERE NOT EXISTS (SELECT 1 FROM plataformas WHERE nome = 'Xbox Series X');
INSERT INTO plataformas (nome)
SELECT 'Xbox One' WHERE NOT EXISTS (SELECT 1 FROM plataformas WHERE nome = 'Xbox One');
INSERT INTO plataformas (nome)
SELECT 'Nintendo Switch' WHERE NOT EXISTS (SELECT 1 FROM plataformas WHERE nome = 'Nintendo Switch');

INSERT INTO classificacoes (nome)
SELECT 'Livre' WHERE NOT EXISTS (SELECT 1 FROM classificacoes WHERE nome = 'Livre');
INSERT INTO classificacoes (nome)
SELECT '10 anos' WHERE NOT EXISTS (SELECT 1 FROM classificacoes WHERE nome = '10 anos');
INSERT INTO classificacoes (nome)
SELECT '12 anos' WHERE NOT EXISTS (SELECT 1 FROM classificacoes WHERE nome = '12 anos');
INSERT INTO classificacoes (nome)
SELECT '14 anos' WHERE NOT EXISTS (SELECT 1 FROM classificacoes WHERE nome = '14 anos');
INSERT INTO classificacoes (nome)
SELECT '16 anos' WHERE NOT EXISTS (SELECT 1 FROM classificacoes WHERE nome = '16 anos');
INSERT INTO classificacoes (nome)
SELECT '18 anos' WHERE NOT EXISTS (SELECT 1 FROM classificacoes WHERE nome = '18 anos');

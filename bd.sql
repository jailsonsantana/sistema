DROP DATABASE IF EXISTS organizacao_docs;
CREATE DATABASE organizacao_docs;
USE organizacao_docs;

CREATE TABLE predios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

CREATE TABLE armarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    predio_id INT,
    FOREIGN KEY (predio_id) REFERENCES predios(id) ON DELETE CASCADE
);

CREATE TABLE pastas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    armario_id INT,
    FOREIGN KEY (armario_id) REFERENCES armarios(id) ON DELETE CASCADE
);

CREATE TABLE documentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT,
    pasta_id INT,
    FOREIGN KEY (pasta_id) REFERENCES pastas(id) ON DELETE CASCADE
);

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

INSERT INTO usuarios (nome, email, senha)
VALUES ('Jailson', 'contatojailsonsantana@gmail.com', '123ate10');

-- Renomear coluna email para cpf (se existir)
ALTER TABLE usuarios CHANGE COLUMN email cpf VARCHAR(20);

-- Tornar cpf único (se quiser)
ALTER TABLE usuarios ADD UNIQUE (cpf);

INSERT INTO usuarios (nome, cpf, senha)
VALUES ('Jailson', '05274758150', '123ate10');

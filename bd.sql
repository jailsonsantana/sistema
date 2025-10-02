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

CREATE DATABASE IF NOT EXISTS logitech_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE logitech;

CREATE TABLE IF NOT EXISTS tecnicos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    especialidade VARCHAR(120) NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS chamados (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(180) NOT NULL,
    descricao TEXT NOT NULL,
    status ENUM('Aberto', 'Em Andamento', 'Concluido') NOT NULL DEFAULT 'Aberto',
    tecnico_id INT UNSIGNED NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_chamados_tecnicos
      FOREIGN KEY (tecnico_id) REFERENCES tecnicos(id)
      ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- Exemplo para banco existente onde a tabela chamados já foi criada:
-- CREATE TABLE tecnicos (
--   id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
--   nome VARCHAR(120) NOT NULL,
--   especialidade VARCHAR(120) NOT NULL,
--   ativo TINYINT(1) NOT NULL DEFAULT 1
-- ) ENGINE=InnoDB;
-- ALTER TABLE chamados ADD COLUMN tecnico_id INT UNSIGNED NULL;
-- ALTER TABLE chamados ADD CONSTRAINT fk_chamados_tecnicos
--   FOREIGN KEY (tecnico_id) REFERENCES tecnicos(id)
--   ON UPDATE CASCADE ON DELETE SET NULL;

INSERT INTO tecnicos (nome, especialidade, ativo) VALUES
('Ana Souza', 'Redes', 1),
('Carlos Lima', 'Hardware', 1),
('Marina Costa', 'Sistemas', 1);

INSERT INTO chamados (titulo, descricao, status, tecnico_id) VALUES
('Computador não inicia', 'Estação do setor financeiro não liga.', 'Aberto', 2),
('Falha na rede', 'Conexão instável no setor de logística.', 'Em Andamento', 1),
('Instalação de sistema', 'Instalação concluída na máquina de atendimento.', 'Concluido', 3);
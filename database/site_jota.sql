-- Banco de dados do site do Prof. Jota
-- Importe pelo phpMyAdmin ou pelo terminal: mysql -u root -p < database/site_jota.sql

CREATE DATABASE IF NOT EXISTS site_jota
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE site_jota;

-- Plugins Moodle exibidos na página inicial
CREATE TABLE IF NOT EXISTS plugins (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(100) NOT NULL,
    tipo      VARCHAR(50)  NOT NULL,
    descricao TEXT         NOT NULL,
    url       VARCHAR(255) NOT NULL,
    ordem     INT          NOT NULL DEFAULT 0
);

-- Mensagens enviadas pelo formulário de contato
CREATE TABLE IF NOT EXISTS mensagens (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(100) NOT NULL,
    email     VARCHAR(150) NOT NULL,
    mensagem  TEXT         NOT NULL,
    lida      TINYINT(1)   NOT NULL DEFAULT 0,
    criada_em DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO plugins (nome, tipo, descricao, url, ordem) VALUES
('Block Game', 'Bloco',
 'Gamificação simples para o Moodle: avatar, pontuação por atividades, bônus diário e por conclusão de curso, níveis com barra de progresso e ranking de alunos e de grupos.',
 'https://marketplace.moodle.com/plugins/block_game', 1),
('Trail format', 'Formato de curso',
 'Formato de curso que organiza as seções em forma de trilha, com recursos de gamificação e adaptado para dispositivos móveis.',
 'https://marketplace.moodle.com/plugins/format_trail', 2),
('Grade overview', 'Bloco',
 'Resumo das notas dos alunos: o professor escolhe as atividades e o bloco calcula a nota final por soma, média ou maior nota.',
 'https://marketplace.moodle.com/plugins/block_grade_overview', 3),
('Availability Block Game by level', 'Restrição de acesso',
 'Libera atividades e seções do curso somente para os alunos que atingirem um determinado nível no Block Game.',
 'https://marketplace.moodle.com/plugins/availability_game', 4);

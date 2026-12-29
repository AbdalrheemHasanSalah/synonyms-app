-- Synonyms database (Unix project)
DROP DATABASE IF EXISTS synonyms_db;
CREATE DATABASE synonyms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE synonyms_db;

CREATE TABLE synonyms (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    word    VARCHAR(100) NOT NULL,
    synonym VARCHAR(100) NOT NULL,
    INDEX idx_word (word)
);

INSERT INTO synonyms (word, synonym) VALUES
('happy', 'glad'), ('happy', 'joyful'), ('happy', 'cheerful'),
('sad', 'unhappy'), ('sad', 'sorrowful'),
('big', 'large'), ('big', 'huge'),
('small', 'little'), ('small', 'tiny'),
('fast', 'quick'), ('fast', 'rapid'),
('smart', 'clever'), ('smart', 'intelligent'),
('beautiful', 'pretty'), ('beautiful', 'lovely'),
('begin', 'start'), ('begin', 'commence'),
('end', 'finish'), ('end', 'conclude'),
('easy', 'simple'),
('hard', 'difficult'),
('angry', 'mad'), ('angry', 'furious'),
('brave', 'courageous'),
('rich', 'wealthy'),
('old', 'ancient'),
('help', 'assist'),
('answer', 'reply'),
('buy', 'purchase'),
('choose', 'select'),
('cold', 'chilly'), 
('hot', 'warm'),
('cool', 'amazing');

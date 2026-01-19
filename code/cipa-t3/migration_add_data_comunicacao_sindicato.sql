-- Adicionar coluna data_comunicacao_sindicato na tabela eleicao
-- Execute este comando no seu banco de dados MySQL/MariaDB

ALTER TABLE eleicao 
ADD COLUMN data_comunicacao_sindicato DATE NULL 
AFTER permite_voto_branco;

-- Verificar se a coluna foi adicionada corretamente
-- DESCRIBE eleicao;

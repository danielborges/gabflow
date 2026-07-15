SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='TRADITIONAL,ALLOW_INVALID_DATES';

-- Complemento do schema usado pelos modulos especificos do GabFlow.
-- O arquivo banco.sql original cobre o nucleo MapOS; este script cria as
-- tabelas e colunas referenciadas pelos controllers/models em application/.

CREATE TABLE IF NOT EXISTS `profissao` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `grupo` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `cargo` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `partido` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` VARCHAR(150) NOT NULL,
  `sigla` VARCHAR(30) NULL DEFAULT NULL,
  `logo` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `expediente` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `tipo_juridica` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `tipo_solicitacao` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `situacao_solicitacao` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `pessoa_fisica` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `tratamento` VARCHAR(60) NULL DEFAULT NULL,
  `nome` VARCHAR(255) NOT NULL,
  `apelido` VARCHAR(150) NULL DEFAULT NULL,
  `sexo` VARCHAR(20) NULL DEFAULT NULL,
  `cpf` VARCHAR(20) NULL DEFAULT NULL,
  `titulo_eleitor` VARCHAR(30) NULL DEFAULT NULL,
  `dt_nascimento` VARCHAR(30) NULL DEFAULT NULL,
  `tel_residencial` VARCHAR(30) NULL DEFAULT NULL,
  `tel_celular` VARCHAR(30) NULL DEFAULT NULL,
  `tel_comercial` VARCHAR(30) NULL DEFAULT NULL,
  `tel_outro` VARCHAR(30) NULL DEFAULT NULL,
  `whatsapp` VARCHAR(30) NULL DEFAULT NULL,
  `email_principal` VARCHAR(150) NULL DEFAULT NULL,
  `email_alternativo` VARCHAR(150) NULL DEFAULT NULL,
  `profile_fb` VARCHAR(255) NULL DEFAULT NULL,
  `end_logradouro` VARCHAR(150) NULL DEFAULT NULL,
  `end_numero` VARCHAR(30) NULL DEFAULT NULL,
  `end_complemento` VARCHAR(100) NULL DEFAULT NULL,
  `end_bairro` VARCHAR(100) NULL DEFAULT NULL,
  `end_cidade` VARCHAR(100) NULL DEFAULT NULL,
  `end_estado` VARCHAR(50) NULL DEFAULT NULL,
  `id_bairro` INT NULL DEFAULT NULL,
  `end_cep` VARCHAR(20) NULL DEFAULT NULL,
  `tp_endereco` VARCHAR(60) NULL DEFAULT NULL,
  `id_partido` INT NULL DEFAULT NULL,
  `id_profissao` INT NULL DEFAULT NULL,
  `ocupacao_atual` VARCHAR(150) NULL DEFAULT NULL,
  `obs` TEXT NULL,
  `contato_preferencial` VARCHAR(60) NULL DEFAULT NULL,
  `dt_insercao` DATE NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_pessoa_fisica_nome` (`nome`),
  INDEX `idx_pessoa_fisica_cpf` (`cpf`),
  INDEX `fk_pessoa_fisica_profissao_idx` (`id_profissao`),
  INDEX `fk_pessoa_fisica_partido_idx` (`id_partido`),
  CONSTRAINT `fk_pessoa_fisica_profissao`
    FOREIGN KEY (`id_profissao`)
    REFERENCES `profissao` (`id`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_pessoa_fisica_partido`
    FOREIGN KEY (`id_partido`)
    REFERENCES `partido` (`id`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `pessoa_juridica` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(255) NOT NULL,
  `cnpj` VARCHAR(30) NULL DEFAULT NULL,
  `id_tipo_juridica` INT NULL DEFAULT NULL,
  `tel_primeiro` VARCHAR(30) NULL DEFAULT NULL,
  `tel_segundo` VARCHAR(30) NULL DEFAULT NULL,
  `tel_fax` VARCHAR(30) NULL DEFAULT NULL,
  `tel_outro` VARCHAR(30) NULL DEFAULT NULL,
  `email_principal` VARCHAR(150) NULL DEFAULT NULL,
  `email_alternativo` VARCHAR(150) NULL DEFAULT NULL,
  `contato` VARCHAR(150) NULL DEFAULT NULL,
  `responsavel` VARCHAR(150) NULL DEFAULT NULL,
  `tratamento` VARCHAR(60) NULL DEFAULT NULL,
  `posicao_responsavel` VARCHAR(150) NULL DEFAULT NULL,
  `dt_posse_responsavel` VARCHAR(30) NULL DEFAULT NULL,
  `end_logradouro` VARCHAR(150) NULL DEFAULT NULL,
  `end_numero` VARCHAR(30) NULL DEFAULT NULL,
  `end_complemento` VARCHAR(100) NULL DEFAULT NULL,
  `end_bairro` VARCHAR(100) NULL DEFAULT NULL,
  `end_cidade` VARCHAR(100) NULL DEFAULT NULL,
  `end_estado` VARCHAR(50) NULL DEFAULT NULL,
  `end_cep` VARCHAR(20) NULL DEFAULT NULL,
  `dt_insercao` DATE NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_pessoa_juridica_nome` (`nome`),
  INDEX `idx_pessoa_juridica_cnpj` (`cnpj`),
  INDEX `fk_pessoa_juridica_tipo_idx` (`id_tipo_juridica`),
  CONSTRAINT `fk_pessoa_juridica_tipo`
    FOREIGN KEY (`id_tipo_juridica`)
    REFERENCES `tipo_juridica` (`id`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `pessoa_fisica_grupo` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_pessoa_fisica` INT NOT NULL,
  `id_grupo` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_pessoa_fisica_grupo` (`id_pessoa_fisica`, `id_grupo`),
  INDEX `fk_pfg_grupo_idx` (`id_grupo`),
  CONSTRAINT `fk_pfg_pessoa_fisica`
    FOREIGN KEY (`id_pessoa_fisica`)
    REFERENCES `pessoa_fisica` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_pfg_grupo`
    FOREIGN KEY (`id_grupo`)
    REFERENCES `grupo` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `pessoa_fisica_partido` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_pessoa_fisica` INT NOT NULL,
  `id_partido` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_pessoa_fisica_partido` (`id_pessoa_fisica`, `id_partido`),
  INDEX `fk_pfp_partido_idx` (`id_partido`),
  CONSTRAINT `fk_pfp_pessoa_fisica`
    FOREIGN KEY (`id_pessoa_fisica`)
    REFERENCES `pessoa_fisica` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_pfp_partido`
    FOREIGN KEY (`id_partido`)
    REFERENCES `partido` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `pessoa_fisica_cargo` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_pessoa_fisica` INT NOT NULL,
  `id_cargo` INT NOT NULL,
  `id_pessoa_juridica` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_pfc_pessoa_fisica_idx` (`id_pessoa_fisica`),
  INDEX `fk_pfc_cargo_idx` (`id_cargo`),
  INDEX `fk_pfc_pessoa_juridica_idx` (`id_pessoa_juridica`),
  CONSTRAINT `fk_pfc_pessoa_fisica`
    FOREIGN KEY (`id_pessoa_fisica`)
    REFERENCES `pessoa_fisica` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_pfc_cargo`
    FOREIGN KEY (`id_cargo`)
    REFERENCES `cargo` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_pfc_pessoa_juridica`
    FOREIGN KEY (`id_pessoa_juridica`)
    REFERENCES `pessoa_juridica` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `solicitacao` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` VARCHAR(255) NOT NULL,
  `texto_solicitacao` TEXT NULL,
  `dt_inicio` DATE NOT NULL,
  `dt_fim` DATE NULL DEFAULT NULL,
  `id_fisica` INT NOT NULL,
  `id_pessoa_fisica` INT NULL DEFAULT NULL,
  `id_interessado_fis` INT NULL DEFAULT NULL,
  `id_pessoa_juridica` INT NULL DEFAULT NULL,
  `id_juridica` INT NULL DEFAULT NULL,
  `id_interessado_jur` INT NULL DEFAULT NULL,
  `id_expediente` INT NULL DEFAULT NULL,
  `id_bairro` INT NULL DEFAULT NULL,
  `id_tp_solicitacao` INT NULL DEFAULT NULL,
  `id_orgao_encaminhado` INT NULL DEFAULT NULL,
  `id_situacao` INT NULL DEFAULT NULL,
  `id_responsavel` INT NULL DEFAULT NULL,
  `id_usuario_responsavel` INT NULL DEFAULT NULL,
  `id_usuario` INT NULL DEFAULT NULL,
  `ref_solicitacao` VARCHAR(100) NULL DEFAULT NULL,
  `finalizado` TINYINT(1) NOT NULL DEFAULT 0,
  `sla_horas` INT NULL DEFAULT NULL,
  `dt_prazo_sla` DATE NULL DEFAULT NULL,
  `h_prazo_sla` VARCHAR(8) NULL DEFAULT NULL,
  `dt_insercao` DATE NULL DEFAULT NULL,
  `h_insercao` VARCHAR(8) NULL DEFAULT NULL,
  `dt_alteracao` DATE NULL DEFAULT NULL,
  `h_alteracao` VARCHAR(8) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_solicitacao_dt_inicio` (`dt_inicio`),
  INDEX `idx_solicitacao_situacao` (`id_situacao`),
  INDEX `fk_solicitacao_pessoa_fisica_idx` (`id_fisica`),
  INDEX `fk_solicitacao_pessoa_juridica_idx` (`id_pessoa_juridica`),
  INDEX `fk_solicitacao_usuario_idx` (`id_usuario`),
  INDEX `fk_solicitacao_usuario_resp_idx` (`id_usuario_responsavel`),
  CONSTRAINT `fk_solicitacao_pessoa_fisica`
    FOREIGN KEY (`id_fisica`)
    REFERENCES `pessoa_fisica` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_solicitacao_pessoa_juridica`
    FOREIGN KEY (`id_pessoa_juridica`)
    REFERENCES `pessoa_juridica` (`id`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_solicitacao_situacao`
    FOREIGN KEY (`id_situacao`)
    REFERENCES `situacao_solicitacao` (`id`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_solicitacao_usuario`
    FOREIGN KEY (`id_usuario`)
    REFERENCES `usuarios` (`idUsuarios`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_solicitacao_usuario_resp`
    FOREIGN KEY (`id_usuario_responsavel`)
    REFERENCES `usuarios` (`idUsuarios`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `solicitacao_workflow_transicao` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_situacao_origem` INT NULL DEFAULT NULL,
  `id_situacao_destino` INT NOT NULL,
  `id_permissao` INT NULL DEFAULT NULL,
  `descricao` VARCHAR(255) NULL DEFAULT NULL,
  `sla_horas` INT NULL DEFAULT NULL,
  `responsavel_obrigatorio` TINYINT(1) NOT NULL DEFAULT 0,
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  INDEX `idx_workflow_origem` (`id_situacao_origem`),
  INDEX `idx_workflow_destino` (`id_situacao_destino`),
  INDEX `idx_workflow_permissao` (`id_permissao`),
  CONSTRAINT `fk_workflow_situacao_origem`
    FOREIGN KEY (`id_situacao_origem`)
    REFERENCES `situacao_solicitacao` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_workflow_situacao_destino`
    FOREIGN KEY (`id_situacao_destino`)
    REFERENCES `situacao_solicitacao` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_workflow_permissao`
    FOREIGN KEY (`id_permissao`)
    REFERENCES `permissoes` (`idPermissao`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `solicitacao_acao` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_solicitacao` INT NOT NULL,
  `descricao` TEXT NOT NULL,
  `data` DATE NULL DEFAULT NULL,
  `id_usuario` INT NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_solicitacao_acao_solicitacao_idx` (`id_solicitacao`),
  INDEX `fk_solicitacao_acao_usuario_idx` (`id_usuario`),
  CONSTRAINT `fk_solicitacao_acao_solicitacao`
    FOREIGN KEY (`id_solicitacao`)
    REFERENCES `solicitacao` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_solicitacao_acao_usuario`
    FOREIGN KEY (`id_usuario`)
    REFERENCES `usuarios` (`idUsuarios`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `solicitacao_tramitacao` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_solicitacao` INT NOT NULL,
  `id_situacao_origem` INT NULL DEFAULT NULL,
  `id_situacao` INT NOT NULL,
  `id_usuario` INT NULL DEFAULT NULL,
  `id_usuario_responsavel` INT NULL DEFAULT NULL,
  `sla_horas` INT NULL DEFAULT NULL,
  `dt_prazo_sla` DATE NULL DEFAULT NULL,
  `observacao` TEXT NULL,
  `data` VARCHAR(30) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_solicitacao_tramitacao_solicitacao_idx` (`id_solicitacao`),
  INDEX `fk_solicitacao_tramitacao_situacao_origem_idx` (`id_situacao_origem`),
  INDEX `fk_solicitacao_tramitacao_situacao_idx` (`id_situacao`),
  INDEX `fk_solicitacao_tramitacao_usuario_idx` (`id_usuario`),
  INDEX `fk_solicitacao_tramitacao_resp_idx` (`id_usuario_responsavel`),
  CONSTRAINT `fk_solicitacao_tramitacao_solicitacao`
    FOREIGN KEY (`id_solicitacao`)
    REFERENCES `solicitacao` (`id`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_solicitacao_tramitacao_situacao_origem`
    FOREIGN KEY (`id_situacao_origem`)
    REFERENCES `situacao_solicitacao` (`id`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_solicitacao_tramitacao_situacao`
    FOREIGN KEY (`id_situacao`)
    REFERENCES `situacao_solicitacao` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_solicitacao_tramitacao_usuario`
    FOREIGN KEY (`id_usuario`)
    REFERENCES `usuarios` (`idUsuarios`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_solicitacao_tramitacao_resp`
    FOREIGN KEY (`id_usuario_responsavel`)
    REFERENCES `usuarios` (`idUsuarios`)
    ON DELETE SET NULL
    ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `acao_solicitacao` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` VARCHAR(255) NOT NULL,
  `dt_acao` DATE NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

CREATE TABLE IF NOT EXISTS `tiposUsuario` (
  `idTiposUsuario` INT NOT NULL AUTO_INCREMENT,
  `nomeTipo` VARCHAR(80) NOT NULL,
  `situacao` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`idTiposUsuario`)
) ENGINE=InnoDB DEFAULT CHARACTER SET=latin1;

SET @schema_name = DATABASE();

SET @add_documentos_id_solicitacao = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE `documentos` ADD COLUMN `id_solicitacao` INT NOT NULL DEFAULT 0 AFTER `idDocumentos`',
    'SELECT 1'
  )
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'documentos'
    AND COLUMN_NAME = 'id_solicitacao'
);
PREPARE stmt FROM @add_documentos_id_solicitacao;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @add_documentos_idx_solicitacao = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE `documentos` ADD INDEX `idx_documentos_id_solicitacao` (`id_solicitacao`)',
    'SELECT 1'
  )
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'documentos'
    AND INDEX_NAME = 'idx_documentos_id_solicitacao'
);
PREPARE stmt FROM @add_documentos_idx_solicitacao;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @add_solicitacao_sla_horas = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE `solicitacao` ADD COLUMN `sla_horas` INT NULL DEFAULT NULL AFTER `finalizado`',
    'SELECT 1'
  )
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'solicitacao'
    AND COLUMN_NAME = 'sla_horas'
);
PREPARE stmt FROM @add_solicitacao_sla_horas;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @add_solicitacao_dt_prazo_sla = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE `solicitacao` ADD COLUMN `dt_prazo_sla` DATE NULL DEFAULT NULL AFTER `sla_horas`',
    'SELECT 1'
  )
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'solicitacao'
    AND COLUMN_NAME = 'dt_prazo_sla'
);
PREPARE stmt FROM @add_solicitacao_dt_prazo_sla;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @add_solicitacao_h_prazo_sla = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE `solicitacao` ADD COLUMN `h_prazo_sla` VARCHAR(8) NULL DEFAULT NULL AFTER `dt_prazo_sla`',
    'SELECT 1'
  )
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'solicitacao'
    AND COLUMN_NAME = 'h_prazo_sla'
);
PREPARE stmt FROM @add_solicitacao_h_prazo_sla;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @add_tramitacao_id_situacao_origem = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE `solicitacao_tramitacao` ADD COLUMN `id_situacao_origem` INT NULL DEFAULT NULL AFTER `id_solicitacao`',
    'SELECT 1'
  )
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'solicitacao_tramitacao'
    AND COLUMN_NAME = 'id_situacao_origem'
);
PREPARE stmt FROM @add_tramitacao_id_situacao_origem;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @add_tramitacao_id_usuario = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE `solicitacao_tramitacao` ADD COLUMN `id_usuario` INT NULL DEFAULT NULL AFTER `id_situacao`',
    'SELECT 1'
  )
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'solicitacao_tramitacao'
    AND COLUMN_NAME = 'id_usuario'
);
PREPARE stmt FROM @add_tramitacao_id_usuario;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @add_tramitacao_id_usuario_responsavel = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE `solicitacao_tramitacao` ADD COLUMN `id_usuario_responsavel` INT NULL DEFAULT NULL AFTER `id_usuario`',
    'SELECT 1'
  )
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'solicitacao_tramitacao'
    AND COLUMN_NAME = 'id_usuario_responsavel'
);
PREPARE stmt FROM @add_tramitacao_id_usuario_responsavel;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @add_tramitacao_sla_horas = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE `solicitacao_tramitacao` ADD COLUMN `sla_horas` INT NULL DEFAULT NULL AFTER `id_usuario_responsavel`',
    'SELECT 1'
  )
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'solicitacao_tramitacao'
    AND COLUMN_NAME = 'sla_horas'
);
PREPARE stmt FROM @add_tramitacao_sla_horas;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @add_tramitacao_dt_prazo_sla = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE `solicitacao_tramitacao` ADD COLUMN `dt_prazo_sla` DATE NULL DEFAULT NULL AFTER `sla_horas`',
    'SELECT 1'
  )
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'solicitacao_tramitacao'
    AND COLUMN_NAME = 'dt_prazo_sla'
);
PREPARE stmt FROM @add_tramitacao_dt_prazo_sla;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @add_tramitacao_observacao = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE `solicitacao_tramitacao` ADD COLUMN `observacao` TEXT NULL AFTER `dt_prazo_sla`',
    'SELECT 1'
  )
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'solicitacao_tramitacao'
    AND COLUMN_NAME = 'observacao'
);
PREPARE stmt FROM @add_tramitacao_observacao;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

INSERT INTO `situacao_solicitacao` (`id`, `descricao`)
SELECT 1, 'Aberta'
WHERE NOT EXISTS (SELECT 1 FROM `situacao_solicitacao` WHERE `id` = 1);

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='TRADITIONAL,ALLOW_INVALID_DATES';

DROP SCHEMA IF EXISTS `padrao` ;
CREATE SCHEMA IF NOT EXISTS `padrao` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci ;
USE `padrao` ;

-- -----------------------------------------------------
-- Table `padrao`.`cms_status`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `padrao`.`cms_status` ;

CREATE  TABLE IF NOT EXISTS `padrao`.`cms_status` (
  `id` INT(7) NOT NULL AUTO_INCREMENT ,
  `status` VARCHAR(15) NOT NULL ,
  PRIMARY KEY (`id`) )
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `padrao`.`cms_users`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `padrao`.`cms_users` ;

CREATE  TABLE IF NOT EXISTS `padrao`.`cms_users` (
  `id` INT(7) NOT NULL AUTO_INCREMENT ,
  `cms_status_id` INT(7) NOT NULL ,
  `date_insert` DATETIME NOT NULL ,
  `last_alt` TIMESTAMP NOT NULL ,
  `last_login` DATETIME NOT NULL ,
  `name` VARCHAR(150) NULL ,
  `email` VARCHAR(150) NULL ,
  `pass` VARCHAR(45) NULL ,
  `salt` VARCHAR(6) NULL ,
  PRIMARY KEY (`id`, `cms_status_id`) ,
  INDEX `fk_cms_users_cms_status_idx` (`cms_status_id` ASC) ,
  UNIQUE INDEX `email_UNIQUE` (`email` ASC) ,
  CONSTRAINT `fk_cms_users_cms_status`
    FOREIGN KEY (`cms_status_id` )
    REFERENCES `padrao`.`cms_status` (`id` )
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `padrao`.`estados`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `padrao`.`estados` ;

CREATE  TABLE IF NOT EXISTS `padrao`.`estados` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `estado` VARCHAR(75) NULL ,
  `uf` VARCHAR(2) NULL ,
  `regiao` VARCHAR(15) NULL ,
  PRIMARY KEY (`id`) )
ENGINE = InnoDB;

USE `padrao` ;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

-- -----------------------------------------------------
-- Data for table `padrao`.`cms_status`
-- -----------------------------------------------------
START TRANSACTION;
USE `padrao`;
INSERT INTO `padrao`.`cms_status` (`id`, `status`) VALUES (1, 'Master');
INSERT INTO `padrao`.`cms_status` (`id`, `status`) VALUES (2, 'Administrator');

COMMIT;

-- -----------------------------------------------------
-- Data for table `padrao`.`estados`
-- -----------------------------------------------------
START TRANSACTION;
USE `padrao`;
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (1, 'Acre', 'AC', 'Norte');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (2, 'Alagoas', 'AL', 'Nordeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (3, 'Amazonas', 'AM', 'Norte');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (4, 'Amapá', 'AP', 'Norte');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (5, 'Bahia', 'BA', 'Nordeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (6, 'Ceará', 'CE', 'Nordeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (7, 'Distrito Federal', 'DF', 'Centro-Oeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (8, 'Espírito Santo', 'ES', 'Sudeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (9, 'Goiás', 'GO', 'Centro-Oeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (10, 'Maranhão', 'MA', 'Nordeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (11, 'Minas Gerais', 'MG', 'Sudeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (12, 'Mato Grosso do Sul', 'MS', 'Centro-Oeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (13, 'Mato Grosso', 'MT', 'Centro-Oeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (14, 'Pará', 'PA', 'Norte');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (15, 'Paraíba', 'PB', 'Nordeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (16, 'Pernambuco', 'PE', 'Nordeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (17, 'Piauí', 'PI', 'Nordeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (18, 'Paraná', 'PR', 'Sul');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (19, 'Rio de Janeiro', 'RJ', 'Sudeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (20, 'Rio Grande do Norte', 'RN', 'Nordeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (21, 'Rondônia', 'RO', 'Norte');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (22, 'Roraima', 'RR', 'Norte');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (23, 'Rio Grande do Sul', 'RS', 'Sul');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (24, 'Santa Catarina', 'SC', 'Sul');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (25, 'Sergipe', 'SE', 'Nordeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (26, 'São Paulo', 'SP', 'Sudeste');
INSERT INTO `padrao`.`estados` (`id`, `estado`, `uf`, `regiao`) VALUES (27, 'Tocantins', 'TO', 'Norte');

COMMIT;

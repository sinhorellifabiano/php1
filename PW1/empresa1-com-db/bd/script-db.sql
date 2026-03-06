-- MySQL Workbench Synchronization
-- Generated: 2023-11-23 15:17
-- Model: New Model
-- Version: 1.0
-- Project: Name of the project
-- Author: TI 1

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

CREATE SCHEMA IF NOT EXISTS `ex_empresa1_db` DEFAULT CHARACTER SET utf8 ;

CREATE TABLE IF NOT EXISTS `ex_empresa1_db`.`tbl_funcionarios` (
  `codigo` SMALLINT(5) UNSIGNED NOT NULL AUTO_INCREMENT,
  `primeiroNome` VARCHAR(45) NOT NULL,
  `ultimoNome` VARCHAR(45) NOT NULL,
  `dataNasc` DATE NOT NULL,
  `cpf` VARCHAR(11) NOT NULL,
  `tel` VARCHAR(11) NOT NULL,
  `salario` FLOAT(11) NOT NULL,
  `tbl_funcao_codigo` TINYINT(3) UNSIGNED NOT NULL,
  `tbl_departamento_codigo` TINYINT(4) NOT NULL,
  PRIMARY KEY (`codigo`),
  INDEX `fk_tbl_funcionarios_tbl_funcao_idx` (`tbl_funcao_codigo` ASC) VISIBLE,
  INDEX `fk_tbl_funcionarios_tbl_departamento1_idx` (`tbl_departamento_codigo` ASC) VISIBLE,
  CONSTRAINT `fk_tbl_funcionarios_tbl_funcao`
    FOREIGN KEY (`tbl_funcao_codigo`)
    REFERENCES `ex_empresa1_db`.`tbl_funcao` (`codigo`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_tbl_funcionarios_tbl_departamento1`
    FOREIGN KEY (`tbl_departamento_codigo`)
    REFERENCES `ex_empresa1_db`.`tbl_departamento` (`codigo`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `ex_empresa1_db`.`tbl_funcao` (
  `codigo` TINYINT(3) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomeFuncao` VARCHAR(45) NOT NULL,
  PRIMARY KEY (`codigo`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `ex_empresa1_db`.`tbl_departamento` (
  `codigo` TINYINT(4) NOT NULL,
  `nomeDepartamento` VARCHAR(45) NOT NULL,
  PRIMARY KEY (`codigo`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

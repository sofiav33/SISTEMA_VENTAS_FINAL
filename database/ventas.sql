-- =========================================================
-- BASE DE DATOS: db_sistema_ventas
-- Sistema de Ventas MVC - Programación IV
-- =========================================================
-- En el hosting gratuito la base ya viene creada con otro
-- nombre (ej: if0_12345678_ventas). En ese caso NO ejecutar
-- las dos líneas siguientes: seleccionar la base en
-- phpMyAdmin e importar desde "CREATE TABLE".
-- =========================================================

CREATE DATABASE IF NOT EXISTS db_sistema_ventas CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_sistema_ventas;

-- ---------------------------------------------------------
-- Tabla de productos
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS tm_producto (
    prod_id    INT(11)      NOT NULL AUTO_INCREMENT,
    prod_nom   VARCHAR(150) NOT NULL,
    fech_crea  DATETIME     NULL,
    fech_modi  DATETIME     NULL,
    fech_elim  DATETIME     NULL,
    est        INT(1)       NOT NULL DEFAULT 1,
    PRIMARY KEY (prod_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Tabla de usuarios
-- (sin registros: los usuarios se crean desde el módulo)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS tm_usuario (
    usu_id      INT(11)      NOT NULL AUTO_INCREMENT,
    usu_nom     VARCHAR(150) NOT NULL,
    usu_sesion  VARCHAR(150) NOT NULL,
    usu_clave   VARCHAR(255) NOT NULL,
    fech_crea   DATETIME     NULL,
    fech_modi   DATETIME     NULL,
    fech_elim   DATETIME     NULL,
    est         INT(1)       NOT NULL DEFAULT 1,
    PRIMARY KEY (usu_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Productos de ejemplo
-- ---------------------------------------------------------
INSERT INTO tm_producto (prod_nom, fech_crea, fech_modi, fech_elim, est) VALUES
('Gaseosa Coca Cola 2L',      NOW(), NULL, NULL, 1),
('Agua mineral 1L',           NOW(), NULL, NULL, 1),
('Galletitas de agua 200g',   NOW(), NULL, NULL, 1),
('Yerba mate 1kg',            NOW(), NULL, NULL, 1),
('Leche entera 1L',           NOW(), NULL, NULL, 1),
('Arroz tipo 1 1kg',          NOW(), NULL, NULL, 1),
('Aceite de girasol 900ml',   NOW(), NULL, NULL, 1),
('Azúcar blanca 1kg',         NOW(), NULL, NULL, 1),
('Fideos tallarín 500g',      NOW(), NULL, NULL, 1),
('Café molido 250g',          NOW(), NULL, NULL, 1),
('Jugo de naranja 1L',        NOW(), NULL, NOW(), 0),
('Pan lactal 500g',           NOW(), NULL, NOW(), 0);

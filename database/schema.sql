CREATE DATABASE IF NOT EXISTS city_farmac;

USE city_farmac;

DROP TABLE IF EXISTS comentarios;
DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS marcas;
DROP TABLE IF EXISTS categorias;

CREATE TABLE categorias(
    id_categoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR (100) NOT NULL, 
    categoria_padre_id INT UNSIGNED NULL DEFAULT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_categorias_padre
    FOREIGN KEY (categoria_padre_id) REFERENCES categorias(id_categoria)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

CREATE TABLE marcas(
    id_marcas INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR (100) NOT NULL,
    activo TINYINT (1) NOT NULL DEFAULT 1
);

CREATE TABLE productos(
    id_productos INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR (150) NOT NULL,
    descripcion TEXT NOT NULL, 
    modelo VARCHAR(100) NOT NULL,
    precio DECIMAL (10, 2) NOT NULL,
    imagen VARCHAR (255) NOT NULL,
    destacado TINYINT(1) NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    categoria_id INT UNSIGNED NOT NULL,
    marca_id INT UNSIGNED NOT NULL,
    CONSTRAINT fk_productos_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id_categoria) ON UPDATE CASCADE ON DELETE RESTRICT, 
    CONSTRAINT fk_producto_marca FOREIGN KEY (marca_id) REFERENCES marcas(id_marcas) ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE comentarios(
    id_comentario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    producto_id INT UNSIGNED NOT NULL,
    email VARCHAR (150) NOT NULL,
    comentario TEXT NOT NULL,
    ranking TINYINT(1) UNSIGNED NOT NULL,
    ip VARCHAR(45) NOT NULL,
    aprobado TINYINT(1) NOT NULL,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comentarios_productos FOREIGN KEY (producto_id) REFERENCES productos(id_productos) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT chk_comentarios_ranking CHECK (ranking BETWEEN 1 AND 5)
);

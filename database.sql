drop database if exists studioTablas;
create database studioTablas;
use studioTablas;

CREATE TABLE `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `auth_key` varchar(32) DEFAULT NULL,
  `access_token` varchar(255) DEFAULT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `status` smallint NOT NULL DEFAULT 10,

  `nombre` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,

  `created_at` int NOT NULL,
  `updated_at` int NOT NULL,

  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
);

CREATE TABLE `categoria` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id_categoria`),
  UNIQUE KEY `nombre` (`nombre`)
);

CREATE TABLE `articulo` (
  `id_producto` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `acabado` varchar(50) DEFAULT NULL,
  `id_categoria` int NOT NULL,

  PRIMARY KEY (`id_producto`),
  UNIQUE KEY `nombre` (`nombre`),
  KEY `id_categoria` (`id_categoria`),

  CONSTRAINT `fk_articulo_categoria`
    FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`)
    ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE `cesta` (
  `id_cesta` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,

  PRIMARY KEY (`id_cesta`),
  UNIQUE KEY `user_id` (`user_id`),

  CONSTRAINT `fk_cesta_user`
    FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE `cesta_articulo` (
  `id_cesta_articulo` int NOT NULL AUTO_INCREMENT,
  `id_cesta` int NOT NULL,
  `id_producto` int NOT NULL,
  `cantidad` int NOT NULL DEFAULT 1,
  `precio_unitario` decimal(10,2) NOT NULL,

  PRIMARY KEY (`id_cesta_articulo`),
  UNIQUE KEY `uk_cesta_producto` (`id_cesta`,`id_producto`),

  KEY `id_producto` (`id_producto`),

  CONSTRAINT `fk_ca_cesta`
    FOREIGN KEY (`id_cesta`) REFERENCES `cesta` (`id_cesta`)
    ON DELETE CASCADE ON UPDATE CASCADE,

  CONSTRAINT `fk_ca_producto`
    FOREIGN KEY (`id_producto`) REFERENCES `articulo` (`id_producto`)
    ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE `pedido` (
  `id_pedido` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,

  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('pendiente','preparacion','enviado','entregado','cancelado') DEFAULT 'pendiente',
  `precio_total` decimal(10,2) NOT NULL,

  `direccion_envio` varchar(150) NOT NULL,
  `telefono_contacto` varchar(20) NOT NULL,

  PRIMARY KEY (`id_pedido`),
  KEY `user_id` (`user_id`),

  CONSTRAINT `fk_pedido_user`
    FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE `detalle_pedido` (
  `id_detalle` int NOT NULL AUTO_INCREMENT,
  `id_pedido` int NOT NULL,
  `id_producto` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,

  PRIMARY KEY (`id_detalle`),

  KEY `id_pedido` (`id_pedido`),
  KEY `id_producto` (`id_producto`),

  CONSTRAINT `fk_dp_pedido`
    FOREIGN KEY (`id_pedido`) REFERENCES `pedido` (`id_pedido`)
    ON DELETE CASCADE ON UPDATE CASCADE,

  CONSTRAINT `fk_dp_producto`
    FOREIGN KEY (`id_producto`) REFERENCES `articulo` (`id_producto`)
    ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE `pago` (
  `id_pago` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `id_pedido` int NOT NULL,

  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `precio_total` decimal(10,2) NOT NULL,

  `metodo_pago` enum('tarjeta','paypal','bizum') NOT NULL,
  `estado_pago` enum('pendiente','completado','fallido','cancelado') DEFAULT 'pendiente',

  PRIMARY KEY (`id_pago`),
  UNIQUE KEY `id_pedido` (`id_pedido`),

  KEY `user_id` (`user_id`),

  CONSTRAINT `fk_pago_user`
    FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,

  CONSTRAINT `fk_pago_pedido`
    FOREIGN KEY (`id_pedido`) REFERENCES `pedido` (`id_pedido`)
    ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE `factura` (
  `id_factura` int NOT NULL AUTO_INCREMENT,
  `id_pago` int NOT NULL,
  `user_id` int NOT NULL,

  `descripcion` text NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `precio_total` decimal(10,2) NOT NULL,

  PRIMARY KEY (`id_factura`),
  UNIQUE KEY `id_pago` (`id_pago`),

  KEY `user_id` (`user_id`),

  CONSTRAINT `fk_factura_pago`
    FOREIGN KEY (`id_pago`) REFERENCES `pago` (`id_pago`)
    ON DELETE RESTRICT ON UPDATE CASCADE,

  CONSTRAINT `fk_factura_user`
    FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE `resenia` (
  `id_resenia` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `id_producto` int NOT NULL,

  `comentario` text,
  `puntuacion` tinyint NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,

  PRIMARY KEY (`id_resenia`),
  UNIQUE KEY `uk_user_producto` (`user_id`,`id_producto`),

  KEY `id_producto` (`id_producto`),

  CONSTRAINT `fk_resenia_user`
    FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,

  CONSTRAINT `fk_resenia_producto`
    FOREIGN KEY (`id_producto`) REFERENCES `articulo` (`id_producto`)
    ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE `respuesta_resenia` (
  `id_respuesta` int NOT NULL AUTO_INCREMENT,
  `id_resenia` int NOT NULL,
  `user_id` int NOT NULL,

  `respuesta` text NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id_respuesta`),
  UNIQUE KEY `id_resenia` (`id_resenia`),

  CONSTRAINT `fk_rr_resenia`
    FOREIGN KEY (`id_resenia`) REFERENCES `resenia` (`id_resenia`)
    ON DELETE CASCADE ON UPDATE CASCADE,

  CONSTRAINT `fk_rr_user`
    FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
);
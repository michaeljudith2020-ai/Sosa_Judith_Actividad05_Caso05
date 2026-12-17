CREATE DATABASE IF NOT EXISTS caso05_aceitunas_judith
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE caso05_aceitunas_judith;

CREATE TABLE IF NOT EXISTS plantas (
    id INT PRIMARY KEY, nombre VARCHAR(70) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS productores (
    id INT PRIMARY KEY, nombre VARCHAR(90) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS cuentas (
    id INT PRIMARY KEY, usuario VARCHAR(40) NOT NULL UNIQUE, clave_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS ambitos (
    cuenta_id INT NOT NULL, planta_id INT NOT NULL,
    rol ENUM('balanza','jefe','auditoria') NOT NULL,
    PRIMARY KEY (cuenta_id,planta_id),
    FOREIGN KEY (cuenta_id) REFERENCES cuentas(id),
    FOREIGN KEY (planta_id) REFERENCES plantas(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS tipos_jaba (
    id INT PRIMARY KEY, codigo VARCHAR(20) NOT NULL UNIQUE,
    peso_actual_g INT NOT NULL CHECK (peso_actual_g BETWEEN 1 AND 1000000)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS lotes (
    id INT PRIMARY KEY, planta_id INT NOT NULL, codigo VARCHAR(20) NOT NULL UNIQUE,
    peso_g BIGINT NOT NULL CHECK (peso_g >= 0),
    UNIQUE (id,planta_id),
    FOREIGN KEY (planta_id) REFERENCES plantas(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS tickets (
    id INT PRIMARY KEY, codigo VARCHAR(20) NOT NULL UNIQUE, planta_id INT NOT NULL,
    productor_id INT NOT NULL, lote_id INT NOT NULL, placa VARCHAR(15) NOT NULL,
    fecha DATE NOT NULL,
    estado ENUM('Pendiente','Pesado','Revision','Recibido','Rechazado') NOT NULL DEFAULT 'Pendiente',
    UNIQUE (id,lote_id),
    FOREIGN KEY (lote_id,planta_id) REFERENCES lotes(id,planta_id),
    FOREIGN KEY (productor_id) REFERENCES productores(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS pesadas (
    ticket_id INT NOT NULL, version INT NOT NULL CHECK (version > 0),
    bruto_g INT NOT NULL, tara_g INT NOT NULL, descarte_g INT NOT NULL,
    PRIMARY KEY (ticket_id,version),
    CHECK (tara_g > 0 AND bruto_g > tara_g AND descarte_g >= 0),
    FOREIGN KEY (ticket_id) REFERENCES tickets(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS grupos_jabas (
    ticket_id INT NOT NULL, version INT NOT NULL, tipo_id INT NOT NULL,
    cantidad INT NOT NULL CHECK (cantidad > 0),
    peso_unidad_g INT NOT NULL CHECK (peso_unidad_g > 0),
    PRIMARY KEY (ticket_id,version,tipo_id),
    FOREIGN KEY (ticket_id,version) REFERENCES pesadas(ticket_id,version),
    FOREIGN KEY (tipo_id) REFERENCES tipos_jaba(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS constancias (
    ticket_id INT PRIMARY KEY, version INT NOT NULL, lote_id INT NOT NULL,
    jabas_g INT NOT NULL CHECK (jabas_g >= 0),
    fruta_g INT NOT NULL CHECK (fruta_g > 0),
    descarte_g INT NOT NULL, admitido_g INT NOT NULL,
    emitida_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (descarte_g >= 0 AND admitido_g >= 0 AND fruta_g = descarte_g + admitido_g),
    FOREIGN KEY (ticket_id,version) REFERENCES pesadas(ticket_id,version),
    FOREIGN KEY (ticket_id,lote_id) REFERENCES tickets(id,lote_id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS movimientos (
    id BIGINT AUTO_INCREMENT PRIMARY KEY, ticket_id INT NOT NULL, version INT NOT NULL,
    actor_id INT NOT NULL, accion ENUM('Pesada','Repesaje','Recepcion','Rechazo') NOT NULL,
    anterior VARCHAR(16) NOT NULL, posterior VARCHAR(16) NOT NULL,
    detalle VARCHAR(200) NULL, registrado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (ticket_id,version,accion),
    FOREIGN KEY (ticket_id,version) REFERENCES pesadas(ticket_id,version),
    FOREIGN KEY (actor_id) REFERENCES cuentas(id)
) ENGINE=InnoDB;

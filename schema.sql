CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    apellido VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    telefono VARCHAR(40) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('ALUMNO','ADMIN') NOT NULL DEFAULT 'ALUMNO',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cursos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(180) NOT NULL,
    descripcion TEXT,
    modalidad VARCHAR(100) NOT NULL,
    duracion VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    imagen_url VARCHAR(500) DEFAULT NULL,
    zoom_url VARCHAR(500) DEFAULT NULL,
    sede_practica VARCHAR(255) DEFAULT NULL,
    mapa_url VARCHAR(500) DEFAULT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS inscripciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    curso_id INT UNSIGNED NOT NULL,
    estado_pago ENUM('PENDIENTE', 'APROBADO', 'RECHAZADO') NOT NULL DEFAULT 'PENDIENTE',
    monto_pagado DECIMAL(10,2) DEFAULT NULL,
    mp_payment_id BIGINT UNSIGNED DEFAULT NULL,
    mp_preference_id VARCHAR(120) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_usuario_curso (usuario_id, curso_id),
    CONSTRAINT fk_inscripcion_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_inscripcion_curso FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO cursos (titulo, descripcion, modalidad, duracion, precio, imagen_url, zoom_url, sede_practica, mapa_url) VALUES
('Instructor Pickleball - Nivel 1', 'Fundamentos técnicos, reglamento, estructura de clase, seguridad y correcciones básicas.', 'Híbrida', '4 semanas', 149.00, 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=1200&q=80', 'https://zoom.us/j/00000000001', 'Sportium CABA', 'https://maps.google.com/?q=Sportium+CABA'),
('Instructor Pickleball - Nivel 2', 'Planificación avanzada, biomecánica aplicada, progresiones y coaching por objetivos.', 'Híbrida', '6 semanas', 229.00, 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=1200&q=80', 'https://zoom.us/j/00000000002', 'Sportium CABA', 'https://maps.google.com/?q=Sportium+CABA'),
('Instructor Pickleball - Clinic Intensivo', 'Jornada de actualización para profes activos con análisis de casos reales y feedback.', 'Presencial + Streaming', '1 fin de semana', 99.00, 'https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&w=1200&q=80', 'https://zoom.us/j/00000000003', 'Sportium CABA', 'https://maps.google.com/?q=Sportium+CABA')
ON DUPLICATE KEY UPDATE titulo = VALUES(titulo);


INSERT INTO usuarios (nombre, apellido, email, telefono, password_hash, rol) VALUES
('Admin', 'InstructorPickleball', 'admin@instructorpickleball.com', '+54 11 0000-0000', '$2y$12$5leEsizI.neIyO4gxR4K0enAdBr7K9Ntw2JKPzJBnYs3MuES3.uH6', 'ADMIN'),
('Alumno', 'Demo', 'alumno@instructorpickleball.com', '+54 11 1111-1111', '$2y$12$NqbvRoV/vzB.Wse.ek144uSyjkMddGIJO5TkAEgrndy3P9fyxSTpG', 'ALUMNO')
ON DUPLICATE KEY UPDATE
nombre = VALUES(nombre),
apellido = VALUES(apellido),
telefono = VALUES(telefono),
password_hash = VALUES(password_hash),
rol = VALUES(rol);

CREATE DATABASE IF NOT EXISTS medisys_db;
USE medisys_db;

CREATE TABLE pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    cedula VARCHAR(20) UNIQUE,
    telefono VARCHAR(20),
    direccion VARCHAR(120),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE citas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT,
    fecha_cita DATETIME,
    motivo VARCHAR(255),
    estado VARCHAR(50) DEFAULT 'pendiente',
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id)
);



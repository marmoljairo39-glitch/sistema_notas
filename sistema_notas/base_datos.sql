CREATE DATABASE sistema_notas;
USE sistema_notas;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50),
    clave VARCHAR(50)
);

INSERT INTO usuarios(usuario, clave)
VALUES ('admin', '123');

CREATE TABLE alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    carnet VARCHAR(20),
    nombre VARCHAR(50),
    apellido VARCHAR(50),
    materia VARCHAR(50)
);


CREATE TABLE notas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alumno_id INT,
    nota1 DECIMAL(5,2),
    nota2 DECIMAL(5,2),
    nota3 DECIMAL(5,2),
    nota4 DECIMAL(5,2),
    promedio DECIMAL(5,2),
    FOREIGN KEY (alumno_id) REFERENCES alumnos(id)
);
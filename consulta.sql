create DATABASE login;
use login;
CREATE TABLE usuario(
	idUsuario SMALLINT unsigned AUTO_INCREMENT,
    nombre varchar(150) not null,
    correo varchar(200) not null,
    contrasena char(200) not null,
    tipo int NOT NULL DEFAULT '1'
	CONSTRAINT pk_Usuario PRIMARY key (idUsuario)
);
INSERT INTO usuario (nombre, correo, contraseña) VALUES
('Rafael', 'rafa@gmail.com', 'clave1'),
('Miguel', 'miguel@gmail.com', 'clave2'),
('Aitor', 'aitor@gmail.com', 'clave3'),
('Alberto', 'alberto@gmail.com', 'clave4');

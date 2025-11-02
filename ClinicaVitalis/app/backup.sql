drop database Clinica_Vitalis;

CREATE DATABASE IF NOT EXISTS Clinica_Vitalis;
USE Clinica_Vitalis;

CREATE TABLE tipoidentificacion (
    cod_tiid INT PRIMARY KEY AUTO_INCREMENT,
    sigla_tiid CHAR(2),
    nom_tiid VARCHAR(30)
);

CREATE TABLE estado (
    cod_est INT PRIMARY KEY AUTO_INCREMENT,
    nom_est VARCHAR(30),
    des_est VARCHAR(40)
);

CREATE TABLE rol (
    cod_rol INT PRIMARY KEY AUTO_INCREMENT,
    nom_rol VARCHAR(30) NOT NULL,
    des_rol VARCHAR(40)
);

CREATE TABLE usuario (
    cod_usu INT PRIMARY KEY AUTO_INCREMENT,
    nom_usu VARCHAR(30) NOT NULL,
    ape_usu VARCHAR(30) NOT NULL,
    numId_usu VARCHAR(10) UNIQUE NOT NULL,
    cod_tiid INT(11),
    cor_usu VARCHAR(150) not null UNIQUE,
    tel_usu VARCHAR(30),
    dir_usu VARCHAR(40),
    fechaNa_usu DATE,
    cod_rol INT,
    cod_est INT (11),
    con_usu VARCHAR(10) NOT NULL,
    FOREIGN KEY (cod_tiid) REFERENCES tipoidentificacion(cod_tiid),
    FOREIGN KEY (cod_rol) REFERENCES rol(cod_rol),
    FOREIGN KEY (cod_est) REFERENCES estado(cod_est)
);

CREATE TABLE servicios (
    cod_ser INT PRIMARY KEY AUTO_INCREMENT,
    nom_ser VARCHAR(30) NOT NULL,
    des_ser VARCHAR(40),
    mod_ser VARCHAR(30)
);

DROP TABLE IF EXISTS turnos;

CREATE TABLE turnos (
    cod_tur CHAR(4) PRIMARY KEY,
    cod_ser INT NOT NULL,
    cod_usu INT NOT NULL, -- Paciente que solicita el turno
    cod_med INT,          -- ID del médico asignado (referencia a usuario.cod_usu)
    fecha_tur DATE NOT NULL,
    hora_tur TIME NOT NULL,
    FOREIGN KEY (cod_ser) REFERENCES servicios(cod_ser),
    FOREIGN KEY (cod_usu) REFERENCES usuario(cod_usu),
    FOREIGN KEY (cod_med) REFERENCES usuario(cod_usu) -- Nueva FK para el médico
);


-- Insertar el rol de Administrador
INSERT INTO rol (nom_rol, des_rol) VALUES ('Administrador', 'Usuario con privilegios administrativos');

-- Insertar el rol de Cliente
INSERT INTO rol (nom_rol, des_rol) VALUES ('Cliente', 'Usuario regular del sistema');


-- Consulta para verificar los datos insertados
SELECT * FROM rol;
select * from tipoidentificacion;
select * from usuario; 
select * from turnos; 

INSERT INTO estado (nom_est, des_est) VALUES
('Activo', 'Cuenta de usuario activa');
('Inactivo', 'Cuenta de usuario inactiva');

INSERT INTO tipoidentificacion (sigla_tiid, nom_tiid) VALUES
('TI', 'Tarjeta de Identidad'),
('CC', 'Cédula de Ciudadanía');

INSERT INTO rol (nom_rol, des_rol) VALUES
('Médico', 'Profesional de la salud');
('Auxiliar', 'Personal de apoyo médico'),
('Recepcionista', 'Personal de recepción de la clínica');

INSERT INTO tipoidentificacion (sigla_tiid, nom_tiid) VALUES ('TI', 'ecpresa');

Update usuario set  cod_rol= 1 where cod_usu=1;
Update usuario set  cod_rol= 1 where cod_usu=2;

DELETE FROM tipoidentificacion WHERE cod_tiid = '4';

use clinica_vitalis;
drop table usuarios;
DROP TABLE usuarios;
use table usuarios;
DELETE FROM usuarios;
drop database clinica_vitalis;

INSERT INTO usuario (nom_usu, ape_usu, numId_usu, cod_tiid, cor_usu, tel_usu, dir_usu, fechaNa_usu, cod_rol, cod_est, con_usu)
        VALUES ('miguel', 'hernandez', 1019765050, 1, 'miguelangelhernandezromero2308@gmail.com', 3215666370, 'carrera 11b #34-45sur', '23/08/2008', 1, 1, 123)


-- procedimientos almacenados -----------------------------------------------------------------------------------------------------------------------------



/*
procedimientos almacenados para usuarios
*/
DELIMITER //
CREATE PROCEDURE InsertarUsuario(
    IN p_nom_usu VARCHAR(30),
    IN p_ape_usu VARCHAR(30),
    IN p_numId_usu VARCHAR(10),
    IN p_cod_tiid INT,
    IN p_cor_usu VARCHAR(150),
    IN p_tel_usu VARCHAR(30),
    IN p_dir_usu VARCHAR(40),
    IN p_fechaNa_usu DATE,
    IN p_cod_rol INT,
    IN p_cod_est INT,
    IN p_con_usu VARCHAR(10)
)
BEGIN
    INSERT INTO usuario (
        nom_usu, ape_usu, numId_usu, cod_tiid, cor_usu,
        tel_usu, dir_usu, fechaNa_usu, cod_rol, cod_est, con_usu
    )
    VALUES (
        p_nom_usu, p_ape_usu, p_numId_usu, p_cod_tiid, p_cor_usu,
        p_tel_usu, p_dir_usu, p_fechaNa_usu, p_cod_rol, p_cod_est, p_con_usu
    );
END;
//
DELIMITER ;
CALL InsertarUsuario(
  'Juan', 'Pérez', '1234567890', 1, 'juan@example.com',
  '3201234567', 'Calle 1 #2-3', '2000-01-01', 2, 1, 'contrasena'
);

/*
actualizar datos
*/
DELIMITER //
CREATE PROCEDURE ActualizarUsuario(
    IN p_cod_usu INT,
    IN p_nom_usu VARCHAR(30),
    IN p_ape_usu VARCHAR(30),
    IN p_cor_usu VARCHAR(150),
    IN p_tel_usu VARCHAR(30),
    IN p_dir_usu VARCHAR(40),
    IN p_cod_est INT
)
BEGIN
    UPDATE usuario
    SET nom_usu = p_nom_usu,
        ape_usu = p_ape_usu,
        cor_usu = p_cor_usu,
        tel_usu = p_tel_usu,
        dir_usu = p_dir_usu,
        cod_est = p_cod_est
    WHERE cod_usu = p_cod_usu;
END;
//
DELIMITER ;
CALL ActualizarUsuario(
  1, 'Juan', 'Pérez', 'juan_nuevo@example.com',
  '3217654321', 'Calle nueva #5-10', 1
);


/*
eliminar dusuario
*/

DELIMITER //
CREATE PROCEDURE EliminarUsuario(
    IN p_cod_usu INT
)
BEGIN
    DELETE FROM usuario WHERE cod_usu = p_cod_usu;
END;
//
DELIMITER ;
CALL EliminarUsuario(1);


/*
consultar usuarios con su rol y estado
*/

DELIMITER //
CREATE PROCEDURE ConsultarUsuarios()
BEGIN
    SELECT 
        u.cod_usu,
        u.nom_usu,
        u.ape_usu,
        u.cor_usu,
        r.nom_rol,
        e.nom_est
    FROM usuario u
    LEFT JOIN rol r ON u.cod_rol = r.cod_rol
    LEFT JOIN estado e ON u.cod_est = e.cod_est;
END;
//
DELIMITER ;
CALL ConsultarUsuarios();




-- Agregar tipo de identificación---------------------------------------------------------------------------------------------------------
DELIMITER //
CREATE PROCEDURE agregar_tipoidentificacion(
    IN p_sigla CHAR(2),
    IN p_nombre VARCHAR(30)
)
BEGIN
    INSERT INTO tipoidentificacion (sigla_tiid, nom_tiid)
    VALUES (p_sigla, p_nombre);
END //
DELIMITER ;

-- Actualizar tipo de identificación
DELIMITER //
CREATE PROCEDURE actualizar_tipoidentificacion(
    IN p_cod INT,
    IN p_sigla CHAR(2),
    IN p_nombre VARCHAR(30)
)
BEGIN
    UPDATE tipoidentificacion
    SET sigla_tiid = p_sigla,
        nom_tiid = p_nombre
    WHERE cod_tiid = p_cod;
END //
DELIMITER ;

-- Eliminar tipo de identificación
DELIMITER //
CREATE PROCEDURE eliminar_tipoidentificacion(IN p_cod INT)
BEGIN
    DELETE FROM tipoidentificacion WHERE cod_tiid = p_cod;
END //
DELIMITER ;

-- Consultar tipos de identificación
DELIMITER //
CREATE PROCEDURE consultar_tipoidentificacion()
BEGIN
    SELECT * FROM tipoidentificacion;
END //
DELIMITER ;





-- Agregar estado ------------------------------------------------------------------------------------------------------------------------
DELIMITER //
CREATE PROCEDURE agregar_estado(
    IN p_nombre VARCHAR(30),
    IN p_descripcion VARCHAR(40)
)
BEGIN
    INSERT INTO estado (nom_est, des_est)
    VALUES (p_nombre, p_descripcion);
END //
DELIMITER ;

-- Actualizar estado
DELIMITER //
CREATE PROCEDURE actualizar_estado(
    IN p_cod INT,
    IN p_nombre VARCHAR(30),
    IN p_descripcion VARCHAR(40)
)
BEGIN
    UPDATE estado
    SET nom_est = p_nombre,
        des_est = p_descripcion
    WHERE cod_est = p_cod;
END //
DELIMITER ;

-- Eliminar estado
DELIMITER //
CREATE PROCEDURE eliminar_estado(IN p_cod INT)
BEGIN
    DELETE FROM estado WHERE cod_est = p_cod;
END //
DELIMITER ;

-- Consultar estados
DELIMITER //
CREATE PROCEDURE consultar_estado()
BEGIN
    SELECT * FROM estado;
END //
DELIMITER ;



-- Agregar rol ---------------------------------------------------------------------------------------------------------------------------------
DELIMITER //
CREATE PROCEDURE agregar_rol(
    IN p_nombre VARCHAR(30),
    IN p_descripcion VARCHAR(40)
)
BEGIN
    INSERT INTO rol (nom_rol, des_rol)
    VALUES (p_nombre, p_descripcion);
END //
DELIMITER ;

-- Actualizar rol
DELIMITER //
CREATE PROCEDURE actualizar_rol(
    IN p_cod INT,
    IN p_nombre VARCHAR(30),
    IN p_descripcion VARCHAR(40)
)
BEGIN
    UPDATE rol
    SET nom_rol = p_nombre,
        des_rol = p_descripcion
    WHERE cod_rol = p_cod;
END //
DELIMITER ;

-- Eliminar rol
DELIMITER //
CREATE PROCEDURE eliminar_rol(IN p_cod INT)
BEGIN
    DELETE FROM rol WHERE cod_rol = p_cod;
END //
DELIMITER ;

-- Consultar roles
DELIMITER //
CREATE PROCEDURE consultar_rol()
BEGIN
    SELECT * FROM rol;
END //
DELIMITER ;



-- Agregar servicio -----------------------------------------------------------------------------------------------------------------------------------
DELIMITER //
CREATE PROCEDURE agregar_servicio(
    IN p_nombre VARCHAR(30),
    IN p_descripcion VARCHAR(40),
    IN p_modalidad VARCHAR(30)
)
BEGIN
    INSERT INTO servicios (nom_ser, des_ser, mod_ser)
    VALUES (p_nombre, p_descripcion, p_modalidad);
END //
DELIMITER ;

-- Actualizar servicio
DELIMITER //
CREATE PROCEDURE actualizar_servicio(
    IN p_cod INT,
    IN p_nombre VARCHAR(30),
    IN p_descripcion VARCHAR(40),
    IN p_modalidad VARCHAR(30)
)
BEGIN
    UPDATE servicios
    SET nom_ser = p_nombre,
        des_ser = p_descripcion,
        mod_ser = p_modalidad
    WHERE cod_ser = p_cod;
END //
DELIMITER ;

-- Eliminar servicio
DELIMITER //
CREATE PROCEDURE eliminar_servicio(IN p_cod INT)
BEGIN
    DELETE FROM servicios WHERE cod_ser = p_cod;
END //
DELIMITER ;

-- Consultar servicios
DELIMITER //
CREATE PROCEDURE consultar_servicios()
BEGIN
    SELECT * FROM servicios;
END //
DELIMITER ;




-- Agregar turno ------------------------------------------------------------------------------------------------------------------------
DELIMITER //
CREATE PROCEDURE agregar_turno(
    IN p_cod_tur CHAR(4),
    IN p_cod_ser INT,
    IN p_cod_usu INT,
    IN p_cod_med INT,
    IN p_fecha DATE,
    IN p_hora TIME
)
BEGIN
    INSERT INTO turnos (cod_tur, cod_ser, cod_usu, cod_med, fecha_tur, hora_tur)
    VALUES (p_cod_tur, p_cod_ser, p_cod_usu, p_cod_med, p_fecha, p_hora);
END //
DELIMITER ;

-- Actualizar turno
DELIMITER //
CREATE PROCEDURE actualizar_turno(
    IN p_cod_tur CHAR(4),
    IN p_cod_ser INT,
    IN p_cod_usu INT,
    IN p_cod_med INT,
    IN p_fecha DATE,
    IN p_hora TIME
)
BEGIN
    UPDATE turnos
    SET cod_ser = p_cod_ser,
        cod_usu = p_cod_usu,
        cod_med = p_cod_med,
        fecha_tur = p_fecha,
        hora_tur = p_hora
    WHERE cod_tur = p_cod_tur;
END //
DELIMITER ;

-- Eliminar turno
DELIMITER //
CREATE PROCEDURE eliminar_turno(IN p_cod_tur CHAR(4))
BEGIN
    DELETE FROM turnos WHERE cod_tur = p_cod_tur;
END //
DELIMITER ;

-- Consultar turnos
DELIMITER //
CREATE PROCEDURE consultar_turnos()
BEGIN
    SELECT * FROM turnos;
END //
DELIMITER ;
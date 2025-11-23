-- Registrar

DELIMITER $$

CREATE PROCEDURE sp_registrar_usuario(
    IN p_correo VARCHAR(100),
    IN p_contrasena VARCHAR(255),
    IN p_nombre VARCHAR(100),
    IN p_apellido_paterno VARCHAR(100),
    IN p_apellido_materno VARCHAR(100),
    IN p_alias VARCHAR(50),
    IN p_telefono VARCHAR(20),
    IN p_direccion VARCHAR(255),
    IN p_avatar LONGBLOB
)
BEGIN

    INSERT INTO usuarios (
        correo, contrasena, nombre, apellido_paterno, apellido_materno, 
        alias, telefono, direccion, avatar
    ) VALUES (
        p_correo, p_contrasena, p_nombre, p_apellido_paterno, p_apellido_materno, 
        p_alias, p_telefono, p_direccion, p_avatar
    );
    
    SELECT LAST_INSERT_ID() as id_usuario;
END$$

DELIMITER ;

-- Login

DELIMITER $$

CREATE PROCEDURE sp_login_usuario(
    IN p_correo VARCHAR(100),
    IN p_contrasena VARCHAR(255)
)
BEGIN
    SELECT id_usuario, nombre, apellido_paterno, apellido_materno, alias, telefono, direccion, avatar
    FROM usuarios
    WHERE correo = p_correo AND contrasena = p_contrasena;
END$$

DELIMITER ;

-- Actualizar perfil

DELIMITER $$

CREATE PROCEDURE sp_actualizar_usuario(
    IN p_id_usuario INT,
    IN p_correo VARCHAR(100),
    IN p_contrasena VARCHAR(255),
    IN p_nombre VARCHAR(100),
    IN p_apellido_paterno VARCHAR(100),
    IN p_apellido_materno VARCHAR(100),
    IN p_alias VARCHAR(50),
    IN p_telefono VARCHAR(20),
    IN p_direccion VARCHAR(255),
    IN p_avatar LONGBLOB
)
BEGIN
    IF p_contrasena = '' THEN
        UPDATE usuarios SET 
            correo = p_correo,
            nombre = p_nombre,
            apellido_paterno = p_apellido_paterno,
            apellido_materno = p_apellido_materno,
            alias = p_alias,
            telefono = p_telefono,
            direccion = p_direccion,
            avatar = p_avatar
        WHERE id_usuario = p_id_usuario;
    ELSE
        UPDATE usuarios SET 
            correo = p_correo,
            contrasena = p_contrasena,
            nombre = p_nombre,
            apellido_paterno = p_apellido_paterno,
            apellido_materno = p_apellido_materno,
            alias = p_alias,
            telefono = p_telefono,
            direccion = p_direccion,
            avatar = p_avatar
        WHERE id_usuario = p_id_usuario;
    END IF;

    SELECT 1 as exito;
END$$

DELIMITER ;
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
DELIMITER $$

CREATE PROCEDURE sp_crear_publicacion(
    IN p_id_usuario INT,
    IN p_titulo VARCHAR(150),
    IN p_descripcion VARCHAR(255),
    IN p_estado INT
)
BEGIN
    -- Insertamos la publicación
    INSERT INTO publicaciones (id_usuario, titulo, descripcion, estado) 
    VALUES (p_id_usuario, p_titulo, p_descripcion, p_estado);
    
    SELECT LAST_INSERT_ID() as id_publicacion;
END$$

DELIMITER ;

DELIMITER $$

CREATE PROCEDURE sp_crear_imagen(
    IN p_id_publicacion INT,
    IN p_imagen LONGBLOB,
    IN p_descripcion VARCHAR(255),
    IN p_estado INT
)
BEGIN
    INSERT INTO imagenes (id_publicacion, imagen, descripcion, estado) 
    VALUES (p_id_publicacion, p_imagen, p_descripcion, p_estado);
    
    SELECT LAST_INSERT_ID() as id_imagen;
END$$

DELIMITER ;

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_obtener_publicaciones$$

CREATE PROCEDURE sp_obtener_publicaciones()
BEGIN
    SELECT 
        P.id_publicacion,
        P.id_usuario,
        P.titulo,
        P.descripcion,
        P.fecha_creacion,
        U.alias,           
        U.avatar           
    FROM publicaciones P
    INNER JOIN usuarios U ON P.id_usuario = U.id_usuario
    WHERE P.estado = 1     
    ORDER BY P.fecha_creacion DESC;
END$$

DELIMITER ;

DELIMITER ;

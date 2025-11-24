-- Publicacion

DROP PROCEDURE IF EXISTS sp_crear_publicacion;

DELIMITER $$
CREATE PROCEDURE sp_crear_publicacion(
    IN p_id_usuario INT,
    IN p_titulo VARCHAR(150),
    IN p_descripcion VARCHAR(255),
    IN p_estado VARCHAR(50),
    IN p_fecha DATETIME
)
BEGIN
    INSERT INTO publicaciones (id_usuario, titulo, descripcion, estado, fecha_creacion, fecha_modificacion) 
    VALUES (p_id_usuario, p_titulo, p_descripcion, p_estado, p_fecha, NULL);
    
    SELECT LAST_INSERT_ID() as id_publicacion;
END$$
DELIMITER ;


-- Imagenes

DROP PROCEDURE IF EXISTS sp_crear_imagen;

DELIMITER $$
CREATE PROCEDURE sp_crear_imagen(
    IN p_id_publicacion INT,
    IN p_imagen LONGBLOB,
    IN p_descripcion VARCHAR(255),
    IN p_estado INT,
    IN p_fecha DATETIME 
)
BEGIN
    INSERT INTO imagenes (id_publicacion, imagen, descripcion, estado, fecha_creacion, fecha_modificacion) 
    VALUES (p_id_publicacion, p_imagen, p_descripcion, p_estado, p_fecha, NULL);
    
    SELECT LAST_INSERT_ID() as id_imagen;
END$$
DELIMITER ;


-- Obtener publis

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_obtener_publicaciones$$

CREATE PROCEDURE sp_obtener_publicaciones(
    IN p_logged_id INT
)
BEGIN
    SELECT 
        P.id_publicacion,
        P.id_usuario,
        P.titulo,
        P.descripcion,
        P.fecha_creacion,
        U.alias,           
        U.avatar,

        (SELECT COUNT(*) 
         FROM votos V 
         WHERE V.id_publicacion = P.id_publicacion 
           AND V.tipo = 'LIKE' 
           AND V.estado = 'ACTIVO') AS likes,

        (SELECT COUNT(*) 
         FROM votos V 
         WHERE V.id_publicacion = P.id_publicacion 
           AND V.tipo = 'DISLIKE' 
           AND V.estado = 'ACTIVO') AS dislikes,

        (SELECT V.tipo
         FROM votos V
         WHERE V.id_publicacion = P.id_publicacion
           AND V.id_usuario = p_logged_id
           AND V.estado = 'ACTIVO'
         LIMIT 1) AS user_vote,

        (SELECT COUNT(*) 
        FROM comentarios c
        WHERE c.id_publicacion = P.id_publicacion
        ) AS comentarios



    FROM publicaciones P
    INNER JOIN usuarios U 
        ON P.id_usuario = U.id_usuario
    WHERE P.estado = 'PUBLICADO'
    ORDER BY P.fecha_creacion DESC;
END$$

DELIMITER ;

-- Actualizar publi
DELIMITER $$

DROP PROCEDURE IF EXISTS sp_actualizar_publicacion_feed$$

CREATE PROCEDURE sp_actualizar_publicacion_feed(
    IN p_id_publicacion INT,
    IN p_id_usuario INT,
    IN p_titulo VARCHAR(150),
    IN p_descripcion VARCHAR(255),
    IN p_estado VARCHAR(11),
    IN p_fecha_modificacion DATETIME
)
BEGIN
    UPDATE publicaciones
    SET 
        titulo = p_titulo,
        descripcion = p_descripcion,
        estado = p_estado,
        fecha_modificacion = p_fecha_modificacion
    WHERE id_publicacion = p_id_publicacion AND id_usuario = p_id_usuario;

    SELECT COUNT(*) as existe
    FROM publicaciones
    WHERE id_publicacion = p_id_publicacion AND id_usuario = p_id_usuario;
END$$

DELIMITER ;
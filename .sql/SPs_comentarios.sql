DELIMITER $$
DROP PROCEDURE IF EXISTS sp_crear_comentario$$
CREATE PROCEDURE sp_crear_comentario(
    IN p_id_usuario INT,
    IN p_id_publicacion INT,
    IN p_id_padre INT,
    IN p_comentario VARCHAR(255),
    IN p_fecha DATETIME
)
BEGIN
    DECLARE fecha_actual DATETIME;

    INSERT INTO comentarios (id_usuario, id_publicacion, id_padre, comentario, fecha_hora_creacion) 
    VALUES (p_id_usuario, p_id_publicacion, p_id_padre, p_comentario, p_fecha);
    
    SELECT LAST_INSERT_ID() as id_comentario;
END$$

DELIMITER ;


DELIMITER $$
DROP PROCEDURE IF EXISTS sp_obtener_comentarios$$
CREATE PROCEDURE sp_obtener_comentarios(
    IN p_id_publicacion INT
)
BEGIN
    SELECT 
        C.id_comentario,
        C.id_usuario,
        C.id_publicacion,
        C.id_padre,
        C.comentario,
        C.fecha_hora_creacion,
        U.alias,
        U.avatar,
        (SELECT COUNT(*) 
         FROM votos V 
         WHERE V.id_comentario = C.id_comentario 
           AND V.tipo = 'LIKE' 
           AND V.estado = 'ACTIVO') AS likes,
        (SELECT COUNT(*) 
         FROM votos V 
         WHERE V.id_comentario = C.id_comentario 
           AND V.tipo = 'DISLIKE' 
           AND V.estado = 'ACTIVO') AS dislikes
    FROM comentarios C
    JOIN usuarios U ON C.id_usuario = U.id_usuario
    WHERE C.id_publicacion = p_id_publicacion
    ORDER BY C.fecha_hora_creacion ASC;
END$$
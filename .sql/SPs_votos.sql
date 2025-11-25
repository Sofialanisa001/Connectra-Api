DROP PROCEDURE IF EXISTS sp_guardar_voto;
DELIMITER $$

CREATE PROCEDURE sp_guardar_voto(
    IN p_id_usuario INT,
    IN p_id_publicacion INT,
    IN p_id_comentario INT,
    IN p_tipo VARCHAR(10),
    IN p_target VARCHAR(20),
    IN p_estado VARCHAR(10)
)
BEGIN

    IF p_target = 'COMENTARIO' THEN
    SET p_id_publicacion = NULL;
    END IF;

    IF p_target = 'PUBLICACION' THEN
        SET p_id_comentario = NULL;
    END IF;


    IF p_estado = 'INACTIVO' THEN
        
        IF p_target = 'PUBLICACION' THEN
            DELETE FROM votos
            WHERE id_usuario = p_id_usuario
              AND id_publicacion = p_id_publicacion;
        ELSE
            DELETE FROM votos
            WHERE id_usuario = p_id_usuario
              AND id_comentario = p_id_comentario;
        END IF;

    ELSE
        INSERT INTO votos(id_usuario, id_publicacion, id_comentario, tipo, estado, target)
        VALUES (p_id_usuario, p_id_publicacion, p_id_comentario, p_tipo, p_estado, p_target)
        ON DUPLICATE KEY UPDATE tipo = p_tipo, estado = p_estado;
    END IF;

END $$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_obtener_votos_usuario;
DELIMITER $$

CREATE PROCEDURE sp_obtener_votos_usuario(
    IN p_user_id INT
)
BEGIN
    SELECT 
        id_publicacion,
        id_usuario,
        id_comentario,
        tipo,
        estado,
        target
    FROM votos
    WHERE id_usuario = p_user_id
      AND estado = 'ACTIVO';
END $$

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_guardar_voto;
DELIMITER $$

CREATE PROCEDURE sp_guardar_voto(
    IN p_id_usuario INT,
    IN p_id_publicacion INT,
    IN p_id_comentario INT,
    IN p_tipo VARCHAR(10),
    IN p_target VARCHAR(20)
)
BEGIN
    -- Normalizar valores NULL
    IF p_id_publicacion = 0 THEN SET p_id_publicacion = NULL; END IF;
    IF p_id_comentario = 0 THEN SET p_id_comentario = NULL; END IF;

    -- Upsert para PUBLICACIÓN
    IF p_target = 'PUBLICACION' THEN
        INSERT INTO votos(id_usuario, id_publicacion, id_comentario, tipo, estado)
        VALUES (p_id_usuario, p_id_publicacion, NULL, p_tipo, 'ACTIVO')
        ON DUPLICATE KEY UPDATE 
            tipo = p_tipo,
            estado = 'ACTIVO';
    END IF;

    -- Upsert para COMENTARIO
    IF p_target = 'COMENTARIO' THEN
        INSERT INTO votos(id_usuario, id_publicacion, id_comentario, tipo, estado)
        VALUES (p_id_usuario, NULL, p_id_comentario, p_tipo, 'ACTIVO')
        ON DUPLICATE KEY UPDATE 
            tipo = p_tipo,
            estado = 'ACTIVO';
    END IF;

END $$
DELIMITER ;

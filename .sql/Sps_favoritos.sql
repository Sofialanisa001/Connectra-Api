DELIMITER $$

CREATE PROCEDURE sp_sincronizar_favorito(
    IN p_id_usuario INT,
    IN p_id_publicacion INT,
    IN p_estado VARCHAR(10)
)
BEGIN
    INSERT INTO favoritos (id_usuario, id_publicacion, estado)
    VALUES (p_id_usuario, p_id_publicacion, p_estado)
    ON DUPLICATE KEY UPDATE estado = p_estado;
END$$

DELIMITER ;
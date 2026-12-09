DROP PROCEDURE IF EXISTS sp_overzicht_allergenen;

DELIMITER $$

CREATE PROCEDURE sp_overzicht_allergenen(
    IN p_allergeen_id BIGINT,
    IN p_limit INT,
    IN p_offset INT
)
BEGIN
    SELECT
        ProductPerAllergeen.ProductId,
        ProductPerAllergeen.AllergeenId,
        Product.Naam AS product_name,
        Allergeen.Naam AS allergen_name,
        Allergeen.Omschrijving AS allergen_description,
        Magazijn.AantalAanwezig AS stock_count
    FROM ProductPerAllergeen
    INNER JOIN Product ON Product.Id = ProductPerAllergeen.ProductId
    INNER JOIN Allergeen ON Allergeen.Id = ProductPerAllergeen.AllergeenId
    LEFT JOIN Magazijn ON Magazijn.ProductId = Product.Id
    WHERE ProductPerAllergeen.IsActief = 1
      AND (p_allergeen_id IS NULL OR ProductPerAllergeen.AllergeenId = p_allergeen_id)
    ORDER BY Product.Naam, ProductPerAllergeen.Id
    LIMIT p_limit OFFSET p_offset;
END$$

DELIMITER ;

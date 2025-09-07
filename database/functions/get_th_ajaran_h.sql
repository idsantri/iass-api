DROP FUNCTION IF EXISTS get_th_ajaran_h;

CREATE FUNCTION `get_th_ajaran_h` (`date_h` CHAR(8)) RETURNS char(9) LANGUAGE SQL DETERMINISTIC NO SQL SQL SECURITY DEFINER
BEGIN 

    DECLARE result VARCHAR(9);
    DECLARE bulan INT;
    DECLARE tahun INT;
    DECLARE tahun1 INT;
    DECLARE tahun2 INT;

    SET bulan = SUBSTRING(date_h, 5, 2);
    SET tahun = SUBSTRING(date_h, 1, 4);

    IF (LENGTH(date_h) != 8 OR NOT date_h REGEXP '^[0-9]+$' OR bulan = 0 OR tahun = 0 OR bulan > 12 ) THEN 
        SET result = '';
    ELSE 

        IF bulan <= 8 THEN
            SET tahun1 = tahun - 1;
            SET tahun2 = tahun;
        ELSE
            SET tahun1 = tahun;
            SET tahun2 = tahun + 1;
        END IF;

        SET result = CONCAT(tahun1, '-', tahun2);

    END IF;

    RETURN result;

END;
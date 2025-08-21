DROP VIEW IF EXISTS lists_kabupaten_kota;

CREATE VIEW
    lists_kabupaten_kota AS
SELECT DISTINCT
    TRIM(
        CASE
            WHEN k.kabupaten LIKE 'Kab. %' THEN SUBSTRING(k.kabupaten, 6)
            WHEN k.kabupaten LIKE 'Kab %' THEN SUBSTRING(k.kabupaten, 5)
            WHEN k.kabupaten LIKE 'Kabupaten %' THEN SUBSTRING(k.kabupaten, 11)
            WHEN k.kabupaten LIKE 'Kota %' THEN SUBSTRING(k.kabupaten, 6)
            ELSE k.kabupaten
        END
    ) AS kabupaten_kota
FROM
    lists_kabupaten AS k;
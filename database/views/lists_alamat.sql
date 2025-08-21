DROP VIEW IF EXISTS lists_alamat;

CREATE VIEW
    lists_alamat AS
SELECT
    p.id AS provinsi_id,
    p.provinsi,
    k.id AS kabupaten_id,
    k.kabupaten,
    c.id AS kecamatan_id,
    c.kecamatan,
    d.id AS desa_id,
    d.desa,
    SUBSTRING_INDEX (k.kabupaten, ' ', 1) AS kabupaten_1,
    CAST(
        TRIM(
            SUBSTRING(
                k.kabupaten,
                LENGTH (SUBSTRING_INDEX (k.kabupaten, ' ', 1)) + 2
            )
        ) AS VARCHAR(255)
    ) AS kabupaten_2
FROM
    lists_provinsi p
    JOIN lists_kabupaten k ON p.id = k.provinsi_id
    JOIN lists_kecamatan c ON k.id = c.kabupaten_id
    JOIN lists_desa d ON c.id = d.kecamatan_id;
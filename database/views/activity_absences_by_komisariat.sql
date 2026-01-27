DROP VIEW IF EXISTS activity_absences_by_komisariat;

-- hxx = hadir bulan xx
-- axx = absen bulan xx
-- txx = total bulan xx
CREATE VIEW
    activity_absences_by_komisariat AS
SELECT
    n.th_ajaran_h,
    n.nama AS activity_nama,
    n.lingkup AS activity_lingkup,
    m.komisariat,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 11
            AND hadir = 1 THEN 1
            ELSE NULL
        END
    ) AS h_11,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 11
            AND hadir = 0 THEN 1
            ELSE NULL
        END
    ) AS a_11,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 11 THEN 1
            ELSE NULL
        END
    ) AS t_11,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 12
            AND hadir = 1 THEN 1
            ELSE NULL
        END
    ) AS h_12,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 12
            AND hadir = 0 THEN 1
            ELSE NULL
        END
    ) AS a_12,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 12 THEN 1
            ELSE NULL
        END
    ) AS t_12,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 01
            AND hadir = 1 THEN 1
            ELSE NULL
        END
    ) AS h_01,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 01
            AND hadir = 0 THEN 1
            ELSE NULL
        END
    ) AS a_01,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 01 THEN 1
            ELSE NULL
        END
    ) AS t_01,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 02
            AND hadir = 1 THEN 1
            ELSE NULL
        END
    ) AS h_02,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 02
            AND hadir = 0 THEN 1
            ELSE NULL
        END
    ) AS a_02,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 02 THEN 1
            ELSE NULL
        END
    ) AS t_02,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 03
            AND hadir = 1 THEN 1
            ELSE NULL
        END
    ) AS h_03,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 03
            AND hadir = 0 THEN 1
            ELSE NULL
        END
    ) AS a_03,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 03 THEN 1
            ELSE NULL
        END
    ) AS t_03,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 04
            AND hadir = 1 THEN 1
            ELSE NULL
        END
    ) AS h_04,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 04
            AND hadir = 0 THEN 1
            ELSE NULL
        END
    ) AS a_04,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 04 THEN 1
            ELSE NULL
        END
    ) AS t_04,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 05
            AND hadir = 1 THEN 1
            ELSE NULL
        END
    ) AS h_05,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 05
            AND hadir = 0 THEN 1
            ELSE NULL
        END
    ) AS a_05,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 05 THEN 1
            ELSE NULL
        END
    ) AS t_05,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 06
            AND hadir = 1 THEN 1
            ELSE NULL
        END
    ) AS h_06,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 06
            AND hadir = 0 THEN 1
            ELSE NULL
        END
    ) AS a_06,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 06 THEN 1
            ELSE NULL
        END
    ) AS t_06,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 07
            AND hadir = 1 THEN 1
            ELSE NULL
        END
    ) AS h_07,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 07
            AND hadir = 0 THEN 1
            ELSE NULL
        END
    ) AS a_07,
    SUM(
        CASE
            WHEN SUBSTRING(n.tgl_h, 5, 2) = 07 THEN 1
            ELSE NULL
        END
    ) AS t_07
FROM
    activity_absences AS a
    JOIN activities AS n ON a.activity_id = n.id
    JOIN members AS m ON m.id = a.member_id
GROUP BY
    n.th_ajaran_h,
    n.nama,
    n.lingkup,
    m.komisariat;
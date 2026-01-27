DROP VIEW IF EXISTS activity_absences_by_members;

CREATE VIEW
    activity_absences_by_members AS
SELECT
    n.th_ajaran_h,
    n.nama as activity_nama,
    n.lingkup as activity_lingkup,
    a.member_id,
    SUM(
        CASE
            WHEN SUBSTRING(tgl_h, 5, 2) = 11
            AND hadir = 1 THEN 1
            ELSE 0
        END
    ) AS b_11,
    SUM(
        CASE
            WHEN SUBSTRING(tgl_h, 5, 2) = 12
            AND hadir = 1 THEN 1
            ELSE 0
        END
    ) AS b_12,
    SUM(
        CASE
            WHEN SUBSTRING(tgl_h, 5, 2) = 01
            AND hadir = 1 THEN 1
            ELSE 0
        END
    ) AS b_01,
    SUM(
        CASE
            WHEN SUBSTRING(tgl_h, 5, 2) = 02
            AND hadir = 1 THEN 1
            ELSE 0
        END
    ) AS b_02,
    SUM(
        CASE
            WHEN SUBSTRING(tgl_h, 5, 2) = 03
            AND hadir = 1 THEN 1
            ELSE 0
        END
    ) AS b_03,
    SUM(
        CASE
            WHEN SUBSTRING(tgl_h, 5, 2) = 04
            AND hadir = 1 THEN 1
            ELSE 0
        END
    ) AS b_04,
    SUM(
        CASE
            WHEN SUBSTRING(tgl_h, 5, 2) = 05
            AND hadir = 1 THEN 1
            ELSE 0
        END
    ) AS b_05,
    SUM(
        CASE
            WHEN SUBSTRING(tgl_h, 5, 2) = 06
            AND hadir = 1 THEN 1
            ELSE 0
        END
    ) AS b_06,
    SUM(
        CASE
            WHEN SUBSTRING(tgl_h, 5, 2) = 07
            AND hadir = 1 THEN 1
            ELSE 0
        END
    ) AS b_07,
    SUM(
        CASE
            WHEN hadir = 1 THEN 1
            ELSE 0
        END
    ) AS total,
    m.nama AS member_nama,
    m.komisariat AS member_komisariat,
    m.kelompok AS member_kelompok
FROM
    activity_absences AS a
    JOIN activities n ON a.activity_id = n.id
    JOIN members AS m ON m.id = a.member_id
GROUP BY
    n.th_ajaran_h,
    n.nama,
    n.lingkup,
    a.member_id,
    m.nama,
    m.kelompok,
    m.komisariat;
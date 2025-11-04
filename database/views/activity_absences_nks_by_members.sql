DROP VIEW IF EXISTS nks_absences_sum_by_members;

DROP VIEW IF EXISTS activity_absences_nks_by_members;

CREATE VIEW
  activity_absences_nks_by_members AS
SELECT
  n.th_ajaran_h,
  a.member_id,
  SUM(
    CASE
      WHEN n.bulan = 11
      AND hadir = 1 THEN 1
      ELSE 0
    END
  ) AS b11,
  SUM(
    CASE
      WHEN n.bulan = 12
      AND hadir = 1 THEN 1
      ELSE 0
    END
  ) AS b12,
  SUM(
    CASE
      WHEN n.bulan = 01
      AND hadir = 1 THEN 1
      ELSE 0
    END
  ) AS b01,
  SUM(
    CASE
      WHEN n.bulan = 02
      AND hadir = 1 THEN 1
      ELSE 0
    END
  ) AS b02,
  SUM(
    CASE
      WHEN n.bulan = 03
      AND hadir = 1 THEN 1
      ELSE 0
    END
  ) AS b03,
  SUM(
    CASE
      WHEN n.bulan = 04
      AND hadir = 1 THEN 1
      ELSE 0
    END
  ) AS b04,
  SUM(
    CASE
      WHEN n.bulan = 05
      AND hadir = 1 THEN 1
      ELSE 0
    END
  ) AS b05,
  SUM(
    CASE
      WHEN n.bulan = 06
      AND hadir = 1 THEN 1
      ELSE 0
    END
  ) AS b06,
  SUM(
    CASE
      WHEN n.bulan = 07
      AND hadir = 1 THEN 1
      ELSE 0
    END
  ) AS b07,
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
  JOIN (
    SELECT
      id,
      get_th_ajaran_h (tgl_h) AS th_ajaran_h,
      SUBSTRING(tgl_h, 5, 2) AS bulan
    FROM
      activities
    WHERE
      nama = 'Ngaji Kitab Sidogiri'
  ) AS n ON a.activity_id = n.id
  JOIN members AS m ON m.id = a.member_id
GROUP BY
  n.th_ajaran_h,
  a.member_id,
  m.nama,
  m.kelompok,
  m.komisariat;
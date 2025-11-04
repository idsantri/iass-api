DROP VIEW IF EXISTS nks_absences_sum_by_komisariat;

DROP VIEW IF EXISTS activity_absences_nks_by_komisariat;

-- hxx = hadir bulan xx
-- axx = absen bulan xx
-- txx = total bulan xx
CREATE VIEW
  activity_absences_nks_by_komisariat AS
SELECT
  n.th_ajaran_h,
  m.komisariat,
  SUM(
    CASE
      WHEN n.bulan = 11
      AND hadir = 1 THEN 1
      ELSE NULL
    END
  ) AS h11,
  SUM(
    CASE
      WHEN n.bulan = 11
      AND hadir = 0 THEN 1
      ELSE NULL
    END
  ) AS a11,
  SUM(
    CASE
      WHEN n.bulan = 11 THEN 1
      ELSE NULL
    END
  ) AS t11,
  SUM(
    CASE
      WHEN n.bulan = 12
      AND hadir = 1 THEN 1
      ELSE NULL
    END
  ) AS h12,
  SUM(
    CASE
      WHEN n.bulan = 12
      AND hadir = 0 THEN 1
      ELSE NULL
    END
  ) AS a12,
  SUM(
    CASE
      WHEN n.bulan = 12 THEN 1
      ELSE NULL
    END
  ) AS t12,
  SUM(
    CASE
      WHEN n.bulan = 01
      AND hadir = 1 THEN 1
      ELSE NULL
    END
  ) AS h01,
  SUM(
    CASE
      WHEN n.bulan = 01
      AND hadir = 0 THEN 1
      ELSE NULL
    END
  ) AS a01,
  SUM(
    CASE
      WHEN n.bulan = 01 THEN 1
      ELSE NULL
    END
  ) AS t01,
  SUM(
    CASE
      WHEN n.bulan = 02
      AND hadir = 1 THEN 1
      ELSE NULL
    END
  ) AS h02,
  SUM(
    CASE
      WHEN n.bulan = 02
      AND hadir = 0 THEN 1
      ELSE NULL
    END
  ) AS a02,
  SUM(
    CASE
      WHEN n.bulan = 02 THEN 1
      ELSE NULL
    END
  ) AS t02,
  SUM(
    CASE
      WHEN n.bulan = 03
      AND hadir = 1 THEN 1
      ELSE NULL
    END
  ) AS h03,
  SUM(
    CASE
      WHEN n.bulan = 03
      AND hadir = 0 THEN 1
      ELSE NULL
    END
  ) AS a03,
  SUM(
    CASE
      WHEN n.bulan = 03 THEN 1
      ELSE NULL
    END
  ) AS t03,
  SUM(
    CASE
      WHEN n.bulan = 04
      AND hadir = 1 THEN 1
      ELSE NULL
    END
  ) AS h04,
  SUM(
    CASE
      WHEN n.bulan = 04
      AND hadir = 0 THEN 1
      ELSE NULL
    END
  ) AS a04,
  SUM(
    CASE
      WHEN n.bulan = 04 THEN 1
      ELSE NULL
    END
  ) AS t04,
  SUM(
    CASE
      WHEN n.bulan = 05
      AND hadir = 1 THEN 1
      ELSE NULL
    END
  ) AS h05,
  SUM(
    CASE
      WHEN n.bulan = 05
      AND hadir = 0 THEN 1
      ELSE NULL
    END
  ) AS a05,
  SUM(
    CASE
      WHEN n.bulan = 05 THEN 1
      ELSE NULL
    END
  ) AS t05,
  SUM(
    CASE
      WHEN n.bulan = 06
      AND hadir = 1 THEN 1
      ELSE NULL
    END
  ) AS h06,
  SUM(
    CASE
      WHEN n.bulan = 06
      AND hadir = 0 THEN 1
      ELSE NULL
    END
  ) AS a06,
  SUM(
    CASE
      WHEN n.bulan = 06 THEN 1
      ELSE NULL
    END
  ) AS t06,
  SUM(
    CASE
      WHEN n.bulan = 07
      AND hadir = 1 THEN 1
      ELSE NULL
    END
  ) AS h07,
  SUM(
    CASE
      WHEN n.bulan = 07
      AND hadir = 0 THEN 1
      ELSE NULL
    END
  ) AS a07,
  SUM(
    CASE
      WHEN n.bulan = 07 THEN 1
      ELSE NULL
    END
  ) AS t07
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
  m.komisariat;
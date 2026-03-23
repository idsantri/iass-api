CREATE OR REPLACE VIEW
    cash_flows_sum AS
SELECT
    id,
    DATE_FORMAT(created_at, '%Y-%m-%dT%H:%i:%sZ') AS tgl_transaksi,
    rekening,
    keterangan,
    flag,
    nominal,
    CAST(
        case
            when flag = 'in' then nominal
            ELSE NULL
        END AS INT
    ) AS pemasukan,
    CAST(
        case
            when flag = 'out' then nominal
            ELSE NULL
        END AS INT
    ) AS pengeluaran,
    CAST(
        SUM(
            CASE
                WHEN flag = 'in' THEN nominal
                ELSE - nominal
            END
        ) OVER (
            PARTITION BY
                rekening
            ORDER BY
                id
        ) AS INT
    ) AS saldo,
    atas_nama,
    catatan
FROM
    cash_flows
ORDER BY
    rekening,
    id
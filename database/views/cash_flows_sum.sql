CREATE OR REPLACE VIEW cash_flows_sum AS
SELECT
    id,
    DATE_FORMAT(created_at, '%Y-%m-%dT%H:%i:%sZ') AS tgl_transaksi,
    rekening,
    keterangan,
    flag,
    nominal,
    case
        when flag = 'in' then nominal
        ELSE NULL
    END AS pemasukan,
    case
        when flag = 'out' then nominal
        ELSE NULL
    END AS pengeluaran,
    SUM(
        CASE
            WHEN flag = 'in' THEN nominal
            ELSE - nominal
        END
    ) OVER (
        PARTITION BY rekening
        ORDER BY
            id
    ) AS saldo,
    catatan
FROM
    cash_flows
ORDER BY
    rekening,
    id

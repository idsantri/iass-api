DROP VIEW IF EXISTS status_max;

CREATE VIEW
    status_max AS
SELECT
    `s`.`anggota_id`,
    `s`.`status`,
    `s`.`keterangan`,
    `s`.`created_at`
FROM
    `status` `s`
    JOIN (
        SELECT
            max(`ss`.`id`) AS `max_id`,
            `ss`.`anggota_id` AS `anggota_id`
        FROM
            `status` `ss`
        GROUP BY
            `ss`.`anggota_id`
    ) AS `sm` ON `sm`.`max_id` = `s`.`id`;

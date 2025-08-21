DROP VIEW IF EXISTS status_max;

CREATE VIEW
    status_max AS
SELECT
    `s`.`santri_id`,
    `s`.`status`,
    `s`.`keterangan`,
    `s`.`created_at`
FROM
    `status` `s`
    JOIN (
        SELECT
            max(`ss`.`id`) AS `max_id`,
            `ss`.`santri_id` AS `santri_id`
        FROM
            `status` `ss`
        GROUP BY
            `ss`.`santri_id`
    ) AS `sm` ON `sm`.`max_id` = `s`.`id`;

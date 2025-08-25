DROP VIEW IF EXISTS statuses_max;

CREATE VIEW
    statuses_max AS
SELECT
    `s`.`member_id`,
    `s`.`status` AS `status_max`,
    `s`.`keterangan`,
    `s`.`created_at`
FROM
    `statuses` as `s`
    JOIN (
        SELECT
            max(`ss`.`id`) AS `max_id`,
            `ss`.`member_id` AS `member_id`
        FROM
            `statuses` as `ss`
        GROUP BY
            `ss`.`member_id`
    ) AS `sm` ON `sm`.`max_id` = `s`.`id`;

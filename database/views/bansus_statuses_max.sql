DROP VIEW IF EXISTS bansus_statuses_max;

CREATE VIEW
    bansus_statuses_max AS
SELECT
    `s`.`bansus_id`,
    `s`.`status` AS `status_max`
FROM
    `bansus_statuses` as `s`
    JOIN (
        SELECT
            max(`ss`.`id`) AS `max_id`,
            `ss`.`bansus_id` AS `bansus_id`
        FROM
            `bansus_statuses` as `ss`
        GROUP BY
            `ss`.`bansus_id`
    ) AS `sm` ON `sm`.`max_id` = `s`.`id`;
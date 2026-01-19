DROP VIEW IF EXISTS bansus_positions_max;

CREATE VIEW
    bansus_positions_max AS
SELECT
    `s`.`bansus_id`,
    `s`.`jabatan` AS `jabatan_max`
FROM
    `bansus_positions` as `s`
    JOIN (
        SELECT
            max(`ss`.`id`) AS `max_id`,
            `ss`.`bansus_id` AS `bansus_id`
        FROM
            `bansus_positions` as `ss`
        GROUP BY
            `ss`.`bansus_id`
    ) AS `sm` ON `sm`.`max_id` = `s`.`id`;
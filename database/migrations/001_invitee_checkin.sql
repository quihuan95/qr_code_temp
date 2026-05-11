-- Multi check-in history for invitees. Run once on production/staging/local.
-- Keeps invitee.checkedIn / invitee.checkin_date in sync via application code.

CREATE TABLE IF NOT EXISTS `checkin_date` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `fk_invitee` int(11) UNSIGNED NOT NULL,
  `fk_event` int(11) UNSIGNED NOT NULL,
  `checked_at` datetime NOT NULL,
  `source` varchar(32) NOT NULL DEFAULT 'unknown',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_invitee` (`fk_invitee`),
  KEY `idx_event` (`fk_event`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Backfill from existing single check-in column (idempotent: skips invitees who already have rows).
INSERT INTO `checkin_date` (`fk_invitee`, `fk_event`, `checked_at`, `source`)
SELECT `i`.`id`, `i`.`fk_event`, `i`.`checkin_date`, 'legacy'
FROM `invitee` `i`
LEFT JOIN `checkin_date` `ic` ON `ic`.`fk_invitee` = `i`.`id`
WHERE `i`.`checkedIn` = 1
  AND `i`.`checkin_date` IS NOT NULL
  AND `i`.`checkin_date` != '0000-00-00 00:00:00'
  AND `ic`.`id` IS NULL;

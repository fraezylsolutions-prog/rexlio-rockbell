-- =============================================================================
-- Migration: Notifications - the in-app bell and browser push.
--
-- APPLY TO LIVE AFTER A VERIFIED BACKUP. Additive only: two new tables. No
-- existing table is altered, nothing is dropped, no existing row is modified.
-- Idempotent - re-running it changes nothing.
--
-- tbl_notification_inapp is the bell inside Rexlio. One row per RECIPIENT, not
-- per event: a rule that names three managers writes three rows, because each
-- person reads and dismisses their own copy. It is deliberately NOT
-- tbl_notifications - that is the vendor's waiter/kitchen ticket table, keyed
-- to sale_id and waiter_id, with no read state and no role targeting. Pouring
-- admin alerts into it would have put manager alerts on waiter tablets.
--
-- tbl_push_subscriptions holds one row per BROWSER, not per person: a manager
-- with a till and a phone has two. endpoint is the unique key, because that is
-- what the browser vendor issues and re-issues; a duplicate endpoint means the
-- same browser subscribed twice and the newer row must win.
-- =============================================================================

CREATE TABLE IF NOT EXISTS `tbl_notification_inapp` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `outbox_id` int(11) DEFAULT NULL COMMENT 'the tbl_notification_outbox row this came from, if any',
  `user_id` int(11) NOT NULL COMMENT 'tbl_users.id - whose bell this lands in',
  `event_key` varchar(64) NOT NULL DEFAULT '',
  `title` varchar(190) NOT NULL DEFAULT '',
  `body` text,
  `url` varchar(255) DEFAULT NULL COMMENT 'where clicking it should go, relative to base_url',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_critical` tinyint(1) NOT NULL DEFAULT 0,
  `test_mode` tinyint(1) NOT NULL DEFAULT 0,
  `outlet_id` int(11) NOT NULL DEFAULT 0,
  `company_id` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ir_inapp_user_unread` (`user_id`,`is_read`,`id`),
  KEY `ir_inapp_outbox` (`outbox_id`),
  KEY `ir_inapp_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tbl_push_subscriptions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `endpoint` varchar(500) NOT NULL,
  `p256dh` varchar(255) NOT NULL DEFAULT '',
  `auth` varchar(255) NOT NULL DEFAULT '',
  `user_agent` varchar(255) DEFAULT NULL,
  `outlet_id` int(11) NOT NULL DEFAULT 0,
  `company_id` int(11) NOT NULL DEFAULT 0,
  `del_status` varchar(10) NOT NULL DEFAULT 'Live',
  `created_at` datetime DEFAULT NULL,
  `last_ok_at` datetime DEFAULT NULL,
  `last_error` varchar(255) DEFAULT NULL,
  `fail_count` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ir_push_endpoint` (`endpoint`(190)),
  KEY `ir_push_user` (`user_id`,`del_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------------------------------
-- VERIFICATION - must print PASS. If it prints FAIL, STOP: do not deploy code.
-- Both tables must exist AND BE EMPTY: a migration that arrived with rows in it
-- would mean it ran against the wrong database.
-- -----------------------------------------------------------------------------
SELECT CASE WHEN
    (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE()
       AND TABLE_NAME IN ('tbl_notification_inapp','tbl_push_subscriptions')) = 2
    AND (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE()
           AND TABLE_NAME='tbl_notification_inapp'
           AND COLUMN_NAME IN ('user_id','is_read','outbox_id','event_key','body')) = 5
    AND (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE()
           AND TABLE_NAME='tbl_push_subscriptions' AND INDEX_NAME='ir_push_endpoint'
           AND NON_UNIQUE=0) = 1
    AND (SELECT COUNT(*) FROM tbl_notification_inapp) = 0
    AND (SELECT COUNT(*) FROM tbl_push_subscriptions) = 0
  THEN 'PASS' ELSE 'FAIL' END AS result;

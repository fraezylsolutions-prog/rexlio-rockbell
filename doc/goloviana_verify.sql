-- Goloviana post-deploy verification. READ ONLY - changes nothing.
SELECT 'migrations applied (want 5)' AS check_name,
       CASE WHEN
         (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE()
            AND TABLE_NAME IN ('tbl_notification_rules','tbl_notification_recipients',
                               'tbl_notification_outbox','tbl_notification_acks')) = 4
         AND (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE()
            AND TABLE_NAME='tbl_notification_outbox'
            AND COLUMN_NAME IN ('dedupe_key','ack_group','escalation_tier')) = 3
         AND (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE()
            AND TABLE_NAME='tbl_notification_rules' AND COLUMN_NAME='escalate_after_minutes') = 1
         AND (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE()
            AND TABLE_NAME='tbl_outlets' AND COLUMN_NAME='eod_closing_time') = 1
       THEN 'PASS' ELSE 'FAIL' END AS result
UNION ALL
SELECT 'eod_closing_time column present',
       CASE WHEN (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE()
                   AND TABLE_NAME='tbl_outlets' AND COLUMN_NAME='eod_closing_time') = 1
       THEN 'PASS' ELSE 'FAIL' END
UNION ALL
SELECT 'seven switches, all OFF',
       CASE WHEN (SELECT COUNT(*) FROM tbl_modules WHERE module_key LIKE 'notif%') = 7
        AND (SELECT COUNT(*) FROM tbl_modules WHERE module_key LIKE 'notif%' AND is_enabled = 1) = 0
       THEN 'PASS' ELSE 'FAIL' END
UNION ALL
SELECT 'no rules configured',
       CASE WHEN (SELECT COUNT(*) FROM tbl_notification_rules) = 0 THEN 'PASS' ELSE 'FAIL' END
UNION ALL
SELECT 'outbox empty',
       CASE WHEN (SELECT COUNT(*) FROM tbl_notification_outbox) = 0 THEN 'PASS' ELSE 'FAIL' END
UNION ALL
SELECT 'no acknowledge tokens',
       CASE WHEN (SELECT COUNT(*) FROM tbl_notification_acks) = 0 THEN 'PASS' ELSE 'FAIL' END
UNION ALL
SELECT 'no outlet opted into a digest yet',
       CASE WHEN (SELECT COUNT(*) FROM tbl_outlets WHERE eod_closing_time IS NOT NULL) = 0
       THEN 'PASS' ELSE 'FAIL' END
UNION ALL
SELECT 'test mode is ON (or unset, which defaults ON)',
       CASE WHEN (SELECT COUNT(*) FROM tbl_modules
                   WHERE module_key='notifications'
                     AND settings IS NOT NULL
                     AND JSON_EXTRACT(settings,'$.test_mode') = 0) = 0
       THEN 'PASS' ELSE 'FAIL' END;

-- the switches, one row each, to read with your own eyes
SELECT module_key, is_enabled FROM tbl_modules WHERE module_key LIKE 'notif%' ORDER BY module_key;

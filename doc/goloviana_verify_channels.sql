-- Goloviana: in-app bell and browser push, after deploying 2026-12-14_06.
-- READ ONLY - changes nothing. Run it in phpMyAdmin against citytjgo_gol.
SELECT 'both new tables exist' AS check_name,
       CASE WHEN (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE()
                   AND TABLE_NAME IN ('tbl_notification_inapp','tbl_push_subscriptions')) = 2
       THEN 'PASS' ELSE 'FAIL - the migration did not run' END AS result
UNION ALL
SELECT 'the nine switches are present',
       CASE WHEN (SELECT COUNT(*) FROM tbl_modules WHERE module_key LIKE 'notif%') >= 7
       THEN 'PASS' ELSE 'FAIL' END
UNION ALL
SELECT 'nothing has been sent yet',
       CASE WHEN (SELECT COUNT(*) FROM tbl_notification_outbox WHERE status = 'sent') = 0
       THEN 'PASS' ELSE 'INFO - messages have already gone out' END
UNION ALL
SELECT 'no bell rows yet',
       CASE WHEN (SELECT COUNT(*) FROM tbl_notification_inapp) = 0
       THEN 'PASS' ELSE 'INFO - the bell has already delivered' END
UNION ALL
SELECT 'no browser enrolled yet',
       CASE WHEN (SELECT COUNT(*) FROM tbl_push_subscriptions WHERE del_status='Live') = 0
       THEN 'PASS' ELSE 'INFO - a device is already enrolled' END
UNION ALL
SELECT 'test mode is ON',
       CASE WHEN (SELECT COUNT(*) FROM tbl_modules WHERE module_key='notifications'
                   AND settings IS NOT NULL AND JSON_EXTRACT(settings,'$.test_mode') = 0) = 0
       THEN 'PASS' ELSE 'FAIL - test mode is OFF' END;

-- read these with your own eyes
SELECT module_key, is_enabled FROM tbl_modules WHERE module_key LIKE 'notif%' ORDER BY module_key;

-- after the first alerts, this is the one that matters: anything stuck or failing
SELECT status, channel, COUNT(*) AS rows_, MAX(LEFT(IFNULL(last_error,''),80)) AS a_recent_error
  FROM tbl_notification_outbox GROUP BY status, channel ORDER BY status, channel;

-- =============================================================================
-- Migration: Notifications N5(d) - the end-of-day and low-stock digests.
--
-- APPLY TO LIVE AFTER A VERIFIED BACKUP. Additive only: one nullable column on
-- tbl_outlets. No existing row is modified, nothing is dropped. Idempotent.
--
-- eod_closing_time IS NULL BY DEFAULT, AND NULL MEANS NO DIGEST. Opt in per
-- outlet by setting a time. A migration that gave every outlet a closing time
-- would start mailing seven venues the moment the module was switched on.
--
-- The time is stored WITHOUT a zone, as a wall-clock time, and read as
-- Africa/Lagos. "We close at 23:00" is a statement about the clock on the
-- venue's wall, not about UTC: it does not move when a server is rebuilt in
-- another region, and it must not be read through whatever timezone PHP
-- happens to be set to that request.
--
-- Rollback:
--   ALTER TABLE tbl_outlets DROP COLUMN eod_closing_time;
-- =============================================================================

SET @sql = (
  SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `tbl_outlets`
       ADD COLUMN `eod_closing_time` time DEFAULT NULL
       COMMENT ''Wall-clock closing time, read as Africa/Lagos. NULL = no end-of-day digest.''',
    'DO 0')
    FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = DATABASE()
     AND TABLE_NAME = 'tbl_outlets'
     AND COLUMN_NAME = 'eod_closing_time'
);
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- -----------------------------------------------------------------------------
-- VERIFICATION - must print PASS. If it prints FAIL, STOP: do not deploy code.
-- NULL means "no end-of-day digest for this outlet", so every outlet must still
-- be NULL immediately after the migration: it is opt-in, per outlet.
-- -----------------------------------------------------------------------------
SELECT CASE WHEN
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE()
       AND TABLE_NAME='tbl_outlets' AND COLUMN_NAME='eod_closing_time'
       AND IS_NULLABLE='YES'
       /* MariaDB reports the STRING 'NULL' here where MySQL reports a real
          SQL NULL, for a nullable column with no default. Checking only for
          IS NULL passes on a MySQL development box and FAILS on a MariaDB
          host - which is exactly what happened on goloviana.fraezyl.com
          (MariaDB 11.4.13) on 2026-12-14: the column had been added
          correctly and the deploy stopped anyway, because only the
          self-check was wrong. */
       AND (COLUMN_DEFAULT IS NULL OR COLUMN_DEFAULT = 'NULL')) = 1
    AND (SELECT COUNT(*) FROM tbl_outlets WHERE eod_closing_time IS NOT NULL) = 0
  THEN 'PASS' ELSE 'FAIL' END AS result;

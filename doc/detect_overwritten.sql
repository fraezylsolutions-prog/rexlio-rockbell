-- READ ONLY. Find completed sales that the push_online UPDATE branch may have
-- written over. Changes nothing; safe on a live database.
--
-- The update branch rewrote tbl_sales and DELETED and re-inserted its detail
-- and consumption rows, but tbl_sale_payments was only touched when a payment
-- payload was supplied. So an overwritten sale tends to show one of these
-- shapes: payments that no longer add up to the total, a number held by more
-- than one row, or details that look younger than the sale.

-- 1. Numbers held by more than one Live sale - the clash itself, if it landed.
SELECT 'duplicate sale_no' AS finding, sale_no,
       COUNT(*) AS rows_sharing_it,
       GROUP_CONCAT(id ORDER BY id) AS sale_ids,
       GROUP_CONCAT(COALESCE(NULLIF(random_code,''),'(none)') ORDER BY id) AS random_codes
  FROM tbl_sales
 WHERE del_status='Live'
 GROUP BY sale_no HAVING COUNT(*) > 1
 ORDER BY sale_no;

-- 2. Payments that no longer match the sale total. The strongest signal: the
--    payment rows survived an overwrite that replaced the totals around them.
--    A tolerance of 1 absorbs rounding.
SELECT 'payments do not match total' AS finding,
       s.id, s.sale_no, s.sale_date, s.outlet_id,
       s.total_payable, s.paid_amount,
       COALESCE(p.paid,0) AS payments_recorded,
       ROUND(COALESCE(p.paid,0) - s.paid_amount, 2) AS difference
  FROM tbl_sales s
  LEFT JOIN (SELECT sale_id, SUM(amount) AS paid
               FROM tbl_sale_payments WHERE del_status='Live' GROUP BY sale_id) p
         ON p.sale_id = s.id
 WHERE s.del_status='Live'
   AND s.sale_date >= DATE_SUB(CURDATE(), INTERVAL 60 DAY)
   AND ABS(COALESCE(p.paid,0) - s.paid_amount) > 1
 ORDER BY s.sale_date DESC, s.id DESC;

-- (A third check, comparing detail-row ids against the sale, was dropped: it
--  fired on ordinary local data. A check that cries wolf gets ignored.)

-- 4. Open orders still holding a number a completed sale owns, with a
--    DIFFERENT code - the 30 Oct shape, and what the new guard now refuses.
SELECT 'open order on a completed number' AS finding,
       k.id AS kitchen_id, k.sale_no, k.outlet_id,
       COALESCE(NULLIF(k.random_code,''),'(none)') AS open_code,
       s.id AS completed_sale_id,
       COALESCE(NULLIF(s.random_code,''),'(none)') AS completed_code
  FROM tbl_kitchen_sales k
  JOIN tbl_sales s ON s.sale_no = k.sale_no AND s.del_status='Live'
 WHERE k.del_status='Live'
 ORDER BY k.sale_no;

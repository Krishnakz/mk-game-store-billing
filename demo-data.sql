-- OPTIONAL FICTIONAL DATA ONLY. Import into an empty local demonstration database.
-- Do not run against a production/customer database.
START TRANSACTION;
INSERT INTO orders (order_id, customer_name, customer_number, game_name, amount, status, date)
VALUES ('DEMO-001','Sample Customer A',NULL,'Example Game Alpha',499.00,'Completed','2026-12-01'),
       ('DEMO-002','Sample Customer B',NULL,'Example Game Beta',299.00,'Pending','2026-12-02');
INSERT INTO customersdate (order_id, customer_name, customer_number, game_name, amount, status, date)
VALUES ('DEMO-001','Sample Customer A',NULL,'Example Game Alpha',499.00,'Completed','2026-12-01'),
       ('DEMO-002','Sample Customer B',NULL,'Example Game Beta',299.00,'Pending','2026-12-02');
INSERT INTO billingsystem (date,inward,outward,category)
VALUES ('2026-12-01',499.00,0.00,'Demo income'),('2026-12-02',0.00,100.00,'Demo expense');
COMMIT;

-- Run once, only if the database was created before this change
USE coffee_shop;

ALTER TABLE customer
    DROP INDEX phone_number,
    DROP INDEX table_reserved;

ALTER TABLE orders
    ADD COLUMN table_reserved TINYINT UNSIGNED NULL AFTER customer_id,
    ADD UNIQUE KEY (table_reserved);

-- Keep the tables that are already reserved
UPDATE orders
    JOIN customer ON customer.order_id = orders.id
    SET orders.table_reserved = customer.table_reserved;

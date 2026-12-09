USE event_ticketing;

ALTER TABLE events
  ADD COLUMN vip_price DECIMAL(10,2) UNSIGNED NULL AFTER ticket_price,
  ADD COLUMN vvip_price DECIMAL(10,2) UNSIGNED NULL AFTER vip_price;

ALTER TABLE tickets
  ADD COLUMN ticket_type ENUM('regular','vip','vvip') NOT NULL DEFAULT 'regular' AFTER event_id;

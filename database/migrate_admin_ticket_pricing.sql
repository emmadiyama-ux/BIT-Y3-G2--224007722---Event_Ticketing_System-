-- Run after migrate_ticket_tiers.sql on an existing database.
USE event_ticketing;

ALTER TABLE events
  MODIFY COLUMN ticket_price DECIMAL(10,2) UNSIGNED NULL;

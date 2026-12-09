USE event_ticketing;

ALTER TABLE users
  ADD COLUMN is_verified TINYINT(1) NOT NULL DEFAULT 0 AFTER role;

UPDATE users
SET is_verified=1;

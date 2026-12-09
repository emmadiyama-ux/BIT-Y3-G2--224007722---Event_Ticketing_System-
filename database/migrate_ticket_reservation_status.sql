USE event_ticketing;

ALTER TABLE tickets
  MODIFY COLUMN status ENUM('reserved','paid','confirmed','checked_in','cancelled')
  NOT NULL DEFAULT 'reserved';

UPDATE tickets
SET status='reserved'
WHERE status IN ('paid','confirmed');

ALTER TABLE tickets
  MODIFY COLUMN status ENUM('reserved','checked_in','cancelled')
  NOT NULL DEFAULT 'reserved';

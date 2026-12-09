USE event_ticketing;

ALTER TABLE payments
  CHANGE COLUMN paid_at created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ADD COLUMN status ENUM('pending','submitted','verified','rejected') NOT NULL DEFAULT 'pending' AFTER method,
  ADD COLUMN transaction_id VARCHAR(100) NULL UNIQUE AFTER status,
  ADD COLUMN submitted_at TIMESTAMP NULL DEFAULT NULL AFTER created_at,
  ADD COLUMN verified_at TIMESTAMP NULL DEFAULT NULL AFTER submitted_at,
  ADD COLUMN verified_by INT UNSIGNED NULL AFTER verified_at,
  ADD CONSTRAINT fk_payments_verifier
    FOREIGN KEY (verified_by) REFERENCES users(user_id)
    ON DELETE SET NULL ON UPDATE CASCADE;

UPDATE payments SET status='pending', verified_at=NULL, verified_by=NULL;
UPDATE payments SET method='MTN MoMo Pay' WHERE method='Demo Payment';
UPDATE tickets SET status='reserved' WHERE status='paid';

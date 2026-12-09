USE event_ticketing;

ALTER TABLE tickets
  ADD COLUMN attendee_user_id INT UNSIGNED NULL AFTER event_id;

UPDATE tickets t
JOIN users u ON LOWER(u.email) = LOWER(t.attendee_email)
SET t.attendee_user_id = u.user_id
WHERE t.attendee_user_id IS NULL;

ALTER TABLE tickets
  ADD CONSTRAINT fk_tickets_attendee
  FOREIGN KEY (attendee_user_id) REFERENCES users(user_id)
  ON DELETE SET NULL ON UPDATE CASCADE;

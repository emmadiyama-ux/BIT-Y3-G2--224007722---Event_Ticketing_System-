USE event_ticketing;

-- Demo passwords for every account: Password123!
INSERT INTO users (username,email,password_hash,role,is_verified) VALUES
('admin','admin@example.com','$2y$10$I4Gl3RPGHSOcX3PD5PHTX.hvlx5uch3DWoy80QlKu7ngqfoXdj0cq','admin',1),
('emmaorganizer','organizer@example.com','$2y$10$I4Gl3RPGHSOcX3PD5PHTX.hvlx5uch3DWoy80QlKu7ngqfoXdj0cq','organizer',1),
('alice','alice@example.com','$2y$10$I4Gl3RPGHSOcX3PD5PHTX.hvlx5uch3DWoy80QlKu7ngqfoXdj0cq','attendee',1);

-- Event ticket tier prices are entered and displayed in RWF.
INSERT INTO events (organizer_id,title,venue,event_date,capacity,ticket_price,vip_price,vvip_price) VALUES
((SELECT user_id FROM users WHERE email='organizer@example.com'),'Campus Tech Summit','Main Auditorium',DATE_ADD(NOW(), INTERVAL 14 DAY),150,5000.00,10000.00,20000.00),
((SELECT user_id FROM users WHERE email='organizer@example.com'),'Music & Culture Night','Open Arena',DATE_ADD(NOW(), INTERVAL 21 DAY),300,5000.00,10000.00,20000.00);

INSERT INTO tickets (event_id,attendee_user_id,ticket_type,attendee_name,attendee_email,ticket_code,status) VALUES
(1,(SELECT user_id FROM users WHERE email='alice@example.com'),'regular','Alice Attendee','alice@example.com','TKT-DEMO-0001','reserved');

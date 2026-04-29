INSERT INTO users (name, email, password, role) VALUES
('Naira Admin', 'admin@carequeue.test', '$2y$12$6T90xPdCuL5Wvtm9AkRI4e91.Q4EauZ0zz0h6FcRTCAEXLp8fwucy', 'admin'),
('Rohan Customer', 'customer@carequeue.test', '$2y$12$E7McxELODars7uWo6kaJR.vGseaqsLgviXJJ4L6Zf5lmEDvNmcv.i', 'customer');

INSERT INTO appointments (user_id, name, email, phone, preferred_datetime, reason, status, admin_note, suggested_datetime) VALUES
(2, 'Rohan Customer', 'customer@carequeue.test', '+91 98765 43210', DATE_ADD(NOW(), INTERVAL 2 DAY), 'Need a consultation slot for a follow-up discussion about the previous visit.', 'Pending', NULL, NULL),
(2, 'Rohan Customer', 'customer@carequeue.test', '+91 98765 43210', DATE_ADD(NOW(), INTERVAL 5 DAY), 'Requesting an early morning appointment due to office schedule constraints.', 'Rescheduled', 'Morning slot was unavailable. Please confirm the suggested afternoon time.', DATE_ADD(NOW(), INTERVAL 6 DAY));

USE bookora;

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Bookora'),
('commission_percent', '10'),
('delivery_charge', '100');

INSERT INTO categories (name, slug, description, status) VALUES
('Programming', 'programming', 'Coding and software books', 1),
('Computer Science', 'computer-science', 'Core computer science books', 1),
('Business', 'business', 'Business and entrepreneurship books', 1),
('Science', 'science', 'Science books', 1),
('Mathematics', 'mathematics', 'Mathematics books', 1),
('Literature', 'literature', 'Literature and essays', 1),
('Novels', 'novels', 'Fiction and novels', 1),
('School Books', 'school-books', 'School textbooks', 1),
('College Books', 'college-books', 'College textbooks', 1),
('Competitive Exam Books', 'competitive-exam-books', 'Exam preparation books', 1),
('Management', 'management', 'Management and leadership books', 1);

-- Superadmin password is admin123, stored as a hash
INSERT INTO users (name, email, mobile, password, role, status) VALUES
('Bookora Admin', 'admin@bookora.local', '9800000000', '$2y$10$v/mMbYPahVEY4T5JeMGyF.HGYlxz922QRmZSatU7Qz.Th.oZiYRFe', 'superadmin', 'active');

-- Sample records for the tables defined in example.sql.
-- Run example.sql first. These fictional records use explicit IDs so the
-- foreign-key relationships below are easy to follow.

INSERT INTO customer
    (customer_id, title, forename, surname, address1, address2, town, postcode,
     home_phone_no, mobile_no, date_of_birth)
VALUES
    (1, 'Ms', 'Amelia', 'Carter', '14 Ash Grove', NULL, 'York', 'YO1 7AA', 1904550123, 712345601, '1992-04-18'),
    (2, 'Mr', 'Oliver', 'Bennett', '28 Mill Lane', 'Flat 2', 'Leeds', 'LS1 4AB', 1135550124, 712345602, '1987-11-03'),
    (3, 'Mrs', 'Grace', 'Patel', '6 Station Road', NULL, 'Harrogate', 'HG1 2XY', 1423550125, 712345603, '1978-06-25'),
    (4, 'Mr', 'Noah', 'Williams', '91 Park Street', NULL, 'York', 'YO24 1QZ', 1904550126, 712345604, '2000-01-12'),
    (5, 'Dr', 'Isla', 'Morgan', '3 River View', 'Suite 1', 'Leeds', 'LS6 3PQ', 1135550127, 712345605, '1995-09-30');

INSERT INTO manufacturer (manu_id, manu_code, manu_name)
VALUES
    (1, 'AUD', 'Audi'),
    (2, 'FOR', 'Ford'),
    (3, 'NIS', 'Nissan'),
    (4, 'TOY', 'Toyota');

INSERT INTO model (model_id, model_code, model_name, manu_id)
VALUES
    (1, 'A3', 'A3', 1),
    (2, 'A4', 'A4', 1),
    (3, 'FIE', 'Fiesta', 2),
    (4, 'FOC', 'Focus', 2),
    (5, 'QAS', 'Qashqai', 3),
    (6, 'COR', 'Corolla', 4);

INSERT INTO car (car_id, car_reg_no, car_cost_daily, model_id)
VALUES
    (1, 'YK21ABC', 42, 1),
    (2, 'YK22DEF', 35, 2),
    (3, 'LS20GHI', 38, 3),
    (4, 'LS23JKL', 45, 4),
    (5, 'HG19MNO', 52, 5),
    (6, 'YK24PQR', 55, 6),
    (7, 'LS21STU', 40, 3),
    (8, 'HG22VWX', 48, 6);

INSERT INTO rental
    (rental_id, loan_date, return_date, car_returned, customer_id, car_id)
VALUES
    (1, '2025-01-10', '2025-01-13', TRUE, 1, 1),
    (2, '2025-02-02', '2025-02-05', TRUE, 2, 3),
    (3, '2025-02-14', '2025-02-18', TRUE, 3, 5),
    (4, '2025-03-01', '2025-03-04', TRUE, 4, 2),
    (5, '2025-03-12', '2025-03-16', TRUE, 5, 6),
    (6, '2025-04-08', '2025-04-11', TRUE, 1, 4),
    (7, '2025-05-20', NULL, FALSE, 2, 7),
    (8, '2025-05-22', NULL, FALSE, 3, 8);

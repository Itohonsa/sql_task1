CREATE TABLE IF NOT EXISTS customer(
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(10),
    forename VARCHAR(255),
    surname VARCHAR(255),
    address1 VARCHAR(255),
    address2 VARCHAR(255),
    town VARCHAR(20),
    postcode VARCHAR (8),
    home_phone_no INT,
    mobile_no INT,
    date_of_birth DATE
);

CREATE TABLE IF NOT EXISTS manufacturer(
    manu_id INT AUTO_INCREMENT PRIMARY KEY,
    manu_code TEXT,
    manu_name TEXT
);


CREATE TABLE IF NOT EXISTS model(
    model_id INT AUTO_INCREMENT PRIMARY KEY,
    model_code TEXT,
    model_name TEXT,
    manu_id INT,

    FOREIGN KEY (manu_id)
        REFERENCES manufacturer(manu_id)
);

CREATE TABLE IF NOT EXISTS car(
    car_id INT AUTO_INCREMENT PRIMARY KEY,
    car_reg_no VARCHAR(7),
    car_cost_daily INT,
    model_id INT,

    FOREIGN KEY (model_id)
        REFERENCES model(model_id)
);

CREATE TABLE IF NOT EXISTS rental(
    rental_id INT AUTO_INCREMENT PRIMARY KEY,
    loan_date DATE,
    return_date DATE,
    car_returned BOOLEAN,
    customer_id INT,
    car_id INT,

    FOREIGN KEY(customer_id)
        REFERENCES customer(customer_id),

    FOREIGN KEY(car_id)
        REFERENCES car(car_id)
);

-- DROP TABLE IF EXISTS manufacturer;
-- DROP TABLE IF EXISTS model;
-- DROP TABLE IF EXISTS customer;

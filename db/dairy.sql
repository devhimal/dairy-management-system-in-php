
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE payment (
  payment_id int(11) NOT NULL,
  product_id int(11) NOT NULL,
  supplier_id int(11) NOT NULL,
  supplier varchar(255) NOT NULL,
  amount decimal(11,2) NOT NULL,
  date date NOT NULL,
  check_by varchar(100) DEFAULT NULL,
  remarks varchar(100) DEFAULT NULL,
  bill int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO payment (payment_id, product_id, supplier_id, supplier, amount, date, check_by, remarks, bill) VALUES
(1, 1, 1, 'sushma', 1000, '2024-07-01', 'himani', 'abas', 0),
(2, 2, 2, 'subina', 1500, '2024-07-01', 'himani', 'aksa', 0),
(3, 3, 3, 'kiran', 2000, '2024-07-01', 'himani', 'owwkw', 0),
(4, 4, 1, 'ashma', 1200, '2024-07-01', 'sajani', 'kss', 0),
(5, 5, 2, 'subina', 1800, '2024-07-01', 'sajani', 'ssss', 0);

CREATE TABLE products (
  product_id int(11) NOT NULL,
  name varchar(255) NOT NULL,
  manufacture_date date NOT NULL,
  expiry_date date NOT NULL,
  rate decimal(11,2) DEFAULT NULL,
  weight decimal(11,2) DEFAULT NULL,
  cost decimal(20,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO products (product_id, name, manufacture_date, expiry_date, rate, weight, cost) VALUES
(1, 'milk', '2022-01-01', '2023-01-03', 2000, 60, 900),
(2, 'butter', '2022-02-01', '2023-02-03', 293, 70, 8000),
(3, 'cheese', '2022-03-01', '2023-03-05', 223, 80, 2000),
(4, 'ghee', '2022-04-01', '2023-04-05', 253, 90, 400),
(5, 'yogurt', '2022-05-01', '2023-05-02', 264, 100, 5000);

CREATE TABLE sales (
  id int(11) NOT NULL,
  product_id int(11) NOT NULL,
  name varchar(255) NOT NULL,
  weight decimal(11,2) NOT NULL,
  supplier varchar(255) NOT NULL,
  cost decimal(11,2) NOT NULL,
  date date NOT NULL,
  status varchar(50) NOT NULL,
  remarks text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO sales (id, product_id, name, weight, supplier, cost, date, status, remarks) VALUES
(1, 1, 'milk', 10.50, 'sushma', 10, '2024-07-01', 'Available', 'First batch of Product 1'),
(2, 2, 'butter', 5.25, 'subina', 500, '2024-07-02', 'Available', 'First batch of Product 2'),
(3, 3, 'cheese', 20.00, 'kiran', 200, '2024-07-03', 'Out of Stock', 'First batch of Product 3'),
(4, 4, 'ghee', 15.75, 'ashma', 150, '2024-07-04', 'Available', 'First batch of Product 4'),
(5, 5, 'yogurt', 7.50, 'subina', 75, '2024-07-05', 'Out of Stock', 'First batch of Product 5');

CREATE TABLE supplier (
  supplier_id int(11) NOT NULL,
  product_id int(11) NOT NULL,
  supplier_name varchar(255) NOT NULL,
  phone varchar(20) NOT NULL,
  product varchar(255) DEFAULT NULL,
  cost decimal(11,2) DEFAULT NULL,
  supply_date date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO supplier (supplier_id, product_id, supplier_name, phone, product, cost, supply_date) VALUES
(1, 1, 'sushma', '1234567890', 'milk', 500, '0000-00-00'),
(2, 2, 'subina', '9876543210', 'butter', 700, '0000-00-00'),
(3, 3, 'kiran', '5554443333', 'cheese', 900, '0000-00-00'),
(4, 4, 'ashma', '2223334444', 'ghee', 600, '0000-00-00'),
(5, 5, 'subina', '9818707364', 'yogurt', 800, '2024-07-17');

CREATE TABLE users (
  id int(11) NOT NULL,
  name varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  password varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO users (id, name, email, password) VALUES
(1, 'himani', 'himani@gmail.com', '12345'),
(2, 'sajani', 'sajani@gmail.com', '12345');

CREATE TABLE employee (
  e_id INT AUTO_INCREMENT PRIMARY KEY,
  e_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  salary DECIMAL(10, 2) NOT NULL
);

INSERT INTO employee (e_name, email, salary) VALUES
('Alice Johnson', 'alice.johnson@example.com', 60000),
('Bob Smith', 'bob.smith@example.com', 55000),
('Charlie Brown', 'charlie.brown@example.com', 5000),
('David Wilson', 'david.wilson@example.com', 6200),
('Jane Black', 'jane.black@example.com', 5900);

ALTER TABLE payment
  ADD PRIMARY KEY (payment_id),
  ADD KEY product_id (product_id),
  ADD KEY supplier_id (supplier_id);

ALTER TABLE products
  ADD PRIMARY KEY (product_id);

ALTER TABLE sales
  ADD PRIMARY KEY (id),
  ADD KEY product_id (product_id);

ALTER TABLE supplier
  ADD PRIMARY KEY (supplier_id),
  ADD KEY product_id (product_id);

ALTER TABLE users
  ADD PRIMARY KEY (id),
  ADD UNIQUE KEY email (email);

ALTER TABLE payment
  MODIFY payment_id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

ALTER TABLE products
  MODIFY product_id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

ALTER TABLE sales
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE supplier
  MODIFY supplier_id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE users
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE payment
  ADD CONSTRAINT payment_ibfk_1 FOREIGN KEY (product_id) REFERENCES products (product_id) ON DELETE CASCADE,
  ADD CONSTRAINT payment_ibfk_2 FOREIGN KEY (supplier_id) REFERENCES supplier (supplier_id);

ALTER TABLE sales
  ADD CONSTRAINT sales_ibfk_1 FOREIGN KEY (product_id) REFERENCES products (product_id) ON DELETE CASCADE;

ALTER TABLE supplier
  ADD CONSTRAINT supplier_ibfk_1 FOREIGN KEY (product_id) REFERENCES products (product_id) ON DELETE CASCADE;

COMMIT;
CREATE DATABASE IF NOT EXISTS boarding_house_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE boarding_house_db;

ALTER DATABASE boarding_house_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

DROP TABLE IF EXISTS tenant_payments;
DROP TABLE IF EXISTS tenants;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS rooms;

CREATE TABLE rooms (
    room_no INT PRIMARY KEY,
    contact VARCHAR(100),
    room VARCHAR(100),
    capacity INT NOT NULL,
    rent DECIMAL(10,2) NOT NULL,
    status VARCHAR(30) DEFAULT 'Available'
) ENGINE=InnoDB;

CREATE TABLE tenants (
    tenant_id INT PRIMARY KEY AUTO_INCREMENT,
    room_no INT NULL,
    bed_spaces INT NOT NULL DEFAULT 1,
    surname VARCHAR(100) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    middle_initial VARCHAR(10),
    gender VARCHAR(20),
    contact VARCHAR(30),
    address TEXT,
    guardian VARCHAR(150),
    CONSTRAINT fk_tenants_room
        FOREIGN KEY (room_no) REFERENCES rooms(room_no)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE tenant_payments (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    room_no INT NOT NULL,
    month VARCHAR(20) NOT NULL,
    monthly_rent DECIMAL(10,2) NOT NULL,
    amount_paid DECIMAL(10,2) DEFAULT 0,
    balance DECIMAL(10,2) DEFAULT 0,
    payment_date DATE,
    payments VARCHAR(50),
    CONSTRAINT fk_payments_tenant
        FOREIGN KEY (tenant_id) REFERENCES tenants(tenant_id)
        ON UPDATE CASCADE,
    CONSTRAINT fk_payments_room
        FOREIGN KEY (room_no) REFERENCES rooms(room_no)
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO rooms (room_no, contact, room, capacity, rent, status) VALUES
(101, '09171234567', 'Shared', 4, 5000.00, 'Available'),
(102, '09179876543', 'Shared', 4, 5000.00, 'Available'),
(103, '09171122334', 'Double', 2, 7000.00, 'Available'),
(104, '09174455667', 'Single', 1, 9000.00, 'Available');

INSERT INTO tenants (tenant_id, room_no, surname, first_name, middle_initial, gender, contact, address, guardian) VALUES
(1, 101, 'Dela Cruz', 'Juan', 'A', 'Male', '09171234567', '123 Rizal Street, Quezon City', 'Maria Dela Cruz'),
(2, 101, 'Santos', 'Pedro', 'B', 'Male', '09179876533', '456 Mabini Avenue, Makati', 'Rosa Santos'),
(3, 102, 'Garcia', 'Maria', 'C', 'Female', '09175544321', '789 Luna Street, Manila', 'Jose Garcia'),
(4, 102, 'Reyes', 'Ana', 'D', 'Female', '09170011223', '900 Bonifacio Street, Pasig', 'Lina Reyes'),
(5, 103, 'Lim', 'Kevin', 'E', 'Male', '09173334444', '321 P. Burgos Street, Pasig', 'Grace Lim'),
(6, 104, 'Torres', 'Rita', 'F', 'Female', '09176667777', '654 Mabini Street, Quezon City', 'Nena Torres');

INSERT INTO tenant_payments (payment_id, tenant_id, room_no, month, monthly_rent, amount_paid, balance, payment_date, payments) VALUES
(1, 1, 101, '2026-10', 5000.00, 2500.00, 2500.00, '2026-10-02', 'Partial'),
(2, 2, 101, '2026-10', 5000.00, 5000.00, 0.00, '2026-10-05', 'Fully Paid'),
(3, 3, 102, '2026-10', 5000.00, 5000.00, 0.00, '2026-10-06', 'Fully Paid'),
(4, 4, 102, '2026-09', 5000.00, 3000.00, 2000.00, '2026-09-12', 'Partial'),
(5, 5, 103, '2026-10', 7000.00, 3500.00, 3500.00, '2026-10-09', 'Partial'),
(6, 6, 104, '2026-10', 9000.00, 9000.00, 0.00, '2026-10-11', 'Fully Paid');

INSERT INTO admins (username, password, created_at) VALUES
('admin', '$2y$10$O5OMZvjKqpI1bpeSAj3Zq.7wDX6UEUxOZbj1qvdFJ1Zy4sSSrViFu', NOW());

CREATE VIEW room_status AS
SELECT
    r.room_no,
    r.capacity,
    COALESCE(t.occupied, 0) AS occupied,
    (r.capacity - COALESCE(t.occupied, 0)) AS available_slots,
    r.room AS room_type,
    r.rent,
    CASE
        WHEN BINARY r.status = BINARY 'Maintenance' THEN 'Maintenance'
        WHEN COALESCE(t.occupied, 0) = 0 THEN 'Available'
        WHEN COALESCE(t.occupied, 0) >= r.capacity THEN 'Full'
        ELSE 'Partially Occupied'
    END AS status
FROM rooms r
LEFT JOIN (
    SELECT room_no, SUM(bed_spaces) AS occupied
    FROM tenants
    WHERE room_no IS NOT NULL
    GROUP BY room_no
) t ON t.room_no = r.room_no;

CREATE VIEW monthly_income AS
SELECT
    tp.month,
    SUM(tp.monthly_rent) AS expected_income,
    SUM(tp.amount_paid) AS collected,
    SUM(tp.monthly_rent - tp.amount_paid) AS remaining_balance
FROM tenant_payments tp
GROUP BY tp.month
ORDER BY tp.month;

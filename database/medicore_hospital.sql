DROP DATABASE IF EXISTS medicore_hospital;
CREATE DATABASE medicore_hospital;
USE medicore_hospital;

CREATE TABLE departments (
    department_id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL UNIQUE,
    location VARCHAR(100)
);

CREATE TABLE doctors (
    doctor_id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    department_id INT,
    status ENUM('Available','Busy','Off Duty') DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(department_id)
        ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE patients (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    age INT CHECK (age >= 0),
    blood_group VARCHAR(5),
    phone VARCHAR(20),
    address VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE rooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(20) NOT NULL UNIQUE,
    room_type ENUM('General','Private','ICU','Cabin') NOT NULL,
    daily_charge DECIMAL(10,2) NOT NULL,
    availability_status ENUM('Available','Occupied','Maintenance') DEFAULT 'Available'
);

CREATE TABLE appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('Scheduled','Completed','Cancelled','Pending') DEFAULT 'Scheduled',
    notes VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE admissions (
    admission_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    room_id INT NOT NULL,
    admission_date DATE NOT NULL,
    discharge_date DATE NULL,
    admission_status ENUM('Admitted','Discharged') DEFAULT 'Admitted',
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(room_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE medicines (
    medicine_id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_name VARCHAR(100) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    reorder_level INT NOT NULL DEFAULT 20
);

CREATE TABLE bills (
    bill_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    admission_id INT NULL,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    paid_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    payment_status ENUM('Paid','Partial','Unpaid') DEFAULT 'Unpaid',
    bill_date DATE NOT NULL,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (admission_id) REFERENCES admissions(admission_id)
        ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    bill_id INT NOT NULL,
    amount_paid DECIMAL(10,2) NOT NULL,
    payment_method ENUM('Cash','Card','Bkash','Nagad','Bank Transfer') DEFAULT 'Cash',
    payment_date DATE NOT NULL,
    FOREIGN KEY (bill_id) REFERENCES bills(bill_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO departments (department_name, location) VALUES
('Cardiology', 'Level 4, Block A'),
('Neurology', 'Level 5, Block B'),
('Emergency', 'Ground Floor'),
('Pediatrics', 'Level 3, Block C'),
('General Medicine', 'Level 2, Block A');

INSERT INTO doctors (doctor_name, specialization, phone, email, department_id, status) VALUES
('Dr. Farhan Rahman', 'Cardiologist', '01711-223344', 'farhan.rahman@medicore.test', 1, 'Available'),
('Dr. Ayesha Karim', 'Neurologist', '01822-334455', 'ayesha.karim@medicore.test', 2, 'Busy'),
('Dr. Hasan Mahmud', 'Emergency Specialist', '01933-445566', 'hasan.mahmud@medicore.test', 3, 'Available'),
('Dr. Nusrat Jahan', 'Child Specialist', '01644-556677', 'nusrat.jahan@medicore.test', 4, 'Available'),
('Dr. Mehedi Islam', 'Medicine Specialist', '01555-667788', 'mehedi.islam@medicore.test', 5, 'Off Duty');

INSERT INTO patients (patient_name, gender, age, blood_group, phone, address) VALUES
('Wasim Ahmed', 'Male', 20, 'B+', '01712-345678', 'Mirpur, Dhaka'),
('Nabila Khan', 'Female', 25, 'A+', '01822-445566', 'Dhanmondi, Dhaka'),
('Sakib Hasan', 'Male', 40, 'O+', '01933-778899', 'Sylhet'),
('Mariya Islam', 'Female', 8, 'AB+', '01644-889900', 'Khulna'),
('Tanvir Hossain', 'Male', 34, 'A-', '01555-223311', 'Uttara, Dhaka');

INSERT INTO rooms (room_number, room_type, daily_charge, availability_status) VALUES
('101', 'General', 1200.00, 'Available'),
('102', 'Private', 3200.00, 'Occupied'),
('201', 'ICU', 8500.00, 'Available'),
('C-12', 'Cabin', 4500.00, 'Maintenance');

INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, notes) VALUES
(1, 1, CURDATE(), '10:30:00', 'Scheduled', 'Chest discomfort follow-up'),
(2, 2, CURDATE(), '11:00:00', 'Pending', 'Migraine consultation'),
(3, 3, CURDATE(), '12:15:00', 'Completed', 'Emergency observation'),
(4, 4, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:45:00', 'Scheduled', 'Pediatric fever'),
(5, 5, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '16:00:00', 'Cancelled', 'General checkup');

INSERT INTO admissions (patient_id, room_id, admission_date, discharge_date, admission_status) VALUES
(3, 2, DATE_SUB(CURDATE(), INTERVAL 4 DAY), NULL, 'Admitted');

INSERT INTO medicines (medicine_name, unit_price, stock_quantity, reorder_level) VALUES
('Napa 500mg', 2.00, 480, 50),
('Antacid Plus', 6.00, 34, 40),
('Amoxicillin 500mg', 14.00, 18, 30),
('Vitamin C', 8.00, 210, 50),
('Saline 1000ml', 95.00, 22, 25);

INSERT INTO bills (patient_id, admission_id, total_amount, paid_amount, payment_status, bill_date) VALUES
(1, NULL, 2500.00, 1000.00, 'Partial', CURDATE()),
(2, NULL, 1800.00, 1800.00, 'Paid', CURDATE()),
(3, 1, 18500.00, 5000.00, 'Partial', CURDATE()),
(4, NULL, 950.00, 0.00, 'Unpaid', CURDATE());

INSERT INTO payments (bill_id, amount_paid, payment_method, payment_date) VALUES
(1, 1000.00, 'Bkash', CURDATE()),
(2, 1800.00, 'Cash', CURDATE()),
(3, 5000.00, 'Card', CURDATE());

CREATE VIEW appointment_details AS
SELECT a.appointment_id, p.patient_name, d.doctor_name, dep.department_name,
       a.appointment_date, a.appointment_time, a.status, a.notes
FROM appointments a
JOIN patients p ON a.patient_id = p.patient_id
JOIN doctors d ON a.doctor_id = d.doctor_id
LEFT JOIN departments dep ON d.department_id = dep.department_id;

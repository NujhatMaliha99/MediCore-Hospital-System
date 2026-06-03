MediCore Hospital Management System
PHP + MySQL SQL Project

WHAT IS INCLUDED
1. Professional dashboard UI
2. MySQL database file
3. PHP backend connection
4. Patient CRUD: add, view, delete
5. Doctor CRUD: add, view, delete
6. Appointment booking and listing
7. Billing records
8. Reports page with SQL aggregate outputs

FILES
- database/medicore_hospital.sql = database, tables, sample data, view
- config/db.php = database connection
- index.php = dashboard
- patients.php = patient management
- doctors.php = doctor management
- appointments.php = appointment management
- billing.php = billing management
- reports.php = SQL reports
- assets/css/style.css = UI design
- assets/js/search.js = table search

DEFAULT DATABASE SETTINGS
Database name: medicore_hospital
Username: root
Password: empty
Host: localhost

HOW TO RUN
1. Install XAMPP.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Copy the project folder to C:\xampp\htdocs\MediCore-Hospital-System
4. Open http://localhost/phpmyadmin
5. Click Import.
6. Select database/medicore_hospital.sql from this project.
7. Click Go.
8. Open http://localhost/MediCore-Hospital-System/index.php

COMMON PROBLEMS
Problem: Database connection failed
Fix: Check config/db.php. Make sure database name is medicore_hospital, user is root, password is empty for default XAMPP.

Problem: Page shows PHP code instead of website
Fix: You opened file directly. Use http://localhost/MediCore-Hospital-System/index.php

Problem: Object not found
Fix: Make sure folder is inside C:\xampp\htdocs\

Problem: Import error because database exists
Fix: The SQL file drops and recreates the database. If your MySQL user does not allow DROP DATABASE, manually delete medicore_hospital from phpMyAdmin and import again.

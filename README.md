# AGAPBAYAN – Barangay Health Information and Resource Management System

A web-based community health information and resource management system for Barangay San Francisco, Santo Tomas, Batangas.

## Requirements
- PHP 8.1+
- MySQL 8+ / MariaDB 10.5+
- Apache (XAMPP is recommended)
- Internet connection for external CDN assets

## Installation (XAMPP)

1. Clone or download this repository.
2. Place the project folder inside `C:\xampp\htdocs\`.
3. Start Apache and MySQL using XAMPP.
4. Open phpMyAdmin and create a database named `agapbayan`.
5. Import `database/schema.sql`.
6. Copy `config/database.example.php` and rename the copy to `database.php` inside the `config` folder.
7. Update the database credentials in `config/database.php`.
8. Open the application:

   `http://localhost/AGAPBAYAN-SAD/`

## Demo Login

- Email: `admin@agapbayan.local`
- Password: `password`

**Important:** Change the default administrator password immediately after installation.

## Included Features

- Admin and staff dashboard
- Health reports management
- Community health mapping
- Inventory management
- Health services management
- Announcements management
- User management
- Guest access for public health information
- MySQL database and sample records

## Important Notes

- Sample records and map coordinates are fictional demonstration data.
- Guest access is read-only and displays public information.
- Private resident and health-related records must only be accessible to authorized personnel.
- This system is not intended to diagnose, prescribe, or replace professional medical advice.
- Before actual deployment, implement appropriate security measures, privacy safeguards, backups, and access controls.
- Comply with the Data Privacy Act of 2012 and applicable DOH/LGU requirements.
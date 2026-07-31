# Metro Healthcare System

An advanced, secure, and user-friendly Hospital Management System designed using MySQL, PHP, and Bootstrap to streamline patient registration, appointment scheduling, and administrative operations.

## 🚀 Key Features

* **Patient Portal:** Secure registration, profile management, appointment booking, and history tracking.
* **Doctor Portal:** Dedicated clinical dashboard for managing appointments and patient records.
* **Admin Panel:** Centralized oversight tools for monitoring hospital staff, patient statistics, and system queries.
* **Responsive Layout:** Modern, clean user interface optimized for all desktop and mobile viewports.

## 📋 Future Roadmap & Enhancements

1. **Appointment Approval:** Ability for doctors to accept or acknowledge patient appointments.
2. **Duplicate Email Prevention:** Validation check to block registration using an already registered email ID.
3. **Password Security:** Implementation of password hashing and secure administrative masking.
4. **Data Pagination:** Pagination integration across all major data tables and list views.
5. **Billing Deduplication:** Bug fixes for duplicate records in patient billing and payment receipts.
6. **Detailed Prescriptions:** Extension of prescription fields for comprehensive medical notes.
7. **Enhanced Financial Records:** Addition of exact payment dates, amounts, and transaction metadata.
8. **Data Export Tools:** Administrative functionality to export database records directly to spreadsheets.

## 🛠️ System Prerequisites

1. Local web server environment (e.g., XAMPP)
2. Source code editor (VS Code, Sublime Text, etc.)
3. Modern web browser with latest updates

## 💻 Languages and Technologies Used

1. HTML5 / CSS3
2. JavaScript (for dynamic content handling)
3. Bootstrap framework
4. Apache HTTP Server (via XAMPP)
5. PHP
6. MySQL (Relational Database Management System)
7. TCPDF (for PDF generation)

## 🚀 Steps to Run the Project Locally

1. Download and install XAMPP on your local machine.
2. Clone or download this project repository.
3. Extract the project files and move them into the `htdocs` directory of your XAMPP installation.
4. Start **Apache** and **MySQL** services from your XAMPP Control Panel.
5. Open your web browser and navigate to `http://localhost/phpmyadmin`.
6. Create a new database named **`myhmdb`**.
7. Select the new database, go to the **Import** tab, upload your database SQL file, and execute.
8. Open a new tab in your browser and navigate to your project URL (e.g., `http://localhost/hms/index.php`).
9. Access the application successfully!

---

## 🧭 Getting Into the Project

The Metro Healthcare System features an integrated landing page where patients, doctors, and administrators can securely authenticate into their respective portals.

### Patient Module:
Allows users to create accounts, submit personal details, book appointments with preferred doctors, and review past appointment logs with status flags and fees.

### Doctor Module:
Provides clinicians with a secure login to review scheduled patient appointments, check consultation times, and manage patient care data efficiently.

### Admin Module:
Acts as the central management hub (`username`: `admin`, `password`: `admin123`). Allows administrators to view all registered patients and doctors, oversee appointments, review contact queries, and onboard new medical staff.

---

## 🔄 Recent Updates

* **Appointment Cancellations:** Enabled patients and doctors to manage and cancel scheduled visits dynamically with updated status badges.
* **Staff Management:** Provided administrators with full controls to manage and remove practitioner accounts securely.
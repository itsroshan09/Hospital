# Hospital Management System

A PHP appointment and patient-record prototype by Roshan Patil. Visitors request an appointment by branch and doctor. Staff view requests and maintain patient records.

## How it works

| Source | Responsibility |
| --- | --- |
| [appointment.php](appointment.php) | Updates the doctor selector when the chosen branch changes. |
| [process_appointment.php](process_appointment.php) | Inserts the submitted details into `appointments`. |
| [appointmentdetails.php](appointmentdetails.php) | Provides the appointment review page. |
| [process_add_patient.php](process_add_patient.php) | Handles patient creation separately from booking. |

## Local setup

1. Use PHP with MySQLi and an isolated MySQL database named `hms`.
2. Review [sql/08-03-2024.sql](sql/08-03-2024.sql) and import its table definitions into the empty database. Skip bundled account and personal records.
3. Set local connection details in `db.php`. Keep credentials out of commits.
4. From the project root run `php -S 127.0.0.1:8000` and open [index.php](http://127.0.0.1:8000/index.php).

## Walkthrough

Use a fictitious patient, change the branch and check the doctor options. Submit the form and verify the new row in `appointments`. This demonstrates request capture only. Never enter real patient data.

## Demo scope

Use synthetic data and keep the server on localhost. Review authentication, input handling and access to database exports before hosting this project.

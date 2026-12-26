# Hospital Management System

A PHP appointment and patient-record prototype by Roshan Patil. Visitors request an appointment by branch and doctor. Staff view requests and maintain patient records.

**PHP · MySQL · MySQLi**

## Why I built this

I wanted to model the difference between asking for a consultation and creating a patient record. These actions involve overlapping information but happen at different times and are handled by different users.

## How it works

| Source | Responsibility |
| --- | --- |
| [appointment.php](appointment.php) | Updates the doctor selector when the chosen branch changes. |
| [process_appointment.php](process_appointment.php) | Inserts the submitted details into `appointments`. |
| [appointmentdetails.php](appointmentdetails.php) | Provides the appointment review page. |
| [process_add_patient.php](process_add_patient.php) | Handles patient creation separately from booking. |

## Design decisions and trade-offs

The appointment page uses JavaScript to populate a doctor selector from the chosen branch. PHP receives the submitted values and inserts them into `appointments`. The patient form follows a separate handler that writes to `patients`, including admission and discharge fields.

The appointment insert captures the branch and selected doctor. It does not reserve a time slot. A request can therefore be stored even though the application has not established appointment availability.

## Reading the handlers

Compare [appointment submission](process_appointment.php) and [patient creation](process_add_patient.php). The first stores a request and the second records a separate administrative action. A matching name alone is insufficient to link the two safely.

## Local setup

### 1. Get the source

```sh
git clone https://github.com/itsroshan09/Hospital.git
cd Hospital
```

### 2. Prepare the database

1. Use PHP with MySQLi and an isolated MySQL database named `hms`.
2. Review [sql/08-03-2024.sql](sql/08-03-2024.sql) and import its table definitions into the empty database. Skip bundled account and personal records.
3. Set local connection details in `db.php`. Keep credentials out of commits.

In a local MySQL session with database creation privileges, create a fresh schema. Save only the reviewed table and index definitions to a separate file outside the web root. Replace the example path below with that file.

```sql
CREATE DATABASE hms CHARACTER SET utf8mb4;
USE hms;
SOURCE C:/demo/schema-only.sql
SHOW TABLES;
```

The SQL file defines `appointments`, `patients`, `admin` and `messages`. Confirm the local connection targets `hms`. Begin with the public appointment form even if an administrative test account has not been provisioned.

### 3. Serve the application

Run `php -m` to check that `mysqli` is enabled in the CLI runtime. From the project root run `php -S 127.0.0.1:8000` and open [index.php](http://127.0.0.1:8000/index.php). Stop the local server with Ctrl+C when you finish.

## Walkthrough

Use a fictitious patient, change the branch and check the doctor options. Submit the form and verify the new row in `appointments`. This demonstrates request capture only. Never enter real patient data.

## What to verify

These are manual checks for a local build.

| Scenario | What to inspect |
| --- | --- |
| Switch from cardiology to pediatrics | Verify that the doctor options refresh and no stale selection is submitted. |
| Submit one fictional request | Inspect the branch and selected doctor in `appointments`. |
| Create a separate patient entry | Check that admission information is stored in `patients` and was not required to request a consultation. |

## What I would improve next

Introduce doctor IDs, appointment slots and a uniqueness rule to prevent double booking. Validate the branch and doctor relationship on the server and limit access to patient records by role.

## Demo scope

Use synthetic data and keep the server on localhost. Review authentication, input handling and access to database exports before hosting this project.

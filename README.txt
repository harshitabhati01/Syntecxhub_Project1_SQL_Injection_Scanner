# SQL Injection Scanner

## Project Overview

This project demonstrates the detection of SQL Injection vulnerabilities in a web application. A vulnerable login page was created using PHP and MySQL, and a Python-based scanner was developed to automatically test SQL Injection payloads and identify vulnerabilities.

## Objectives

* Probe web inputs for common SQL Injection patterns.
* Send crafted requests to detect vulnerability indicators.
* Generate a report of successful detections.
* Implement basic concurrency and rate limiting.
* Test only on permitted local targets.

## Technologies Used

* Python
* PHP
* MySQL (MariaDB)
* XAMPP
* Requests Library
* Threading Module

## Project Structure

* login.php – Vulnerable login page.
* scanner.py – SQL Injection scanner.
* report.txt – Scan results and findings.
* README.md – Project documentation.

## Database Setup

Database Name:
vulnerable_db

Table Name:
users

Sample Record:

* Username: admin
* Password: admin123

## Vulnerability

The login page intentionally uses an unsafe SQL query:

SELECT * FROM users WHERE username='$username' AND password='$password'

This allows SQL Injection payloads to bypass authentication.

## Sample Payloads Tested

* admin' OR '1'='1
* ' OR '1'='1
* admin' --
* ' OR 1=1 --

## Scanner Features

* Automated SQL Injection testing.
* Multiple payload support.
* Vulnerability detection.
* Report generation.
* Basic concurrency using threads.
* Basic rate limiting using sleep intervals.

## Output

When a vulnerable payload is detected, the scanner displays:

[+] Vulnerability Detected with payload: admin' --

The result is also saved to report.txt.

## Ethical Considerations

This project was tested only on a locally hosted application created for educational purposes. No unauthorized systems or third-party websites were scanned.

## Conclusion

The scanner successfully detects SQL Injection vulnerabilities in the target application and generates a report of findings. This project demonstrates the importance of secure input handling and parameterized queries in web applications.

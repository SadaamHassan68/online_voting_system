# Professional Thesis Analysis & System Explanation (PHP Version)

## 1. System Overview

The **Online Voting System for Jazeera University** is a PHP/MySQL-based web application designed to automate student elections. It provides a secure, transparent, and efficient way for students to vote online while reducing errors and manual workload.

### User Roles
*   **Admin**: Manages elections, candidates, and monitors results.
*   **Candidate**: Registers for elections and views personal election status.
*   **Voter**: Casts votes securely.

## 2. System Architecture (PHP-Focused)

### Components
*   **Frontend (Client-Side)**: HTML/CSS/JS + Bootstrap for responsive design. Displays forms, dashboards, voting interfaces, and results.
*   **Backend (Server-Side PHP)**: PHP scripts handle authentication, voting logic, result computation, and session management. Implements role-based access control and data validation.
*   **Database (MySQL)**: Stores users, elections, candidates, votes, and logs. Interacts with PHP via PDO for secure queries.

**Architecture Diagram**:
`[Browser (HTML/JS)] <--> [PHP Server Scripts] <--> [MySQL Database]`

## 3. System Workflow

1.  **Login**: PHP script validates username/password against the database. Session is created for authenticated users.
2.  **Role Detection**: PHP checks user role (admin, candidate, voter) and redirects to role-specific dashboard.
3.  **Admin Operations**:
    *   Create elections (INSERT to elections table).
    *   Add candidates (INSERT to candidates table).
    *   View reports and audit logs.
4.  **Candidate Operations**:
    *   Register for elections (INSERT into candidates table).
    *   Update personal info (UPDATE queries).
5.  **Voting**:
    *   Voter selects candidate.
    *   PHP validates vote (SELECT to ensure no duplicate).
    *   Vote stored in votes table (INSERT).
6.  **Result Compilation**: PHP aggregates votes using SQL queries (`SELECT COUNT(*) GROUP BY candidate_id`). Results displayed in dashboard.
7.  **Audit Trail**: All actions logged via PHP scripts into `audit_logs` table.

## 4. PHP-Based Modules and Functionality

| Module | PHP Functionality |
| :--- | :--- |
| **Authentication** | `login.php` verifies credentials; `session_start()` manages sessions; role checks. |
| **Election Management** | `ElectionController` handles create/read/update/delete (CRUD) operations with SQL queries. |
| **Candidate Management** | `CandidateController` manages candidate CRUD; profile updates handled with UPDATE. |
| **Voting** | `VoteController` validates vote, inserts into database, ensures one-vote-per-user logic. |
| **Results** | `ReportController` runs SQL aggregation queries to compute vote counts per candidate. |
| **Reporting** | Generates statistics; uses SQL joins for comprehensive views. |
| **Audit Trail** | Logs for every action into `audit_logs` table. |
## 5. Security Measures (PHP Implementation)
*   **Passwords**: Hashed with `password_hash()` and verified with `password_verify()`.
*   **SQL Injection**: Prevention via prepared statements (PDO).
*   **Session Security**: Session handling with `session_start()` and `session_regenerate_id()`.
*   **Access Control**: Role-based access enforced with PHP conditionals and Middleware.
*   **Audit**: Audit logs capture all sensitive operations.

## 6. Key Features
*   **Secure Login**: With hashed passwords.
*   **Role-Based Dashboards**: For Admin, Candidate, Voter.
*   **Election CRUD**: Full management with PHP backend.
*   **Candidate Management**: Registration and profile management.
*   **Integrity**: One-vote-per-user enforcement.
*   **Real-Time Results**: Counting using PHP + SQL.
*   **Audit Trail**: For all actions.

## 7. Installation & Setup
1.  **Deploy Code**: Copy files to `c:\xampp\htdocs\voting`.
2.  **Database**: Import `sql/database_structure.sql` into a database named `voting_system`.
3.  **Config**: Check `config/database.php`.
4.  **Seed Admin**: Run `php seed.php` (User: `admin`, Pass: `admin123`).
5.  **Run**: Access `http://localhost/voting/public/login.php`.

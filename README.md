# VoteSecure - Online Voting System

![VoteSecure Dashboard](./public/screenshots/admin_dashboard.png)

VoteSecure is a modern, secure, and efficient online voting system designed to automate student elections. It ensures a transparent voting process with role-based access for admins, candidates, and voters.

## 🚀 Key Features

*   **Role-Based Access Control**:
    *   **Admin**: Manage elections, candidates, departments, and view real-time analytics.
    *   **Candidate**: Register for elections and track campaign status.
    *   **Voter**: Cast votes securely and view election results.
*   **Real-Time Analytics**: Monitor voter turnout, participation rates, and election progress instantly.
*   **Secure Implementation**: Built with PHP and MySQL using prepared statements to prevent SQL injection and password hashing for security.
*   **Responsive Design**: A user-friendly interface that works seamlessly across desktop and mobile devices.
*   **Audit Logging**: comprehensive logs for all critical system actions to ensure accountability.

## 🛠️ Installation & Setup

1.  **Clone/Download**: Extract the project files to your web server's root directory (e.g., `c:\xampp\htdocs\voting`).
2.  **Database Setup**:
    *   Create a MySQL database named `voting_system`.
    *   Import the `sql/database_structure.sql` file into your database.
3.  **Configuration**:
    *   Verify database credentials in `config/database.php`.
4.  **Seed Data**:
    *   Run `php seed.php` to create the default admin account.
    *   **Default Admin Credentials**:
        *   Username: `admin`
        *   Password: `admin123`
5.  **Run the Application**:
    *   Navigate to `http://localhost/voting/public/login.php` in your browser.

## 📄 Documentation

For a detailed technical explanation of the system architecture and thesis-style analysis, please refer to the [System Explanation](docs/THESIS_EXPLANATION.md).

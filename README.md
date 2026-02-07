# Bank Teller System

A comprehensive web-based Bank Teller System built with PHP, HTML, CSS, and MySQL.

## Features
- **User Authentication & Roles**: Admin, Supervisor, and Teller roles.
- **Customer Management**: Register and view customer profiles.
- **Account Management**: Open Savings, Current, or Time Deposit accounts.
- **Transactions**: Cash Deposit, Withdrawal, and Internal Fund Transfers.
- **Reports**: Daily transaction summaries and full history.
- **Security**: Password encryption, account locking, and full audit trail.
- **Cash Management**: Real-time tracking of teller cash-in-hand.

## Installation Instructions (XAMPP)

1. **Copy Files**:
   - Copy the `bank_teller_system` folder to your XAMPP `htdocs` directory (usually `C:\xampp\htdocs\`).

2. **Database Setup**:
   - Open XAMPP Control Panel and start **Apache** and **MySQL**.
   - Go to `http://localhost/phpmyadmin/`.
   - Create a new database named `bank_teller_db`.
   - Import the SQL schema from `sql/schema.sql` located in the project folder.

3. **Configuration**:
   - Open `config/db.php` and ensure the database credentials match your XAMPP setup (default is `root` with no password).

4. **Access the System**:
   - Open your browser and go to `http://localhost/bank_teller_system/`.

## Default Credentials
- **Username**: `admin`
- **Password**: `admin123`

## Project Structure
- `assets/`: CSS and JS files.
- `config/`: Database connection settings.
- `includes/`: Reusable components (header, footer, functions).
- `modules/`: Specific logic for different modules.
- `sql/`: Database schema files.

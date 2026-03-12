# Project Slip

**Abstract**
Project "Slip" is a rapidly deployable, minimalistic file transfer web application intended for college lab environments. "Slip" aims to bypass the friction of complex logins when a student needs to transfer code files, documents, or binaries swiftly from a local lab computer securely to an external recipient via email.

## New Machine Setup (College Lab Environment)

### Prerequisites
- PHP 7.4+
- MySQL Server (XAMPP/WAMP recommended)

### Step 1: Database Setup
The `transfer.php` file will automatically attempt to create the `slip_db` database and `transfers` table upon the first file transfer attempt. You do not need to manually import SQL unless you prefer to use the provided `setup.sql` in phpMyAdmin.

### Step 2: PHPMailer Configuration
PHPMailer is already included in the project folder to guarantee it runs out-of-the-box without Composer.
To enable email delivery:
1. Open `transfer.php`.
2. Locate the SMTP credentials section (`$mail->Username` and `$mail->Password`).
3. Update them with a valid Gmail/Outlook address and its respective App Password.

### Step 3: Run the Server
If using XAMPP/WAMP, place the project folder in `htdocs` or `www` and visit `http://localhost/Cloud%20Transfer%20PHP/`.
Alternatively, start the PHP built-in server:
```bash
php -S localhost:8000
```
Then visit `http://localhost:8000`.

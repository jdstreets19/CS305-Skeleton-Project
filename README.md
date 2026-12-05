# CS305 / CIT332: Software Engineering
## Task 12 - Skeleton Project
### Secure Login System with a Functional Dashboard using XAMPP

**Name:** Joshua Streets  
**Student ID:** 903017746

---

## Project Description

A simple web application built with HTML/CSS, PHP, and MySQL using XAMPP.
Users log in with a username and password. Passwords are stored as hashes
using `password_hash()` and checked with `password_verify()`. After a successful
login, the user is taken to a dashboard that is protected by a PHP session.

## Files

| File | Description |
|---|---|
| `login.php` | Login form, authentication, and error message |
| `dashboard.php` | Protected page showing "Welcome, [username]!" and a Logout link |
| `logout.php` | Destroys the session and redirects to `login.php` |
| `README.md` | This file |
| Demo video | Short demonstration of the project |

---

## Setup Instructions

1. Install XAMPP and open the XAMPP Control Panel.
2. Start the **Apache** and **MySQL** modules.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Create a new database named `user_auth`.
5. Inside `user_auth`, create a table named `users` with the following columns:
   - `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
   - `username` (VARCHAR(50), UNIQUE)
   - `password_hash` (VARCHAR(255))
6. Generate a password hash. Create a temporary file `hash.php` in `C:\xampp\htdocs\` containing this code:

   ```php
   <?php echo password_hash("your_password", PASSWORD_DEFAULT); ?>
   ```

   Visit `http://localhost/hash.php`, copy the hash, then delete `hash.php`.

7. Insert the test user, replacing the hash with the one you copied:

   ```sql
   INSERT INTO users (username, password_hash)
   VALUES ('students', 'PASTE_YOUR_HASH_HERE');
   ```

8. Copy the `login_project` folder into `C:\xampp\htdocs\`.
9. Open `http://localhost/login_project/login.php` in your browser.

> **Note:** The database connection in `login.php` uses the XAMPP defaults
> (host: `localhost`, user: `root`, no password, database: `user_auth`).

---

## Test Credentials

- **Username:** `students`
- **Password:** `password`

---

## How to Test

1. Enter a wrong password. An "Invalid username or password." error appears.
2. Enter the correct credentials. You are redirected to the dashboard.
3. Open `dashboard.php` without logging in. You are redirected to the login page.
4. Click **Logout**. The session is destroyed and you return to the login page.

---

## Reflection

This project taught me how the front end, PHP, and a MySQL database work
together in a login system. The first challenge was SQL syntax. I got a
syntax error when I inserted my test user because I put single quotes
around the table and column names, and I learned that single quotes are
only for text values while names use backticks or no quotes. I also
learned how to use a temporary `hash.php` file to run `password_hash()` and
get a hashed password to store in the database, instead of saving the
plain text password, and then delete the file afterward for security.
Finally, I learned that using `header("Location: ...")` with `session_start()`
and a check on `$_SESSION['username']` lets the dashboard send anyone who
is not logged in back to the login page if they try to access the dashboard
without logging in.

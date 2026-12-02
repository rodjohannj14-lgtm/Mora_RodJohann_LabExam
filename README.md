# Cafe ni Rod: Login & Registration System

Cafe ni Rod is a coffee-shop themed Login and Registration System made for my laboratory examination in CS15 - Programming Languages. The interface was designed in Figma and implemented using PHP, HTML, CSS and JavaScript. Users can create an account, log in, and reach a protected dashboard. The forms check for required fields, valid email format, password strength, and matching passwords, and show clear error and success messages. Passwords are hashed before they are stored.

**Figma design:** https://www.figma.com/design/E4O8OWurEAcM38qk0UTVKN/Lab-Exam-Design?node-id=0-1&t=CYfZ0fiFfZnA8pKc-1



PHP 8.1+ · SQLite (auto-created) · HTML/CSS/JS

## Run it
1. Copy the `cafe-ni-rod` folder into `htdocs` (XAMPP) or run `php -S localhost:8000` inside it.
2. Open `http://localhost/cafe-ni-rod/` (or `http://localhost:8000`).
3. Make sure `pdo_sqlite` is enabled in php.ini (it is by default in XAMPP).

## Pages
| File | Purpose |
|---|---|
| index.php | Login |
| register.php | Registration |
| dashboard.php | Protected page shown after login |
| logout.php | Ends the session |

## Validation
- Required fields, email format (`filter_var`), password rules (8+ chars, upper + lower + number), password confirmation
- Duplicate email check
- Passwords hashed with `password_hash`, checked with `password_verify`
- Prepared statements, output escaping (`htmlspecialchars`), CSRF token, session ID regenerated on login
- JavaScript gives instant feedback; PHP always re-validates

## Design
- Login Page
<img width="1440" height="900" alt="Login Page" src="https://github.com/user-attachments/assets/fae01e45-0e46-43ad-9771-65c70c0aeb1d" />

- Registration Page
<img width="1440" height="924" alt="Registration Page" src="https://github.com/user-attachments/assets/6d09bfe4-e0a5-402b-8500-655c3165513f" />

## Demo
https://github.com/user-attachments/assets/ddcbd046-eb51-4488-862d-cbf3b6bee35c



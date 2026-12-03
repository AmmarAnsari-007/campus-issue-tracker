# Campus Issue Tracker (PHP + MySQL)

A responsive campus issue reporting website with student and administrator roles.

## Features
- Register and log in securely (passwords use PHP `password_hash`).
- Students can report issues, browse issue cards, view issue details and vote/unvote.
- Each student can have only one vote per issue.
- Admins can change an issue's status to **Open**, **In Progress** or **Resolved**.
- Status controls are hidden from students and protected again on the server.
- Uses PDO prepared statements, output escaping and CSRF tokens.

## Requirements
- PHP 8.1+ with `pdo_mysql` and `mbstring` extensions
- MySQL 5.7+ / MariaDB
- Apache (XAMPP is suitable)

## Setup with XAMPP
1. Install and open XAMPP. Start **Apache** and **MySQL**.
2. Copy the `campus_issue_tracker` folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin`.
4. Choose **Import**, select this project's `schema.sql`, and run the import.
5. Open `config.php`. The default XAMPP settings are `root` with an empty password. Change `$user` and `$pass` if your MySQL setup differs.
6. Visit `http://localhost/campus_issue_tracker/`.
7. Create a normal account using **Create account**.

## Make an administrator
New registrations always receive the `student` role. To grant admin access safely:
1. Register the account normally.
2. In phpMyAdmin, select the `campus_issue_tracker` database and open the SQL tab.
3. Run the following query with the email address you registered:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
```

4. Log out and log back in. The Admin label and status update controls will appear on issue detail pages.

Do not expose public admin registration. Only grant admin access to trusted campus staff.

## Main files
- `index.php` — issue list
- `issue.php` — issue details and role-based controls
- `create_issue.php` — report a new issue
- `vote.php` — add/remove a vote
- `update_status.php` — admin-only status update endpoint
- `login.php`, `register.php`, `logout.php` — account handling
- `schema.sql` — database structure

## Notes before deployment
This is a learning/project starter intended for local development. Before putting it on a public server, use HTTPS, set secure session-cookie settings, configure database credentials outside the web root, enable production error logging, add rate limiting and backups, and review your institution's privacy requirements.

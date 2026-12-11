# Tutorial 4 - Exercises 4 and 5

Advanced Web Programming - ISIL L3 - 2026/2027

## Files
- `login.php` : login form (username, password), sends the data with POST to `check_login.php`
- `check_login.php` : Exercise 4, checks the user in `user_account` with `password_verify()`, starts the session, redirects by role
- `professor_session.php` : Exercise 5, only an authenticated professor can open it
- `student.php`, `professor.php`, `admin.php` : simple pages used as redirect targets

## Run
1. Run `init.php` (Exercise 1) to create the `attendance` database and the `user_account` table.
2. Create accounts with `signup.php` (Exercise 2). The role values are `student`, `prof` and `admin`.
3. Put the folder in `htdocs` (XAMPP) and open `http://localhost/<folder>/login.php`.

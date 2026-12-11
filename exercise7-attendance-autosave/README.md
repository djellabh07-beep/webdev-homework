# Tutorial 3 - Exercise 7

Advanced Web Programming - ISIL L3 - 2026/2027

## AJAX use case: saving attendance without a Save button

When the professor ticks or unticks "Present" or "Participated", the change is sent to the server with AJAX and saved
in the database. The page is not reloaded.

What it brings the user:
- the attendance is not lost if the page is refreshed or closed
- no Save button and no page reload (the search and sort state stays as it is)
- a message tells the professor if the change was saved or not

## Files
- `index.html` : the session page
- `js/autosave.js` : jQuery code (event + AJAX request)
- `save_attendance.php` : receives the data and saves it in MySQL
- `attendance.sql` : the `attendance` table

## Run
1. Create a database named `school` and import `attendance.sql` in phpMyAdmin.
2. Put the folder in the `htdocs` folder of XAMPP and open `index.html` through `http://localhost/`.

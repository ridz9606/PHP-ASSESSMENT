CORE PHP ASSESSMENT - Feedback Project
-------------------------------------
Files included:
- index.php          : Feedback form (includes simple math captcha)
- save_feedback.php  : Handles form submission and saves to MySQL using prepared statements
- display_feedback.php : Lists all feedback with star ratings
- db_config.php      : Database connection helper (edit credentials as needed)
- style.css          : Pastel white theme styles
- database.sql       : SQL script to create database + table
- README.txt         : This file

Setup instructions:
1. Place these files into a folder inside your PHP web server (e.g., htdocs or www).
2. Edit db_config.php with your DB credentials (host, user, pass).
3. Run the SQL in database.sql (via phpMyAdmin or mysql CLI) to create the database and table.
   Example using mysql CLI:
     mysql -u root -p < database.sql
4. Open index.php in your browser and submit feedback.
5. display_feedback.php shows saved feedback (and renders rating as stars).

Notes on spam prevention included:
- A simple math captcha (server-checked) is implemented to reduce bot spam.
- Use additional measures for production: rate-limiting, reCAPTCHA v2/ v3, honeypot fields, input throttling,
  server-side bot detection, and moderation queue.

Security notes:
- Prepared statements are used for insertion to prevent SQL injection.
- Always run over HTTPS in production.

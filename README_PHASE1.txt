INVENSTOCK - PHASE 1 SETUP
==========================

REQUIREMENTS
- XAMPP with Apache, MySQL, and PHP
- A web browser
- Windows path used in this guide: C:\xampp\htdocs\invenstock

INSTALL
1. Copy the entire "invenstock" folder into C:\xampp\htdocs\
2. Open XAMPP Control Panel.
3. Start Apache and MySQL.
4. Open http://localhost/phpmyadmin/
5. Select Import.
6. Choose database/invenstock_db.sql from this project folder.
7. Click Import / Go and wait for the success message.
8. Open http://localhost/invenstock/test_connection.php

EXPECTED RESULT
"InvenStock - Database connection successful!"

DEFAULT XAMPP DATABASE SETTINGS
Host: localhost
Username: root
Password: (empty)
Database: invenstock_db
Port: 3306

If you changed your MySQL username, password, or port, edit config/database.php.

TROUBLESHOOTING
- Apache won't start: another application may be using port 80/443.
- MySQL won't start: another MySQL service may be using port 3306.
- Unknown database: import database/invenstock_db.sql in phpMyAdmin.
- Access denied: check the username/password in config/database.php.
- Connection refused: confirm MySQL is running in XAMPP.

SECURITY NOTE
This is a local-development configuration. Do not expose this project publicly
with the default XAMPP root account. Before deployment, create a restricted
database user, set a strong password, and disable public error output.

NEXT PHASE
After the connection test succeeds, we will build the dashboard layout.

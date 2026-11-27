SMART VISITOR PHOTO WALL
========================

REQUIREMENTS
------------
- XAMPP (Apache + MySQL)
- PHP with PDO MySQL, Fileinfo and GD/image functions enabled
- Modern browser
- Internet connection for Bootstrap CDN and Google Fonts (the PHP application itself runs locally)

INSTALLATION
------------
1. Extract the smart-visitor-photo-wall folder into:
   C:\xampp\htdocs\
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Import database/smart_visitor_photo_wall.sql using a MySQL account with permission to create databases/users.
   The SQL creates database smart_visitor_photo_wall and MySQL account:
   username: student
   password: student
   host: localhost
5. Open the application:
   http://localhost/smart-visitor-photo-wall/register.php
6. Create the single administrator account:
   http://localhost/smart-visitor-photo-wall/setup-admin.php
   Enter the admin email and a strong password (minimum 8 characters).
   Setup locks itself after the first admin is created.
7. Admin login:
   http://localhost/smart-visitor-photo-wall/admin-login.php
8. Public welcome page:
   http://localhost/smart-visitor-photo-wall/index.php
9. TV / computer slideshow:
   http://localhost/smart-visitor-photo-wall/slideshow.php

DATABASE CREDENTIALS
--------------------
Database: smart_visitor_photo_wall
Username: student
Password: student
Host: localhost

VISITOR FLOW
------------
- Visitors use register.php to enter their email and upload one or more images.
- Returning visitors using the same email are associated with their existing visitor record.
- Valid file types: JPG, JPEG, PNG, WEBP.
- Maximum file size: 5 MB per image.
- Maximum files per submission: 20.
- Visitor consent is required.
- Every new photo is saved with status "pending".
- Only approved photos appear in slideshow.php.

ADMIN FEATURES
--------------
- Dashboard visitor/photo statistics.
- Visitor list and upload counts.
- Photo review: approve, reject or delete.
- Slideshow duration (default 5 seconds) and enable/disable.
- View and process photo removal requests.
- Admin account uses password_hash/password_verify.
- Admin access is protected by PHP sessions and CSRF tokens on forms.

IMPORTANT NOTES
---------------
- Uploaded images are stored in the uploads/ folder; the database stores metadata and paths.
- Keep uploads/ writable by Apache/PHP.
- For an event/public deployment, use HTTPS, a strong database password, a strong admin password,
  server-side backups, and appropriate privacy/consent wording.
- Email entry identifies an existing visitor profile but does not prove ownership of that email.
  Email verification is not included in this local first version.
- The slideshow checks for newly approved photos every 10 seconds. Each photo is displayed for
  the configured duration (default 5 seconds).
- The visitor must be given their Photo ID by the event team/admin to submit a removal request.
- If PHP upload limits are lower than 5 MB, increase upload_max_filesize and post_max_size
  in php.ini (for example upload_max_filesize=8M and post_max_size=64M), then restart Apache.
- Do not expose phpMyAdmin or use the sample database credentials on a public production server.

TROUBLESHOOTING
---------------
- Database connection error: ensure MySQL is running, import the SQL, and verify config/database.php.
- Upload error: ensure uploads/ is writable and check PHP upload_max_filesize/post_max_size.
- Slideshow blank: approve at least one photo in Admin > Photo moderation.
- Admin login unavailable: visit setup-admin.php once to create the first admin account.

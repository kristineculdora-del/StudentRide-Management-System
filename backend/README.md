# StudentRide — XAMPP + PHP + MySQL

Ito ang backend-connected package ng StudentRide. Pinanatili ang kasalukuyang HTML/CSS design; PHP API at MySQL ang nagha-handle ng admin login at data.

## 1) Requirements
- XAMPP (Apache + MySQL/MariaDB)
- PHP 8.1 pataas; siguraduhing enabled ang `pdo_mysql`
- Browser (Chrome/Edge/Firefox)

## 2) Ilagay sa XAMPP
1. I-extract ang buong `StudentRide_Front-End` folder sa `C:\xampp\htdocs\`.
2. Dapat ganito ang path: `C:\xampp\htdocs\StudentRide_Front-End\index.html`.
3. Buksan ang XAMPP Control Panel at i-Start ang **Apache** at **MySQL**.

## 3) Gumawa ng database
1. Buksan ang `http://localhost/phpmyadmin`.
2. Piliin ang **Import**.
3. Piliin ang `backend/database/schema.sql` mula sa extracted project.
4. I-click ang **Import** / **Go**. Gagawa ito ng `studentride` database at mga kinakailangang tables.

## 4) I-configure ang database connection
1. Kopyahin ang `backend/config/config.example.php`.
2. I-paste sa parehong folder at pangalanang `config.php`.
3. Default XAMPP settings ay:
   - host: `127.0.0.1`
   - port: `3306`
   - database: `studentride`
   - username: `root`
   - password: blank (karaniwang default ng local XAMPP)
4. Kung may MySQL password ka, ilagay iyon sa `config.php`. Huwag i-upload o i-share ang `config.php` publicly.

## 5) Gumawa ng unang administrator
Buksan ang Command Prompt at patakbuhin:

```bat
cd C:\xampp\htdocs\StudentRide_Front-End
C:\xampp\php\php.exe backend\bin\create-admin.php "Your Name" admin@example.com "YourStrongPassword123!"
```

Gumamit ng sariling pangalan, email, at password na hindi bababa sa 10 characters. Hindi naka-enable ang public admin self-registration para hindi basta makagawa ng admin account ang sinumang bisita.

## 6) Buksan ang website
- Front page: `http://localhost/StudentRide_Front-End/`
- Admin login: `http://localhost/StudentRide_Front-End/admin-login.php`
- Admin dashboard: `http://localhost/StudentRide_Front-End/admin-dashboard.php` (kailangan munang mag-login)

## PHP administrator pages
All administrator screens now use `.php` files. Operational admin pages include a server-side session guard before any HTML is sent. If there is no active admin session, the browser is redirected to `admin-login.php`. The visual HTML/CSS markup and shared JavaScript remain in place.

## Connected functionality
- Admin authentication at logout gamit ang PHP session at password hashing.
- Students: list, add, edit, deactivate.
- Public student registration form: submissions are saved as pending applications.
- Registration review: approve creates a student record; reject updates the application status.
- Payments: list and record payments.
- Attendance: load students and save present/absent per date and trip period.
- Schedule: save morning/afternoon trip details.
- Announcements: publish and archive notices.
- Reports: monthly collection and attendance summary; CSV export.
- Profile and system preferences: save to MySQL.

## Notes / boundaries
- Student account creation and login use `sign-up.php` and `login.php` with the `student_accounts` table. Creating an account is separate from submitting a ride registration. A student may create an account and enter the portal while Registration Open is OFF; the ride-registration submission endpoint still blocks new ride applications while it is closed.
- The local XAMPP setup is for development/testing. Before public deployment, use HTTPS, strong database credentials, restricted database privileges, CSRF protection, login rate limiting, backups, and server-side validation appropriate to your school.
- If API requests return a 500 error, check Apache/PHP error logs and confirm `pdo_mysql` is enabled. If rewrite URLs fail, enable Apache `mod_rewrite` and `AllowOverride All` for the project directory.
- No live database was available when this package was assembled. Import the schema and create your local admin account by following the steps above.

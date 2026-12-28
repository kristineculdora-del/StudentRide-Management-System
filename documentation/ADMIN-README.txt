STUDENTRIDE ADMIN INTERFACE

This package adds an admin dashboard UI based on the supplied StudentRide front-end files and Figma screenshots.

OPENING THE PROJECT
1. Extract the ZIP file.
2. Open StudentRide_Front-End/index.html for the public/front-end landing page.
3. Open StudentRide_Front-End/admin-login.php for the admin login screen.
4. After the demo login form is submitted, the admin dashboard opens.

ADMIN PAGES INCLUDED
- admin-dashboard.php
- admin-students.php
- admin-registration.php
- admin-payments.php
- admin-attendance.php
- admin-schedule.php
- admin-announcements.php
- admin-reports.php
- admin-profile.php
- admin-settings.php
- admin-login.php and admin-register.php

DESIGN
The admin UI reuses the existing StudentRide styles.css for colors, typography, buttons, authentication styling, sidebar shell, and footer branding. admin.css adds the admin-specific layouts. admin-pages.js renders the page content and handles demo interactions.

IMPORTANT BACKEND NOTE
This is a front-end admin interface/prototype, not a connected server-side backend. Login/register, approvals, attendance, payment actions, settings, and announcements are demo interactions and do not authenticate users or persist data to a database. To make it production-ready, connect these screens to your existing backend/API and database, add server-side authentication and authorization, and validate all submitted data on the server.

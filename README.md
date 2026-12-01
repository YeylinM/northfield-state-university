# University Student Portal (PHP + MySQL)

## Install in XAMPP
1. Copy the `student_portal` folder into `xampp/htdocs/`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/student_portal.sql`.
5. Check `config/database.php` and set your MySQL username/password.
6. Visit `http://localhost/student_portal/setup.php` once to set demo password hashes.
7. DELETE `setup.php` immediately.
8. Open `http://localhost/student_portal/`.

## Demo accounts
All four accounts use `PortalDemo!2026` after running setup.php:
- admin@northfieldstate.edu
- professor@northfieldstate.edu
- student@northfieldstate.edu
- stats@northfieldstate.edu

## Important implementation notes
- The login uses `password_hash` / `password_verify`, role selection, CSRF tokens, and locks after three consecutive failures for 30 minutes.
- Student course registration validates semester registration window, holds, academic level, duplicate enrollment, seat capacity, same-day time conflicts, prerequisite completion, previously passed courses, and 16/8 credit limits.
- Faculty attendance checks the section's weekday and meeting time. Grade entry checks the semester grade window.
- Student profile permits name, address, and phone edits; email and student number are read-only.
- Statistical Department has its own role and can view aggregated statistics and demographic records.
- Graduation projections use expected graduation date and credits completed vs required. This is an estimate, not a formal degree audit.
- Semester creation supports date windows; configure actual university calendar dates and server timezone.
- No Winter or Summer semesters should be created, per the supplied use cases.
- This is an educational starter implementation, not a production-ready student information system. It requires testing, security review, SMTP configuration for password reset, stronger admin workflows, and additional validation before deployment.
- The demo SQL hash is replaced by setup.php; delete setup.php after use.


## Additional student pages
- `student/drop_course.php`: drops a registered course before its semester drop deadline.
- `student/catalog.php`: lists course catalog and configured prerequisites.
- `student/appointments.php`: lets students request a professor's published availability.

## Known gaps to complete before representing this as a fully implemented university portal
This starter contains the core database and role dashboards, but does not yet implement every use case in the supplied whiteboard. In particular:
- SMTP-backed password reset with one-time email verification code and secure reset expiry.
- Faculty appointment approval/cancellation and administrative appointment oversight.
- Full master schedule search and semester-specific schedule views.
- Major/minor declaration, advisor assignment, detailed degree audit, and official transcript rules.
- Complete admin create/edit/deactivate workflows for every user and course entity.
- Course cancellation notification workflow and policy checks preventing faculty assignment conflicts or post-semester schedule edits.
- Fine-grained administrator read-only vs full-access subroles.
- Attendance and grade windows should be tested against the university's exact policy dates and server timezone.
- CSV/PDF report exports and chart visualizations.
These should be implemented and tested against the institution's exact policies before production use.


## Northfield State University email addresses
Demo portal accounts use the `@northfieldstate.edu` address format. Suggested student addresses:
- `firstname.lastname@northfieldstate.edu`
- For duplicate names, append a number, for example `firstname.lastname2@northfieldstate.edu`.

These addresses are **portal login identifiers only**. Working email inboxes require ownership/configuration of the `northfieldstate.edu` domain and an email hosting provider or university mail server. The PHP/MySQL portal cannot create real mailboxes by itself.

Demo sign-ins (password after running setup.php: `PortalDemo!2026`):
- Student: `student@northfieldstate.edu`
- Faculty: `professor@northfieldstate.edu`
- Administrator: `admin@northfieldstate.edu`
- Statistical Department: `stats@northfieldstate.edu`

The login selector offers Student, Faculty / Professor, Administrator, and Statistical Department.

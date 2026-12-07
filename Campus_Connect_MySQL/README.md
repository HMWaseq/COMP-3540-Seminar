# Campus Connect — Project Part 3 (XAMPP / MySQL)

PHP 8+, PDO MySQL and MySQL/MariaDB. This edition retains the previous 15 PHP pages and uses a fresh MySQL database rather than SQLite.

## Installation (Windows XAMPP)
1. Extract the ZIP into `C:\xampp\htdocs` so `index.php` is at `C:\xampp\htdocs\Campus_Connect_MySQL\index.php`.
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open http://localhost/phpmyadmin and choose Import (server level). Select `schema.sql` in the project folder and click Import/Go. The script creates `campus_connect`, ten tables and the local demo administrator. No manual table creation is needed. Alternatively create/select `campus_connect` first and import there.
4. Open http://localhost/Campus_Connect_MySQL/index.php. Do not double-click PHP files.
5. Default database credentials are root with empty password, port 3306. If yours differ, edit `config.php`. If Apache uses port 8080 or the folder name changes, update `$baseUrl` in `config.php` and the browser URL. Ensure `extension=pdo_mysql` is enabled in php.ini if the driver is missing, then restart Apache.
6. Login as `admin` with password `CampusAdmin!2026` (local demonstration only), or register a student account. Do not deploy with these defaults.

The SQL import is non-destructive for an existing compatible database, but it does not migrate old SQLite data or repair existing incompatible MySQL tables. Back up any existing database before making changes.

## Reset password demonstration
Request a link on reset_password.php. For local testing only, the generated link is written to `C:\xampp\campus-connect-private\reset-mail.log` (not sent by email). Open the last link for your account, then enter a new password. Tokens expire after 30 minutes and are single-use. The log contains sensitive links; keep it private and delete it after testing. Real email delivery is not configured. If using another host/port, edit `$baseUrl` in `config.php` to the correct application URL.

## Database table mapping
All 10 tables contain `id` (INT UNSIGNED AUTO_INCREMENT primary key), `created_at` (DATETIME UTC timestamp), and `created_by` (INT UNSIGNED foreign key to users). The users creator is temporarily NULL during registration before being set to its own ID. User records are self-created, so created_by is set to the newly assigned user ID within registration. The admin is bootstrapped the same way. Other records require a creator at insertion.

| Table | GUI pages | Operations |
|---|---|---|
| users | register, login, profile, edit-profile, settings, explore, admin | create, authenticate, read, update, suspend |
| admin_settings | admin, home, register | read/update settings, announcement, registration control |
| posts | home, profile, admin | create, read, moderate/delete |
| comments | home, profile | create, read |
| likes | home, profile | toggle, count |
| friendships | explore, notifications, profile | request, accept, list |
| messages | messages, chat | send, read |
| notifications | notifications | create automatically, read, mark read |
| activity | activity | create automatically, read |
| password_resets | reset_password, reset_password_alt | request, validate, consume |

## Session and cookies
PHP sessions store the signed-in user ID and CSRF token. Protected pages require a valid active account; admin requires admin role. Login regenerates session ID; logout destroys session. PHP's session cookie uses HttpOnly and SameSite=Lax. The optional Remember username checkbox stores the username in a 30-day cookie, not the password and not a persistent authenticated session.

## Manual acceptance test (not yet executed)
1. Visit protected home while logged out: redirects to login.
2. Register two students; sign in as student A with Remember username checked.
3. Create post, like and comment; refresh, confirm persistence.
4. Search for student B, send request and message. Sign in as B; accept request and reply; check notifications and mark read.
5. Update profile and privacy settings; refresh, verify values persist.
6. Open activity timeline. Sign out, confirm login name is remembered; protected page is inaccessible.
7. Sign in as admin, update announcement, toggle registration, suspend/reactivate a student, delete a test post. Verify student cannot access admin.
8. Request a password reset and follow logged link; verify old password no longer works and link cannot be reused.
9. Inspect the campus_connect database in phpMyAdmin; check exactly ten tables and populated audit fields.

## Implementation notes and limitations
The original 15 page shells, navigation and embedded CSS are retained, but demo-only content and client-side mock storage were replaced with server-rendered forms and database records. Some optional prototype features (image uploads, attachments, post sharing, notification preferences and report queue) are not implemented; the required ten-table integration focuses on the core flows listed above. The landing page includes illustrative sample content. The duplicate reset page is repurposed into the actual password entry page. PHP syntax checks were performed for this MySQL edition. Live MySQL import and browser integration have not been tested because the build environment lacks MySQL/MariaDB and PDO MySQL. Follow the manual acceptance tests above on XAMPP.

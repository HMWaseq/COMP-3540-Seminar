# Campus Connect — COMP 3540 Project Part 3

Campus Connect is a database-driven student community web application designed for Thompson Rivers University. It allows students to register, connect with other users, publish posts, exchange messages and manage their profiles. Administrators can manage accounts, announcements and posts.

## 1. Application development

The application was developed by extending the original 15-page HTML/CSS interface into a PHP and MySQL application. The original purple-themed page layouts and navigation were retained, while mock interactions were replaced with server-side forms and persistent database operations.

The implementation is organized into the following stages:

1. **Interface design:** define the 15 pages and their navigation using the original UI mockups.
2. **Front-end development:** implement the page layouts using HTML, embedded CSS and JavaScript where applicable.
3. **Database design:** define ten relational tables with primary keys, foreign keys, data types and audit attributes.
4. **Backend integration:** convert the pages to PHP and connect them to MySQL using PDO. The shared `app.php` handles database queries, form submissions, validation and dynamic content rendering.
5. **Authentication and session control:** implement registration, login, logout, role checks, password hashing, session cookies and password-reset tokens.
6. **Feature integration:** connect posts, comments, likes, friendships, messaging, notifications, activity and administrator settings to their database tables.
7. **Deployment preparation:** provide an SQL import script and database configuration for local XAMPP installation.

### Application architecture

```mermaid
flowchart TD
    A[Browser: HTML, CSS and JavaScript] --> B[Apache web server]
    B --> C[PHP webpages]
    C --> D[app.php: authentication, forms and queries]
    D --> E[config.php: connection settings]
    E --> F[(MySQL / MariaDB: campus_connect)]
    G[phpMyAdmin] --> F
```

The browser sends HTTP requests to Apache. PHP processes the requests, reads or modifies the database using PDO prepared statements, and returns HTML to the browser. phpMyAdmin is a separate database administration interface, not a requirement for end users.

### Main features

- Student registration and login with hashed passwords.
- Profile editing and privacy settings.
- Posts, comments and likes.
- Student search, friend requests and acceptance.
- Private messages and conversation history.
- Notifications and personal activity history.
- Administrator account management, registration control, announcements and post moderation.
- Token-based password reset (local demonstration; email delivery is not configured).

### Authentication and security

PHP sessions identify authenticated users. Login regenerates the session ID and logout destroys the session. Protected pages check for an active user and the administrator page requires the admin role. Forms use CSRF tokens, queries use PDO prepared statements, and dynamic output is HTML-escaped. Passwords are hashed rather than stored as plaintext. The session cookie uses HttpOnly and SameSite=Lax, with Secure enabled under HTTPS. The optional remember-username cookie lasts 30 days and does not store a password or maintain an authenticated session.

## 2. Database structure

Database name: `campus_connect`. The schema uses MySQL/MariaDB, InnoDB and UTF-8 (`utf8mb4`). The file `schema.sql` creates the database, ten tables and a demonstration administrator account.

### Common attributes

Every table contains the following three required attributes:

| Attribute | SQL data type | Purpose |
| --- | --- | --- |
| `id` | `INT UNSIGNED AUTO_INCREMENT` | Unique primary key |
| `created_at` | `DATETIME DEFAULT CURRENT_TIMESTAMP` | Record creation date and time (UTC in the application connection) |
| `created_by` | `INT UNSIGNED` | Foreign key referencing `users.id`, identifying the creator |

The `users.created_by` field is temporarily nullable to allow creation of a new account; registration then sets it to the new user's own ID. Other tables require a non-null creator.

### Table definitions

The attributes below are in addition to the three common attributes listed above. All types reflect the supplied SQL schema.

| Table | Additional attributes and types | Purpose |
| --- | --- | --- |
| `users` | `first_name`, `last_name`, `email`, `username`, `password_hash`, `role`, `program`, `campus`, `phone`: VARCHAR(255); `bio`, `interests`: VARCHAR(4096); `suspended`, `private`: TINYINT | Accounts, roles and profiles |
| `admin_settings` | `registration_open`: TINYINT; `announcement`: VARCHAR(4096) | Application-wide settings |
| `posts` | `body`: TEXT | Student posts |
| `comments` | `post_id`: INT UNSIGNED; `body`: TEXT | Comments on posts |
| `likes` | `post_id`: INT UNSIGNED | Post likes |
| `friendships` | `recipient_id`: INT UNSIGNED; `status`: VARCHAR(255) | Pending and accepted friend requests |
| `messages` | `recipient_id`: INT UNSIGNED; `body`: TEXT | Private messages |
| `notifications` | `recipient_id`: INT UNSIGNED; `body`: TEXT; `is_read`: TINYINT | User notifications |
| `activity` | `body`: TEXT | Personal activity history |
| `password_resets` | `token_hash`: CHAR(64); `expires_at`: BIGINT UNSIGNED; `used`: TINYINT | Expiring, single-use password-reset tokens |

### Relationships and constraints

```mermaid
erDiagram
    users o|--o{ users : creates
    users ||--o{ admin_settings : creates
    users ||--o{ posts : authors
    users ||--o{ comments : authors
    users ||--o{ likes : creates
    users ||--o{ friendships : requests
    users ||--o{ friendships : receives
    users ||--o{ messages : sends
    users ||--o{ messages : receives
    users ||--o{ notifications : creates
    users ||--o{ notifications : receives
    users ||--o{ activity : generates
    users ||--o{ password_resets : requests
    posts ||--o{ comments : contains
    posts ||--o{ likes : receives
```

Email and username are unique. Each user can like a given post only once. The friendship table restricts duplicate directed requests and self-requests. Roles are restricted to student/admin and friendship status to pending/accepted. Deleting a post cascades to its comments and likes. Reset token hashes are unique.

### Database-to-GUI integration

| Table | Connected webpages | Operations |
| --- | --- | --- |
| users | register, login, profile, edit-profile, settings, explore, admin | Create, authenticate, read, update, suspend/reactivate |
| admin_settings | admin, home, register | Read and update settings |
| posts | home, profile, admin | Create, display, moderate/delete |
| comments | home, profile | Create and display |
| likes | home, profile | Toggle and count |
| friendships | explore, notifications, profile | Request, accept, list |
| messages | messages, chat | Send and read |
| notifications | notifications | Automatic creation, display, mark read |
| activity | activity | Automatic creation and display |
| password_resets | reset_password, reset_password_alt | Request, validate and consume tokens |

## 3. Webpage structure

The application contains exactly 15 user-facing PHP pages. Public pages are accessible without authentication; other pages require login, and the admin page requires an administrator account.

| # | File | Purpose | Access |
| --- | --- | --- | --- |
| 1 | `index.php` | Landing page and application introduction | Public |
| 2 | `login.php` | Sign in with email or username | Public |
| 3 | `register.php` | Create a student account | Public |
| 4 | `reset_password.php` | Request a password-reset link | Public |
| 5 | `reset_password_alt.php` | Set a new password using a valid token | Public |
| 6 | `home.php` | Campus feed, announcements, posts, likes and comments | Signed in |
| 7 | `profile.php` | Personal profile, friends and own posts | Signed in |
| 8 | `edit-profile.php` | Edit personal and academic information | Signed in |
| 9 | `explore.php` | Search students, connect and start conversations | Signed in |
| 10 | `messages.php` | Conversation list | Signed in |
| 11 | `chat.php` | View and send messages to a selected user | Signed in |
| 12 | `notifications.php` | View notifications and accept requests | Signed in |
| 13 | `activity.php` | View personal activity history | Signed in |
| 14 | `settings.php` | Account and privacy preferences | Signed in |
| 15 | `admin.php` | Manage students, settings and posts | Administrator |

### Navigation flow

Visitors begin at the landing page, register or log in, then access the home feed and other protected pages. Explore links to individual chats; the messages page links to existing conversations. Profile links to edit-profile. Password recovery links the two reset pages. Administrators can open the admin dashboard after authentication.

### Repository structure

```text
Campus_Connect_MySQL/
├── README.md
├── schema.sql
├── config.php
├── app.php
├── backend.css
├── index.php
├── login.php
├── register.php
├── reset_password.php
├── reset_password_alt.php
├── home.php
├── profile.php
├── edit-profile.php
├── explore.php
├── messages.php
├── chat.php
├── notifications.php
├── activity.php
├── settings.php
└── admin.php
```

`app.php` contains shared backend logic and dynamic page rendering. `config.php` defines database connection settings and application URL. `schema.sql` defines and initializes the database. `backend.css` styles the server-rendered components in addition to the CSS embedded in the individual pages.

## 4. Tools and languages

| Technology | Purpose |
| --- | --- |
| HTML5 | Page structure and forms |
| CSS3 | Layout, colors and responsive styling |
| JavaScript | Client-side interface behavior where applicable |
| PHP 8+ | Server-side processing, sessions and dynamic pages |
| SQL | Database schema and queries |
| MySQL/MariaDB | Relational database management |
| PDO MySQL | PHP database connection and prepared statements |
| Apache | Web server |
| XAMPP | Local Apache, PHP and database environment |
| phpMyAdmin | Database import, inspection and administration |
| Git and GitHub | Source control and repository submission |
| Web browser | Application access and manual testing |

A code editor such as VS Code may be used to inspect and edit the source files. No Node.js, Composer or external PHP framework is required for the supplied implementation.

## 5. Required tools and deployment setup

### Local deployment using XAMPP (Windows)

Requirements: XAMPP with Apache, PHP 8 or later, MySQL/MariaDB and phpMyAdmin; PHP PDO MySQL extension; and a web browser. Git is optional for downloading the repository because GitHub also offers Download ZIP.

1. Download or clone the GitHub repository. Place the project files in `C:\xampp\htdocs\Campus_Connect_MySQL\`. Ensure `index.php` is directly inside this folder, not inside a second nested folder.
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open <http://localhost/phpmyadmin> and select the server-level **Import** tab.
4. Choose `schema.sql` from the project folder and click **Import** or **Go**. The script creates the `campus_connect` database, ten tables and demo administrator. No manual table creation is necessary.
5. Verify that `config.php` matches your local database configuration:

   ```php
   $dbHost = '127.0.0.1';
   $dbPort = 3306;
   $dbName = 'campus_connect';
   $dbUser = 'root';
   $dbPassword = '';
   $baseUrl = 'http://localhost/Campus_Connect_MySQL';
   ```

   These are local XAMPP defaults. If the MySQL password or port differs, edit the configuration. If Apache uses another port or folder name, update `$baseUrl` and the browser URL accordingly.
6. Open <http://localhost/Campus_Connect_MySQL/index.php> in your browser. Do not double-click the PHP file.
7. Register a student account or use the local demonstration admin account: username `admin`, password `CampusAdmin!2026`.

The import does not migrate SQLite data or repair an incompatible existing MySQL schema. Back up existing data before changing the database.

### Shared access for multiple users

Separate local XAMPP installations have separate databases. To test messaging and friendships between two computers, use one shared server and database. On a trusted private Wi-Fi network, run Apache and MySQL on the host computer, find its IPv4 address using `ipconfig`, and open `http://HOST-IP/Campus_Connect_MySQL/` on the other computer (replace HOST-IP with the actual address). Allow Apache through the host firewall for private networks only if needed. Register both accounts on this shared instance. The host must remain running. Do not expose MySQL or phpMyAdmin publicly. For reset links on the shared instance, update `$baseUrl` to the shared address.

### Online deployment (optional)

For access from different networks, use a hosting service that supports PHP 8+, PDO MySQL and MySQL/MariaDB. Upload the application files to its web root, create a database and import the table definitions and seed data. If the provider assigns a database name or does not allow CREATE DATABASE/USE, adapt those statements in a copy of `schema.sql`. Set the actual database credentials and HTTPS application URL in `config.php`. Use a dedicated least-privilege database account, protect private configuration and logs, and change/remove the demonstration administrator credentials before public use. Configure real password-reset email delivery and perform security and integration testing before exposing the application publicly. GitHub Pages alone cannot execute PHP or host the MySQL backend. No public hosting deployment is included in this repository.

### Troubleshooting

| Problem | Solution |
| --- | --- |
| Database connection/setup failed | Start MySQL, import schema.sql and verify config.php credentials and port. |
| Missing PDO driver | Enable `extension=pdo_mysql` in Apache's php.ini and restart Apache. |
| Page not found | Verify the project folder location and Apache port. |
| Cannot find another registered student | Ensure both users registered on the same server/database; use Explore to search. |
| Reset email not received | Email delivery is not configured; use the local reset log for demonstration. |

## 6. Manual testing checklist

The following are acceptance tests to run on the deployed application; they are not a claim that every test has already passed.

- [ ] Import SQL and verify exactly ten tables in phpMyAdmin.
- [ ] Register two student accounts on the same database and verify audit attributes.
- [ ] Log in, log out and confirm protected pages redirect unauthenticated users.
- [ ] Verify the remember-username cookie and session behavior.
- [ ] Create a post, like it and comment; refresh to verify persistence.
- [ ] Search for the second user, send and accept a friend request.
- [ ] Exchange messages and check notifications.
- [ ] Update profile information and privacy settings.
- [ ] Verify activity history.
- [ ] Test administrator settings, suspension/reactivation and post moderation; confirm students cannot access the admin page.
- [ ] Request a password reset and verify the token can only be used once.

For local password-reset testing, the application writes reset links to `C:\xampp\campus-connect-private\reset-mail.log` by default for the installation path above. Tokens expire after 30 minutes. Keep this sensitive log private and delete it after testing. The private directory can be overridden with `CAMPUS_DATA_DIR`.

## 7. Limitations

The current version focuses on the ten-table database integration and core student-community workflows. Image uploads, attachments, post sharing, notification preferences and the report queue are not implemented. The landing page contains illustrative sample content. Password-reset email delivery is not configured. The original MySQL package passed PHP syntax checks, but full browser and database integration testing was not independently verified during preparation of this README.

## 8. GitHub submission

Keep this README.md at the root of the GitHub repository alongside the PHP files, CSS and schema.sql. Include the complete source code and database creation script, but do not commit real database passwords, exported personal data, session files or password-reset logs. Submit the GitHub repository URL and ensure the instructor has access.

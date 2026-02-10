# CHURCHUI Copilot Instructions

## Architecture Overview
This is a PHP-based church management web application using XAMPP (Apache + MySQL). The app consists of static display pages (about, priest, student) and dynamic user features (login, register, profile).

- **Entry Point**: `index.php` redirects to `UI.php`, the main landing page.
- **Database**: MySQL via mysqli in `db.php` (localhost, root, no password, db: church_db).
- **Session Management**: Sessions started in `includes/header.php` for user authentication.
- **File Structure**: Pages include `includes/header.php` and `includes/footer.php`; CSS in `assets/css/style.css`; uploads to `uploads/` directory.

## Key Components
- **User System**: Registration via `register.php` → `save_register.php` (hashes passwords, handles photo uploads). Login checks static credentials in `login.php` (placeholder); admin login in `admin.php` queries `admin` table.
- **Display Pages**: `UI.php`, `about.php`, `priest.php`, `student.php` show hardcoded church info (priest details, hostel students).
- **Profile**: `profile.php` fetches user data from `users` table using prepared statements.

## Conventions & Patterns
- **Includes**: Use `<?php include __DIR__ . '/includes/header.php'; ?>` for consistent header/footer across pages.
- **Database Queries**: Always use prepared statements (e.g., `$stmt = $conn->prepare("SELECT ..."); $stmt->bind_param(...);`).
- **Password Security**: Hash with `password_hash($password, PASSWORD_DEFAULT)` on registration.
- **File Uploads**: Validate MIME types, size limits (e.g., 2MB), store in `uploads/` with unique filenames.
- **HTML Structure**: Sections use `<div class="section">` for styling; cards for listings (e.g., priest/student displays).
- **Navigation**: Links in header nav; use absolute paths for includes to avoid issues.

## Workflows
- **Development**: Run via XAMPP (start Apache/MySQL), access at `http://localhost/CHURCHUI/`.
- **Database Setup**: Manually create `church_db` with tables: `admin` (username, password), `users` (id, fullname, email, password, photo).
- **Adding Pages**: Create new `.php` file, include header/footer, add nav link in `includes/header.php`.
- **Styling**: Edit `assets/css/style.css`; uses Google Fonts (Inter, Playfair Display) and gradients for church theme.

## Examples
- **New User Page**: Follow `profile.php` - check `$_SESSION['user_id']`, query DB, display data.
- **Form Handling**: Like `save_register.php` - validate inputs, use prepared inserts, redirect on success.
- **Dynamic Content**: In `UI.php`, mix PHP echoes with HTML (e.g., `<?php echo "Fr. praveen peter"; ?>`).

Focus on secure DB interactions and consistent UI patterns when extending features.</content>
<parameter name="filePath">c:/xampp/htdocs/CHURCHUI/.github/copilot-instructions.md
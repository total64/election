# Election

## Features

# Election — PHP Voting System

A lightweight PHP-based election/voting system built for local XAMPP deployments. Includes admin dashboard, candidate and club management, voting, and contact views.

## Features
- Admin dashboard for managing candidates, clubs, and elections
- Student (voter) authentication and voting interface
- File uploads for candidate/club images
- Contact form and administrative view for messages
- Simple, PHP + MySQL backend — easy to host locally with XAMPP

## Prerequisites
- Windows, macOS, or Linux
- XAMPP (Apache + PHP + MySQL) or equivalent LAMP/WAMP stack
- PHP 7.2+ (compatible with common XAMPP releases)
- Web browser

## Installation
1. Place the `election` folder inside your web server root (for XAMPP: `C:\\xampp\\htdocs\\`).
2. Start Apache and MySQL using the XAMPP control panel.
3. Create a MySQL database (example name: `election_db`) and import any provided SQL dump if available.
4. Update database credentials in `backend/dbconfig.php` to match your MySQL user, password, and database name.
5. Ensure the `uploads/` subfolders are writable by the webserver (set appropriate folder permissions).

## Configuration
- Edit `backend/dbconfig.php` to set `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME`.
- If you move the project to a subfolder, update any hardcoded paths or base URLs used in the code.

## How to Use
- Public (student) pages: open [frontend/home.php](frontend/home.php) in your browser: `http://localhost/election/frontend/home.php`.
- Student login: [frontend/studentlogin.php](frontend/studentlogin.php).
- Admin login: [frontend/adminlogin.php](frontend/adminlogin.php) — after login access the dashboard at [dashboard/adminhome.php](dashboard/adminhome.php).
- Uploads are stored under the `uploads/` directory with subfolders for `admin`, `candidates`, and `clubs`.

## Project Structure (top-level)
- `assets/` — CSS, JS, images
- `backend/` — server-side PHP processing scripts and `dbconfig.php`
- `dashboard/` — admin pages and management UI
- `frontend/` — public-facing pages
- `uploads/` — uploaded images (admin, candidates, clubs)

## Common Issues
- "src refspec master does not match any" when pushing to Git:
	- This means your local `master` branch doesn't exist or has no commits. To fix:

```powershell
# create an initial commit if none exists
git add -A
git commit -m "Initial commit"

# If your repository uses 'main' instead of 'master', unify the branch name:
git branch -M main

# Push and set upstream (example pushing 'main')
git push --set-upstream origin main
```

- Database connection errors: double-check `backend/dbconfig.php` credentials and ensure MySQL is running.
- File upload issues: confirm `uploads/` folders are writable by the web server.

## Contributing
Feel free to open issues or submit pull requests. Keep changes minimal and focused.

## License
This project does not include a license file. Add one if you plan to publish or share the project.

---
Generated README for the local `election` project.

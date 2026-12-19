# Simple Presence System

Web-based employee attendance system for HR, built with CodeIgniter 4.

Employees check in and out with a webcam photo, supervisors and admins review attendance, and HR can export recaps to Excel.

## Features

- Camera-based check-in and check-out (photo captured in the browser)
- Three roles with their own dashboards: **Admin**, **Supervisor** (`Pejabat`) and **Employee** (`Pegawai`)
- Leave, permission and sick requests with proof upload and admin approval
- Overtime requests (employee side)
- Holiday calendar and weekend rules, with a per-employee weekend permission
- Attendance recap per day, per month and per user, with Excel export
- Attendance locations shown on a map
- Master data management: employees, positions, roles and locations

## Tech

PHP, CodeIgniter 4, MySQL / MariaDB, JavaScript (Fetch API, jQuery), Leaflet, WebcamJS, DataTables, PhpSpreadsheet, PlainAdmin (Bootstrap admin template)

## Run locally

Requirements: PHP 8.1 or higher (with `intl`, `mbstring`, `mysqlnd`), [Composer](https://getcomposer.org/), and MySQL or MariaDB.

1. Install dependencies:

   ```
   composer install
   ```

2. Create the database with demo data (run it once on an empty server):

   ```
   mysql -u root -p < database/schema.sql
   ```

   To start over, run `DROP DATABASE simple_presence;` and import the file again.

3. Copy `.env.example` to `.env` and set these lines (uncomment them):

   ```
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = simple_presence
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. Start the app:

   ```
   php spark serve
   ```

   Then open <http://localhost:8080>.

Notes:

- Browsers only allow camera access on `localhost` or over HTTPS.
- Do not run `php spark migrate`. The migration files are not in sync with the models yet, so `database/schema.sql` is the source of truth for the database.
- In production, point the web server at the `public/` folder, not the project root.

## Demo accounts

The demo data ships with four accounts. All of them use the password `Demo@12345`.

| Username | Role | Dashboard |
|---|---|---|
| `admin` | Admin | `/admin/home` |
| `supervisor` | Supervisor (`Pejabat`) | `/pejabat/home` |
| `employee` | Employee (`Pegawai`) | `/employee/home` |
| `guard` | Employee (position: Security) | `/employee/home` |

These are demo credentials only. Change or delete them before using the project anywhere real.

<!--
## Screenshots

Add images to docs/screenshots/ and reference them like this:

![Check-in page](docs/screenshots/checkin.png)
![Admin dashboard](docs/screenshots/dashboard.png)
-->

## Project structure

```
app/Controllers/Admin      admin pages (employees, positions, roles, locations, holidays, recap, approvals)
app/Controllers/Pejabat    supervisor pages
app/Controllers/Employee   employee pages (check-in/out, recap, leave and overtime requests)
app/Models                 database models
app/Views                  page templates
database/schema.sql        database structure and demo data
```

Table and column names in the database are Indonesian (`pegawai` = employee, `jabatan` = position, `presensi` = attendance, `ketidakhadiran` = absence). The code depends on them, so they are kept as they are.

## Known limitations

- The location radius check is not enforced yet.
- Check-in currently takes some values from the browser. Server-side time and session-based identity are planned.
- Overtime requests have no approval flow yet.
- Migration files are out of sync with the models (see above).
- No API endpoints yet, so there is no integration with fingerprint machines or other systems.

## License

MIT, see [LICENSE](LICENSE).

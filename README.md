# Clinique Médicale — Responsive + Deploy instructions

This project has been updated for responsive layouts and includes a Dockerfile to deploy on Render.

What I changed:
- Added responsive CSS rules in `css/style.css` for login and sidebar.
- Added `Dockerfile` and `docker-entrypoint.sh` to run Apache and respect Render's `$PORT`.
- Added example `render.yaml` for quick Render setup.

Deploy on Render (quick):
1. Push this repo to GitHub.
2. On Render dashboard, create a new Web Service and connect your GitHub repo.
3. Set Environment to `Docker` and point to `./Dockerfile` (or use the provided `render.yaml`).
4. Ensure an environment variable `PORT` is set (example: `10000`). Render will map it.
5. Create a managed database (MySQL) on Render or elsewhere and update `backend/config/db.php` with DB credentials.
6. Deploy.

Deploy without Docker:
- You do not need Docker locally if you use a shared PHP host.
- Upload the project files to any PHP-ready host that supports Apache/PHP and MySQL.
- Good hosts for this: 000webhost, InfinityFree, Hostinger, o2switch, or any shared web hosting provider.
- On those services, use FTP/ZIP upload and configure the MySQL credentials in `backend/config/db.php`.

Steps for non-Docker hosting:
1. Create an account on a PHP hosting provider.
2. Create a MySQL database on the host.
3. Upload the project files to the public web folder (`public_html`, `www`, etc.).
4. Update `backend/config/db.php` with the host's DB credentials.
5. Visit the public URL provided by the host from your phone or computer.

Notes:
- Ensure `backend/config/db.php` points to the production DB and not `localhost` when on Render or on remote hosting.
- If you deploy on a shared PHP host, you generally do not need Docker at all.
- Render's Docker option is only needed on Render; for traditional shared hosting, upload the PHP files directly.

If you want, I can:
- Add a small healthcheck endpoint
- Create a `.dockerignore` and optimize the Docker build
- Update `backend/config/db.php` to read DB credentials from environment variables

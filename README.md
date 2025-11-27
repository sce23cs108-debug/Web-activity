# Online Registration Demo (PHP)

This is a small demo web application that implements an online application/registration form using HTML, CSS, JavaScript (jQuery) and PHP.

Files added:
- `index.php` — form (POST to `success.php`)
- `success.php` — server-side processing, sanitization, and formatted output
- `assets/css/style.css` — styles
- `assets/js/app.js` — small client-side validation helper

Run locally (requires PHP installed):

1. Open PowerShell and run:

```powershell
php -S localhost:8000 -t C:\Users\Admin\Documents\web activity\online-registration
```

2. Open your browser at `http://localhost:8000/index.php` and test the form.

Deployment suggestions

- 000webhost (easy, free tier):
  - Create an account at https://www.000webhost.com
  - Use File Manager or FTP to upload the contents of this folder into the `public_html` folder.
  - Visit the provided site URL.

- Render.com (Git-based deploy):
  - Create a Git repository containing this project and push to GitHub/GitLab.
  - Create a new Web Service on Render and connect your repo.
  - For Render you can use an official PHP build by selecting the appropriate environment or provide a simple `Dockerfile`.

Notes
- This is a demo and does not store data in a database. For production use, add server-side validation, CSRF checks, HTTPS, and persistent storage.
- If you want, I can help push this to a specific host (I will need access or you can provide a Git repo).

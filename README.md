# BitBrief

BitBrief is a lightweight PHP-based URL shortener that turns long links into compact redirect URLs and stores mappings in a MySQL database. It includes a simple Bootstrap-powered interface, client-side copy support, and a GitHub Actions workflow for FTP deployment.

## Live Demo

- Production site: https://sumitrathor.rf.gd/bitBrief/
- Author profile: https://www.linkedin.com/in/sumitrathor/

## Overview

The application accepts a long URL from the user, checks whether it already exists in the database, and either reuses the existing shortened URL or creates a new one. When someone visits a generated short link, the app looks up the stored record and redirects them to the original destination.

BitBrief is intentionally simple and focused on one job:

- shorten URLs quickly
- prevent duplicate short links for the same destination
- redirect users reliably through a database lookup
- provide a minimal, responsive landing page

## Features

- Clean one-page interface for URL shortening
- Database-backed storage for shortened links
- Duplicate detection for previously shortened URLs
- One-click copy button for generated short URLs
- SEO metadata and Open Graph tags
- Responsive UI built with Bootstrap 5
- GitHub Actions deployment to an FTP host

## Tech Stack

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap 5.3
- GitHub Actions

## Project Structure

- `index.php` - main application page, form handling, URL generation, and redirect logic
- `connection.php` - MySQL connection settings
- `main.css` - custom styling for the interface
- `site.webmanifest` - PWA/branding metadata
- `.github/workflows/deploy.yml` - FTP deployment workflow
- image assets - branding, favicon, and background images used by the UI

## How It Works

1. A user enters a long URL into the form.
2. The app checks the `linkdata` table for an existing record with the same `oldLink` value.
3. If a match is found, the existing short link is returned.
4. If no match exists, the app creates a new short link token and stores a new row in the database.
5. When the short URL is visited, the app reads the `s` and `v` parameters, finds the matching record, and redirects the visitor to the original URL.

## Requirements

- PHP 7.4 or newer
- MySQL or MariaDB
- A web server such as Apache or Nginx
- A configured database named `bitbrief` or an equivalent database name updated in `connection.php`

## Database Setup

Create a database table named `linkdata` before using the app.

Example schema:

```sql
CREATE TABLE linkdata (
  s INT NOT NULL PRIMARY KEY,
  v VARCHAR(50) NOT NULL,
  newLink TEXT NOT NULL,
  oldLink TEXT NOT NULL
);
```

If your MySQL setup uses a different table design, keep the same logical fields:

- `s` - numeric sequence used in the short URL
- `v` - verification token
- `newLink` - generated short URL
- `oldLink` - original long URL

## Local Installation

1. Clone or copy the project into your local web server directory.
2. Create the `bitbrief` database in MySQL.
3. Create the `linkdata` table using the schema above.
4. Update `connection.php` with your database host, username, password, and database name.
5. Open the project in your browser through the local web server.

### Example Local Configuration

```php
$server = "localhost";
$user = "root";
$pass = "";
$db = "bitbrief";
```

## Usage

1. Open the BitBrief homepage.
2. Paste a full URL into the input field.
3. Submit the form.
4. Copy the generated short link.
5. Share the link and use it to redirect visitors to the original URL.

## Deployment Notes

The repository includes a GitHub Actions workflow that deploys the project through FTP on pushes to the `main` branch.

Important deployment detail:

- The generated short link in `index.php` is currently hardcoded to `https://localhost/bitBrief?s=...`.
- For production use, update that base URL so generated links point to the live domain instead of `localhost`.

## GitHub Actions Deployment

The workflow in `.github/workflows/deploy.yml` uses `SamKirkland/FTP-Deploy-Action` to upload the repository contents to the remote hosting directory.

Before using it, make sure:

- the FTP password is stored in GitHub Secrets as `FTP_PASSWORD`
- the target FTP credentials and server path match your hosting provider
- files that should not be deployed, such as `.git` and `.github`, remain excluded

## UI Notes

The current interface uses a custom background, branded icons, and a neon-green accent style. The layout is intentionally minimal and centered around the shortening form and the output field.

## Maintenance Tips

- Keep database credentials out of source control for production deployments.
- Replace hardcoded local URLs with an environment-based base URL if you plan to run multiple environments.
- Add input validation and escaping improvements if you expand the project further.

## Author
 
Sumit Rathor

## License

No license file is included in the repository. Add one if you want to define how the project may be used or redistributed.
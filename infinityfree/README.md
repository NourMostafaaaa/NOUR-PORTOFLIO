# InfinityFree dynamic portfolio

This folder contains the PHP/MySQL version of Nour's portfolio. It is separate from the existing ASP.NET Core application so the MonsterASP site and its source remain intact.

## Included
- Responsive purple/dark portfolio design.
- Projects are read from MySQL when the projects table is populated; a safe built-in display fallback is included.
- Contact form stores submissions in the MySQL `messages` table.
- Prepared statements, output escaping, basic validation and a honeypot field.

## Deploy
1. Create a free hosting account and website in InfinityFree.
2. In the control panel, create a MySQL database and note the hostname, database name, username and password.
3. Open phpMyAdmin and import `database.sql`.
4. Copy `config.example.php` to `config.php` and enter the exact MySQL details from the panel. Never commit real credentials.
5. Upload the contents of this folder into the website's `htdocs` directory.
6. Upload your existing profile photo to `assets/nour-moustafa-profile.jpg`.
7. Visit the site and test the contact form. Submitted messages are stored in the `messages` table and can be viewed in phpMyAdmin.

## Important InfinityFree limits
The free hosting plan runs PHP and MySQL but does not run ASP.NET Core, provide SSH/Git access, or send PHP `mail()` messages. Contact submissions are therefore stored in the database; email alerts require a separately configured external SMTP provider.
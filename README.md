# 🏥 Hospital Appointment Management System

A simple web-based system to manage hospital appointments with an easy-to-use interface.

## Features

- 🔐 Secure login
- ➕ Add, edit, and delete appointments
- 🔍 Filter by department, date, or patient ID
- 📊 Export data to CSV
- 🌓 Dark/Light mode
- 📱 Works on mobile and desktop

## Requirements

- PHP 7.4 or higher
- MySQL 5.6 or higher
- Web server (Apache/Nginx)

## Quick Start

1. **Setup database**
   - Create database named `hospital`
   - Import `hospital.sql` file

2. **Configure database**
   - Edit `config.php` with your database credentials

3. **Access the system**
   - Open in browser
   - Login: Username `MOH`, Password `MOH123`

## Project Files

```
├── css/              # Stylesheets
├── js/               # JavaScript files
├── index.php         # Main dashboard
├── login.php         # Login page
├── add.php           # Add appointment
├── edit.php          # Edit appointment
├── config.php        # Database settings
└── hospital.sql      # Database file
```

## Departments

ENT, Ophthalmic, Orthopedic, Urological, Vascular, Plastic, General Surgery (Adult/Ped), Gynecology (Surgery/Non-Surgery), Medicine (Adult/Ped), Nephrology

## Deployment

- **Local**: See [QUICK-START.md](QUICK-START.md)
- **Online**: See [DEPLOY.md](DEPLOY.md)

## Security Note

⚠️ **Important**: Change the default username and password after first login!

This system stores passwords in plain text. For production use, implement password hashing.

## Support

- Check [QUICK-START.md](QUICK-START.md) for setup help
- Check [DEPLOY.md](DEPLOY.md) for deployment options
- Review troubleshooting sections in documentation

---

Made for healthcare professionals

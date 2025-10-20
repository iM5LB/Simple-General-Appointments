# 🚀 Deployment Guide

## Free Hosting Options

### InfinityFree (Recommended)

**URL:** https://infinityfree.com

**Features:**
- Free PHP & MySQL hosting
- 5GB storage, unlimited bandwidth
- Free subdomain or use your own

**Steps:**
1. Sign up and create hosting account
2. In cPanel: Create MySQL database and user
3. phpMyAdmin: Import `hospital.sql`
4. File Manager: Upload all files to `htdocs/`
5. Edit `config.php` with database credentials
6. Visit your website and login

**Database Config Example:**
```php
$host = 'sql200.epizy.com';
$dbname = 'epiz_12345678_hospital';
$username = 'epiz_12345678';
$password = 'your-password';
```

### Other Free Hosts

- **000webhost** - https://www.000webhost.com
- **FreeHosting** - https://www.freehosting.com  
- **AwardSpace** - https://www.awardspace.com

*Setup process is similar to InfinityFree*

---

## Local Server

### XAMPP (Windows/Mac/Linux)

**URL:** https://apachefriends.org

**Steps:**
1. Install XAMPP
2. Start Apache and MySQL
3. phpMyAdmin: Create database `hospital`, import SQL
4. Copy files to `C:\xampp\htdocs\hospital\`
5. Access: `http://localhost/hospital`

**Database Config:**
```php
$host = 'localhost';
$dbname = 'hospital';
$username = 'root';
$password = ''; // Empty
```

### WAMP (Windows) / MAMP (Mac)

Similar process, just different install paths:
- WAMP: `C:\wamp64\www\hospital\`
- MAMP: `/Applications/MAMP/htdocs/hospital/`

---

## Paid Hosting

**Recommended Providers:**

| Provider | Price | URL |
|----------|-------|-----|
| Hostinger | $1.99/mo | hostinger.com |
| Bluehost | $2.95/mo | bluehost.com |
| SiteGround | $3.99/mo | siteground.com |

**Setup:** Similar to free hosting - use cPanel to create database, upload files, configure.

---

## Post-Deployment Checklist

### 1. Change Default Password

In phpMyAdmin:
```sql
UPDATE users SET username='newuser', password='newpass' WHERE id=1;
```

### 2. Enable HTTPS (if available)

Most hosts offer free SSL:
- In cPanel → SSL/TLS or AutoSSL
- Enable for your domain

### 3. Setup Backups

**Database:** Export from phpMyAdmin weekly

**Files:** Download via FTP monthly

---

## Troubleshooting

### Database Connection Failed

✅ Check `config.php` credentials are correct  
✅ Verify database exists and has data  
✅ Check database host (not always 'localhost' online)  
✅ Ensure user has privileges  

### 500 Internal Server Error

✅ Check file permissions (755 for folders, 644 for files)  
✅ Look at error logs in cPanel  
✅ Verify PHP version is 7.4+  

### Pages Show Blank

✅ Enable error display in `config.php`  
✅ Check PHP error logs  
✅ Verify all files uploaded correctly  

### CSS/JS Not Loading

✅ Check file paths (case-sensitive on Linux)  
✅ Verify `css/` and `js/` folders exist  
✅ Clear browser cache  

---

## File Upload Methods

### Option 1: File Manager (Easiest)

1. cPanel → File Manager
2. Navigate to `htdocs`
3. Upload all files or upload ZIP and extract

### Option 2: FTP (For Large Files)

1. Download FileZilla: https://filezilla-project.org
2. Get FTP credentials from cPanel
3. Connect: Host `ftpupload.net`, Port `21`
4. Upload files to `htdocs` folder

---

## Security Tips

⚠️ **Important:**

1. Change default login credentials immediately
2. Keep `config.php` secure (never share publicly)
3. Enable HTTPS if available
4. Regular backups of database and files
5. For production: implement password hashing

---

## Quick Reference

**Default Login:**
- Username: `MOH`
- Password: `MOH123`

**Config File:** `config.php`

**Database File:** `hospital.sql`

**Upload Location:** `htdocs/` (or `public_html/`)

---

Need setup help? Check [QUICK-START.md](QUICK-START.md)

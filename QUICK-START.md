# ⚡ Quick Start Guide

Choose your setup method:

---

## 💻 Local Setup (XAMPP)

### 1. Install XAMPP (5 minutes)

1. Download from https://apachefriends.org
2. Install and open XAMPP Control Panel
3. Click **Start** on Apache and MySQL

### 2. Create Database (2 minutes)

1. Open browser → `http://localhost/phpmyadmin`
2. Click **New** → Database name: `hospital` → **Create**
3. Click **Import** → Choose `hospital.sql` → **Import**

### 3. Copy Files (1 minute)

Copy all project files to:
- Windows: `C:\xampp\htdocs\hospital\`
- Mac: `/Applications/XAMPP/htdocs/hospital/`

### 4. Configure (1 minute)

Open `config.php` and check these settings:

```php
$host = 'localhost';
$dbname = 'hospital';
$username = 'root';
$password = ''; // Empty for XAMPP
```

### 5. Access System

Open browser → `http://localhost/hospital`

**Login:** Username `MOH`, Password `MOH123`

---

## 🌐 Online Setup (InfinityFree)

### 1. Create Account (3 minutes)

1. Go to https://infinityfree.com
2. Sign up with your email
3. Verify email and login

### 2. Create Hosting (5 minutes)

1. Click **Create Account**
2. Choose subdomain (e.g., `myapp.rf.gd`) or use your domain
3. Wait for account creation (2-5 minutes)

### 3. Setup Database (5 minutes)

1. Open **Control Panel** (cPanel)
2. Go to **MySQL Databases**
3. Create database: `hospital`
4. Create user with password
5. Add user to database with **All Privileges**
6. **Save these details:**
   - Host: `sql200.epizy.com` (or shown in cPanel)
   - Database name: `epiz_xxxxx_hospital`
   - Username: `epiz_xxxxx_user`
   - Password: your-password

### 4. Import Database (3 minutes)

1. In cPanel, open **phpMyAdmin**
2. Select your database
3. Click **Import** → Choose `hospital.sql` → **Import**

### 5. Upload Files (10 minutes)

In cPanel, open **File Manager**:

1. Go to `htdocs` folder
2. Delete any default files
3. Click **Upload** → Upload all project files
   
   *OR* upload as ZIP, then extract

### 6. Configure (2 minutes)

In File Manager, edit `config.php`:

```php
$host = 'sql200.epizy.com'; // Your host
$dbname = 'epiz_xxxxx_hospital'; // Your database
$username = 'epiz_xxxxx_user'; // Your username
$password = 'your-password'; // Your password
```

### 7. Access System

Open browser → Your website URL (e.g., `https://myapp.rf.gd`)

**Login:** Username `MOH`, Password `MOH123`

---

## 🔒 Change Default Password

**Important:** Do this after first login!

1. Open phpMyAdmin
2. Select `hospital` database → `users` table
3. Edit the record:
   - Change `username` to something secure
   - Change `password` to a strong password
4. Save

---

## 🐛 Troubleshooting

**Can't connect to database**
- Check `config.php` has correct credentials
- Make sure MySQL is running (XAMPP users)

**Blank page or errors**
- Enable error display: Add to top of `config.php`:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```

**Can't login**
- Check username is `MOH` (case sensitive)
- Check password is `MOH123`
- Verify database has data in `users` table

**CSS/JS not working**
- Verify `css/` and `js/` folders are uploaded
- Clear browser cache

---

## 📱 Using the System

**Add Appointment:** Dashboard → Add New Appointment button

**Edit:** Click Edit button on any appointment

**Filter:** Use dropdowns at top of dashboard

**Export:** Click Export to CSV button

**Dark Mode:** Click moon/sun icon (top right)

---

Need more help? Check [DEPLOY.md](DEPLOY.md) for detailed deployment instructions.

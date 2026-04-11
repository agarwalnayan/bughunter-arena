# Bug Hunter Arena - Setup Guide

## Event Configuration

### 1. Environment Setup
Copy `.env.example` to `.env` and configure your settings:

```bash
cp .env.example .env
```

### 2. Key Configuration Variables

Edit `.env` file with your settings:

```env
# Database (XAMPP default)
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=bughunter

# Admin Panel Login
ADMIN_USERNAME=adminbughunter
ADMIN_PASSWORD=your_secure_password_here

# Event Duration (2 hours = 120 minutes)
EVENT_DURATION_MINUTES=120

# Max Teams (for 40-45 PCs, set to 45)
MAX_CONCURRENT_TEAMS=50

# Session Lifetime (2 hours in seconds)
SESSION_LIFETIME=7200
```

### 3. Database Setup

Run this SQL in phpMyAdmin:

```sql
-- Event control table
INSERT INTO event_control (id, is_active, start_time, duration_minutes, registration_open) 
VALUES (1, 0, NULL, 120, 1);
```

### 4. Team Size
The system already supports **2 players per team**:
- `member1` and `member2` fields in database
- Registration form collects both names

### 5. Scaling for 40-45 PCs

The app can handle **40-45 concurrent users** easily because:
- PHP/MySQL can handle 100+ concurrent connections
- Each request is short-lived
- No heavy background processes

**For optimal performance:**
- Ensure XAMPP has enough memory (512MB+ recommended)
- Use Chrome/Firefox (avoid IE)
- Stable LAN connection for all PCs

### 6. Starting the Event

1. Admin logs in at `/admin/login.php`
2. Go to Dashboard
3. Set:
   - **Duration**: 120 minutes (2 hours)
   - Click **Start Event**
4. Players can now login and play

### 7. Security Notes

- **Never commit `.env` file** to Git - it contains passwords
- Keep `.env` file outside web root if possible
- Change default admin password before event
- Use HTTPS if possible (though not required for LAN)

### 8. Changing Game Duration

Option 1: Edit `.env` file:
```env
EVENT_DURATION_MINUTES=120
```

Option 2: Admin panel sets it when starting event

### 9. Troubleshooting

**Issue**: "Challenge type not configured"
- Check challenge `type` field in database matches filename
- Valid types: `inspect`, `decode`, `bypass`, `logic`, `obfuscated`, `final`

**Issue**: Timer not showing correct time
- Check `event_control.start_time` is set
- Check `event_control.duration_minutes` is 120

**Issue**: Database connection failed
- Verify XAMPP MySQL is running
- Check `.env` DB credentials
- Ensure `bughunter` database exists

### 10. File Structure

```
bughunter/
├── .env                  # Configuration (keep secret!)
├── .env.example          # Example config
├── config.php            # Loads configuration
├── index.php             # Login page
├── register.php          # Team registration
├── arena.php             # Main game dashboard
├── challenge.php         # Challenge page
├── submit.php            # Flag submission
├── validate_*.php        # Challenge validators
├── admin/                # Admin panel
│   ├── login.php
│   └── dashboard.php
└── challenges/           # Challenge files
    ├── type_inspect.php
    ├── type_bypass.php
    ├── type_decode.php
    ├── type_logic.php
    ├── type_obfuscated.php
    └── type_final.php
```

---

## Quick Setup Checklist

- [ ] XAMPP installed and running (Apache + MySQL)
- [ ] Database `bughunter` created
- [ ] All tables imported
- [ ] `.env` file created from `.env.example`
- [ ] Admin password changed in `.env`
- [ ] Event duration set to 120 minutes
- [ ] Test login with test team
- [ ] Test admin panel access
- [ ] Test one challenge completion
- [ ] Verify timer shows 2:00:00

---

Ready to run your CTF event!

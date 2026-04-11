# Bug Hunter Arena - Settings Architecture

## Two-Tier Configuration System

### 1. Static Config (`.env` file)
**Location:** `.env` (not committed to Git)  
**Purpose:** Settings that don't change during the event

```env
# Database (XAMPP default)
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=bughunter

# Admin Login
ADMIN_USERNAME=adminbughunter
ADMIN_PASSWORD=your_secure_password

# Default Event Settings (fallback values)
EVENT_DURATION_MINUTES=120    # 2 hours default
MAX_CONCURRENT_TEAMS=50
SESSION_LIFETIME=7200         # 2 hours in seconds

# Features
ENABLE_REGISTRATION=true
ENABLE_DEBUG_MODE=false
```

### 2. Dynamic Config (Database)
**Location:** `event_control` table  
**Purpose:** Settings that change DURING the event

```sql
SELECT * FROM event_control WHERE id=1;

+----+---------------------+------------------+-----------+-------------------+---------------------+
| id | start_time          | duration_minutes | is_active | registration_open | end_time            |
+----+---------------------+------------------+-----------+-------------------+---------------------+
| 1  | 2026-04-12 10:00:00 | 120              | 1         | 1                 | 2026-04-12 12:00:00 |
+----+---------------------+------------------+-----------+-------------------+---------------------+
```

**Fields:**
- `start_time` - When event starts (set by admin "Start Event" button)
- `duration_minutes` - Event duration (can override .env default)
- `is_active` - Event running? (0=waiting room, 1=arena open)
- `registration_open` - Allow new team registrations?

---

## Why This Design?

| Setting | Where | Why |
|---------|-------|-----|
| DB password | `.env` | Never changes, sensitive |
| Admin password | `.env` | Never changes, sensitive |
| Event duration | **Both** | Default in .env, but admin can change in DB via UI |
| Event running? | Database | Changes during event (start/stop button) |
| Registration open? | Database | Changes during event (toggle button) |

---

## Admin Panel Controls

The admin can change **Database settings** in real-time:
- ⏵ **Start Event** → Sets `is_active=1`, `start_time=NOW()`
- ⏹ **Stop Event** → Sets `is_active=0`
- 🔄 **Reset Timer** → Updates `start_time` and `duration_minutes`
- 📝 **Toggle Registration** → Flips `registration_open`

---

## Player Real-Time Sync

**How fast do updates appear?**
- Polling interval: **2 seconds**
- Cache-busting: **Enabled** (timestamp appended)
- Server cache: **Disabled** (no-cache headers)
- Page reload: **Automatic** when state changes detected

**Files involved:**
- `event_check.js` - Client-side polling
- `check_event.php` - Server-side status API

---

## For Your Event (2 Hours, 40-45 Teams)

### Before Event:
1. Set `.env` defaults:
   ```env
   EVENT_DURATION_MINUTES=120
   MAX_CONCURRENT_TEAMS=50
   ```

2. Import database with:
   ```sql
   INSERT INTO event_control (id, duration_minutes, is_active, registration_open)
   VALUES (1, 120, 0, 1);
   ```

### During Event:
- Admin clicks **"Start Event"** → Timer starts at 2:00:00
- Players auto-redirect from waiting room to arena
- If you need more time, admin can click **"Reset Timer"**

---

## Troubleshooting Sync Issues

**Problem:** Admin started event but players still in waiting room

**Check:**
1. Is `event_control.is_active = 1` in database?
2. Are players refreshing their browser?
3. Check browser console for errors in `event_check.js`

**Force refresh:** Players can press `F5` or `Ctrl+Shift+R`

---

## Summary

- **`.env`** = Server configuration (DB, passwords, defaults)
- **Database** = Live event state (timer, start/stop, registration)
- **JavaScript polling** = Syncs DB state to players every 2 seconds
- **Cache disabled** = Changes appear immediately

Everything is now optimized for real-time 2-hour events with 40-45 concurrent players!

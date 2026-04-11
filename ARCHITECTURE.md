# Bug Hunter Arena - Clean Architecture

## Settings Location (Consolidated)

### ✅ DATABASE = Single Source of Truth
**Table:** `event_control` (id=1)

| Field | Purpose | Changed By |
|-------|---------|------------|
| `duration_minutes` | Event length (120 = 2 hours) | Admin "Reset Timer" button |
| `is_active` | Event running? (0/1) | Admin Start/Stop buttons |
| `start_time` | When event started | Auto-set on Start |
| `registration_open` | Allow new teams? (0/1) | Admin Toggle button |

**All PHP files now read from database ONLY.**

---

### ✅ .env File = Secrets Only
**Never committed to Git.**

```env
# Database connection
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=bughunter

# Admin login
ADMIN_USERNAME=adminbughunter
ADMIN_PASSWORD=your_password

# Static features (don't change during event)
ENABLE_REGISTRATION=true
MAX_CONCURRENT_TEAMS=50
```

**NO event timing here anymore** - everything is in database.

---

## Flow Diagram

```
┌─────────────┐     ┌──────────────┐     ┌─────────────┐
│  Admin Panel │────▶│  Database    │────▶│  Players    │
│  (buttons)   │     │(event_control)│    │(auto-sync)  │
└─────────────┘     └──────────────┘     └─────────────┘
                           │
                           ▼
                    ┌──────────────┐
                    │ check_event.php │
                    │  (no-cache)  │
                    └──────────────┘
```

---

## Admin Controls (Database)

| Button | Action | Database Update |
|--------|--------|-----------------|
| **Start Event** | `is_active=1`, `start_time=NOW()` | Players auto-redirect to arena |
| **Stop Event** | `is_active=0` | Players go to waiting room |
| **Reset Timer** | Resets `start_time`, keeps `duration_minutes` | Timer restarts |
| **Toggle Registration** | Flips `registration_open` | Shows/hides register link |

---

## Setup for 2-Hour Event

### 1. Import Database
```sql
INSERT INTO event_control (id, duration_minutes, is_active, registration_open)
VALUES (1, 120, 0, 1);  -- 120 = 2 hours, event stopped, registration open
```

### 2. Admin Panel
1. Login at `/admin/login.php`
2. Click **"Reset Timer"** → Sets 2 hours
3. When ready: **"Start Event"** → Timer starts counting down

### 3. Players
- Register while `registration_open=1`
- Wait in waiting room until admin starts
- Auto-redirect to arena when `is_active=1`

---

## Why This is Better

| Before | After |
|--------|-------|
| Settings in .env AND code AND database | Database ONLY for event state |
| Confusing which takes priority | Clear: Database wins |
| Hardcoded 180s in reset.php | Reads from database |
| Constant EVENT_DURATION_MINUTES | Removed - not needed |
| Players sometimes out of sync | Cache-busting + 2s polling |

---

## Files Changed

**Now all use database for duration:**
- `arena.php` → `$event['duration_minutes']`
- `challenge.php` → `$event['duration_minutes']`
- `submit.php` → `$event['duration_minutes']`
- `admin/reset.php` → Reads current duration from DB
- `admin/dashboard.php` → `$event['duration_minutes']`

**Removed constants:**
- `config.php` → No more `EVENT_DURATION_MINUTES`
- `.env.example` → Removed `EVENT_DURATION_MINUTES`

**Real-time sync:**
- `event_check.js` → Cache-busting with `?t=Date.now()`
- `check_event.php` → `Cache-Control: no-cache` headers

---

## Single Command to Set Duration

If you ever need to change duration:

```sql
-- Set to 2 hours (120 minutes)
UPDATE event_control SET duration_minutes = 120 WHERE id=1;

-- Or 3 hours:
UPDATE event_control SET duration_minutes = 180 WHERE id=1;
```

That's it! Admin panel reads this value. No code changes needed.

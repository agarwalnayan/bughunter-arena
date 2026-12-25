# Bug Hunter Arena

A timed bug-hunting competition platform with team registration, challenges and admin controls, built with PHP and MySQL.

## Features

- **Team registration** — teams sign up with a name, college and two players
- **Room codes** — each team gets a unique 6-character room code to join
- **Timed events** — admin opens/closes registration and starts the game globally (default 2-hour duration)
- **Challenges** — bug-hunting challenge types (e.g. type bypass, decode)
- **Leaderboard** — live scoreboard and team standings
- **Admin panel** — login, start/stop event, reset scores, manage teams and registration

## Tech stack

- PHP
- MySQL (XAMPP-style local database)
- JavaScript, HTML, CSS

## Run locally

```bash
# 1. Copy .env.example to .env and configure your MySQL credentials
cp .env.example .env

# 2. Import the database schema into MySQL (database: bughunter)

# 3. Serve with Apache / XAMPP and open the site
```

See `ARCHITECTURE.md` and `SETTINGS.md` for event configuration details.

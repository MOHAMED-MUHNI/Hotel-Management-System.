# 🏨 Hotel Management System with AI

A complete, full-stack Hotel Management System built with **Vanilla PHP 8+**, **MySQL (PDO)**, **Vanilla JavaScript (ES6+)**, and **Custom CSS** — no frameworks.

## ✨ Features

| Feature | Details |
|---|---|
| **Authentication** | Register / Login / Logout with password hashing and session management |
| **Room Booking** | Date conflict detection, guest count validation, total price calculation |
| **Booking History** | Users can view and cancel their own bookings |
| **Admin Dashboard** | Manage rooms, bookings (with status updates), and users |
| **AI Chatbot** | Powered by Google Gemini API — answers guest questions in real time |
| **AI Recommendation** | Budget + guest-based scoring algorithm to suggest best-fit rooms |
| **Reviews System** | Guests can leave star ratings and comments per room |
| **CSRF Protection** | All forms are protected with synchronized token validation |
| **Live Room Filter** | Search, filter by type, sort by price — no page reload |
| **Glassmorphism UI** | Modern design with micro-animations, blur effects, gradient text |

## 🗂 Project Structure

```
project2/
├── admin/               # Admin-only pages (dashboard, rooms, bookings, users)
├── api/                 # JSON API endpoints (chatbot, recommend, reviews)
├── assets/
│   ├── css/style.css    # Main stylesheet
│   └── js/app.js        # Chatbot + review JS
├── config/
│   ├── config.php       # App config (reads from .env)
│   └── database.php     # PDO connection
├── includes/
│   ├── bootstrap.php    # Session + config + helpers loader
│   ├── csrf.php         # CSRF token helpers
│   ├── functions.php    # Helper functions
│   ├── header.php       # Shared HTML header + nav
│   └── footer.php       # Shared footer + chatbot widget
├── sql/schema.sql       # Full database schema + seed data
├── .env                 # Your local environment variables (not committed)
├── .env.example         # Template for new developers
├── setup.php            # One-click DB setup and seeding script
├── index.php            # Home page
├── rooms.php            # Room listing with live filter + AI recommendation
├── book.php             # Booking form + reviews
├── history.php          # User booking history
├── login.php            # Login
├── register.php         # Registration
└── logout.php           # Logout
```

## 🚀 Setup

### 1. Requirements
- PHP 8.0+
- MySQL 5.7+ or MariaDB 10.4+
- A local server: [XAMPP](https://www.apachefriends.org/) or [Laragon](https://laragon.org/)
- PHP `curl` extension enabled (for Gemini API)

### 2. Clone or copy the project
Place the project folder inside your web server's document root:
- XAMPP → `C:/xampp/htdocs/project2/`

### 3. Configure environment
Copy `.env.example` to `.env` and fill in your values:
```env
GEMINI_API_KEY=your_gemini_api_key_here
GEMINI_MODEL=gemini-2.0-flash

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=hotel_management
DB_USER=root
DB_PASS=
```
> Get a free Gemini API key at [aistudio.google.com](https://aistudio.google.com/app/apikey)

### 4. Create the database
Open phpMyAdmin and run `sql/schema.sql`, **or** just visit the setup script:
```
http://localhost/project2/setup.php
```
This creates all tables and seeds sample rooms automatically.

### 5. Open the app
```
http://localhost/project2/
```

## 🔑 Demo Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@hotel.local | Admin@1234 |
| **User** | Register a new account | — |

## 🧠 AI Features

### Chatbot (Gemini API)
The floating chat button on every page connects to `api/chatbot.php` which sends your question to the Gemini API. It acts as a hotel concierge — answering questions about rooms, check-in, cancellation, and amenities.

### Room Recommendation
The AI recommendation panel on the Rooms page uses a scoring algorithm:
- **+60 points** if the room price is within your budget
- **+40 points** if the room capacity fits your guest count
- **+20 points per matched amenity** from your preferred list

Results are sorted by score, highest first.

## 🔒 Security

- All database queries use PDO prepared statements (no SQL injection)
- Passwords are hashed with `password_hash()` (bcrypt)
- All POST forms are protected with CSRF tokens
- Input is sanitized with `htmlspecialchars()` on all output
- Gemini API key is loaded from `.env`, not hardcoded

## 🛠 Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8+ (no framework) |
| Database | MySQL with PDO |
| Frontend | Vanilla JavaScript ES6+ |
| Styling | Custom CSS (no Tailwind/Bootstrap) |
| AI | Google Gemini API |
| Fonts | Inter + Space Grotesk (Google Fonts) |

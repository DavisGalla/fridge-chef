# 🍽️ FridgeChef

> **Reduce food waste. Cook smarter. Play while you wait.**

A full-stack Laravel + Tailwind CSS web application that helps you find recipes from ingredients already in your fridge, plus a fun mini-game to enjoy while you cook.

---

## ✨ Features

| Feature | Description |
|---|---|
| 🔍 **Ingredient Search** | Enter what's in your fridge; get matching recipes instantly |
| 📖 **Recipe Details** | Full ingredient lists, step-by-step instructions, YouTube links |
| 🎮 **Raining Food Mini Game** | Click healthy falling foods; avoid junk — one mistake = game over! |
| 🌱 **Zero Waste Focus** | Match multiple ingredients to make the most of what you have |

---

## 🚀 Setup & Installation

### Requirements

- PHP 8.2+
- Composer
- Node.js 18+ & npm
- SQLite (or MySQL/PostgreSQL)

### 1. Clone the project

```bash
git clone <repo-url> fridge-chef
cd fridge-chef
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install Node dependencies & build CSS

```bash
npm install
npm run build
# For development with hot reload:
# npm run dev
```

### 4. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Set up the database (SQLite — simplest)

```bash
touch database/database.sqlite
php artisan migrate
```

### 6. Start the development server

```bash
php artisan serve
```

Open **http://localhost:8000** in your browser. 🎉

---

## 📁 Project Structure

```
fridge-chef/
├── app/
│   └── Http/
│       └── Controllers/
│           ├── HomeController.php        # Landing page
│           ├── RecipeController.php      # Ingredient search + recipe detail
│           └── GameController.php        # Mini game page
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php            # Main layout (nav, footer)
│   │   ├── home.blade.php               # Home / hero page
│   │   ├── recipes/
│   │   │   ├── index.blade.php          # Search form + results grid
│   │   │   └── show.blade.php           # Full recipe detail
│   │   └── game/
│   │       └── index.blade.php          # Raining Food mini game
│   ├── css/
│   │   └── app.css                      # Tailwind + custom styles
│   └── js/
│       ├── app.js                        # Toast, chip management
│       └── bootstrap.js                  # Axios + CSRF
├── routes/
│   └── web.php                          # All route definitions
├── tailwind.config.js                   # Tailwind theme (sage, cream colors)
├── vite.config.js                       # Vite + Laravel plugin
└── package.json
```

---

## 🎮 Mini Game Rules

- **Click** falling food items (🍎🥦🥕🫐🍌...) to score **+10 points**
- **Avoid** junk food & non-food items (🍬💣💀🍟...)
- One wrong click → **Game Over!**
- The game gets faster every 50 points (levels up)
- The game is **infinite** — play until you click something bad!

---

## 🌐 API Used

**TheMealDB** — Free recipe API  
- Endpoint: `https://www.themealdb.com/api/json/v1/1`
- No API key required for free tier
- Docs: https://www.themealdb.com/api.php

### How ingredient search works:

1. Each ingredient is sent as a separate `/filter.php?i=ingredient` request
2. Results are counted by how many ingredients match each recipe
3. Best-matching recipes are sorted to the top
4. Full details fetched for top 12 results via `/lookup.php?i=id`

---

## 🎨 Design System

| Token | Value |
|---|---|
| Primary font | Playfair Display (headings) |
| Body font | DM Sans |
| Mono font | JetBrains Mono |
| Primary color | Sage green (`#4a7650`) |
| Background | Cream (`#f9f8ed`) |
| Accent | Rust (`#c05f35`) |

---

## 🛠️ Development Commands

```bash
# Start dev server with hot reload
npm run dev & php artisan serve

# Format PHP code
./vendor/bin/pint

# Clear all caches
php artisan optimize:clear
```

---

## 📝 Notes

- No authentication is required — fully public app
- No database tables needed for core functionality (recipes come from API)
- Session-based flash messages for UX feedback
- All game logic is client-side JavaScript (no server round-trips during gameplay)

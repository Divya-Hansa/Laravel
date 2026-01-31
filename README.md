# SWAPI Laravel+Vue App

This project is a simple web application built using:

- **Laravel 11** (API-only backend)
- **Vue.js + Vite** (frontend)
- **MySQL** (database)

The backend fetches data from the public **SWAPI (Star Wars API)**, stores it locally, and exposes REST APIs.  
The frontend consumes only the Laravel APIs.

---

## Project Structure

```
swapi-project/
├── backend/    # Laravel API
└── frontend/   # Vue.js frontend
```

## Backend Setup (Laravel)

Update database credentials in `.env`, then run:

```bash
php artisan migrate
php artisan fetch:swapi
php artisan serve
```

Backend runs at:

```
http://127.0.0.1:8000
```

---

## Frontend Setup (Vue)

```bash
cd frontend
npm install
npm run dev
```

Frontend runs at:

```
http://localhost:5173
```

---

## Data Flow

```
Swapi.info -> MySQL  ←→  Laravel API  ←→  Vue Frontend
```

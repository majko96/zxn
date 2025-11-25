# ZXN Fullstack Demo

Simple fullstack project with Laravel backend and Vue 3 frontend.

---

## Project Structure

```
zxn/
├── backend/    # Laravel API
├── frontend/   # Vue 3 App
```

---

## Requirements

- PHP >= 8.1
- Composer
- Node.js >= 22
- npm
- MySQL (or another DB supported by Laravel)

---

## Backend Setup (Laravel)

1. **Navigate to the backend directory:**
   ```bash
   cd backend
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Copy `.env.example` to `.env` and configure your database settings:**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations:**
   ```bash
   php artisan migrate
   ```

6. **Start the backend server (default port 8000):**
   ```bash
   php artisan serve
   ```

---

## Frontend Setup (Vue 3)

1. **Navigate to the frontend directory:**
   ```bash
   cd ../frontend
   ```

2. **Install dependencies:**
   ```bash
   npm install
   ```

3. **Check `.env` and set `VITE_API_BASE_URL` to your backend URL:**
   ```ini
   VITE_API_BASE_URL=http://localhost:8000
   ```

4. **Start the development server:**
   ```bash
   npm run dev
   ```

Frontend should be available at:
```
http://localhost:5173
```

---

## Usage

1. Open the frontend URL in your browser.
2. Enter **UUID** and **Battery Percent**.
3. Click **Send** data will be sent to the backend and saved to the database.
4. Server response or validation messages will be displayed below the form.

---

## Notes


- Laravel validation returns JSON, so error messages are displayed in Vue.
---
# UKM FDI Laravel — Week 10, 11 & 12

This copy continues the Week 9 Laravel project.

## Included
- Week 10: controller-based CRUD, validation, REST API endpoints and JSON responses.
- Week 11: JWT-style Bearer authentication and protected write/delete API routes. Public GET program routes and POST `/api/login`.
- Week 12: program image upload (JPG/PNG/WEBP, max 2 MB), public storage, database path, display in program list, replace/delete cleanup.

## Run (Windows / Laragon)
1. Open this folder in VS Code.
2. Copy `.env.example` to `.env`.
3. Ensure SQLite is configured (default in this project). Create `database/database.sqlite` if it does not exist.
4. Terminal: `composer install`
5. `php artisan key:generate`
6. `php artisan migrate --seed`
7. `php artisan storage:link`
8. `php artisan serve`
9. Open `http://127.0.0.1:8000`

## API testing (Postman)
- `POST /api/login` JSON: `{"email":"admin@ukmfdi.test","password":"password"}`. Copy `access_token`.
- `GET /api/programs` and `GET /api/programs/{id}` can be accessed without token.
- `POST /api/programs`, `PUT/PATCH /api/programs/{id}`, and `DELETE /api/programs/{id}` require Authorization > Bearer Token.
- JSON program fields: `title`, `division`, `date` (YYYY-MM-DD), `status` (Coming Soon/Berjalan/Selesai), `location`, `description`.
- Token expires in 60 minutes. This implementation uses JWT-format (HS256) signed tokens, with `JWT_SECRET` if set or Laravel APP_KEY as signing secret.

Demo login credentials: `admin@ukmfdi.test` / `password` (seeded only).

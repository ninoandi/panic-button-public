# Panic Button — Laravel + Firebase

Migrated from the uploaded `panicbutton_web` repository.

## Decisions
- Laravel 12.x compatible structure.
- Firebase Realtime Database remains the only application data store.
- MySQL/Eloquent application data layer is not used.
- Firebase Web configuration stays masked.
- Android is not migrated because it does not need to be part of the Laravel web application.
- Existing HTML/CSS/JavaScript behavior is preserved as closely as possible.
- Embedded CSS and JavaScript are separated for maintainability.

## Run
Requirements: PHP 8.2+ and Composer.

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Firebase
Edit:

`public/assets/js/firebase-config.js`

The file intentionally contains the same masked configuration pattern as the source. Replace it only when you want to connect the migrated frontend to your Firebase project.

## Routes
- `/`
- `/rekap`
- `/user`
- `/stats`
- `/detail-perumahan?key=<perumahanID>`
- `/detail-grafik?perumahan=<perumahanID>`

## Important
Laravel is the routing/Blade/asset layer. The existing client-side Firebase access remains in JavaScript so the Firebase data structure and behavior are not redesigned during this migration.

# Migration map

## Pages
- `index.html` → `/` → `resources/views/dashboard/index.blade.php`
- `rekap.html` → `/rekap` → `resources/views/rekap/index.blade.php`
- `user.html` → `/user` → `resources/views/user/index.blade.php`
- `stats.html` → `/stats` → `resources/views/stats/index.blade.php`
- `detail-perumahan.html?key=...` → `/detail-perumahan?key=...`
- `detail-grafik.html?perumahan=...` → `/detail-grafik?perumahan=...`

## CSS
The original embedded `<style>` blocks are separated into:
`public/assets/css/`

## JavaScript
The original inline scripts are separated into:
`public/assets/js/`

## Firebase
All Firebase configuration declarations were centralized into:
`public/assets/js/firebase-config.js`

The values intentionally remain masked.

## Data model
The existing Firebase Realtime Database paths are retained. Laravel does not introduce an application MySQL layer.

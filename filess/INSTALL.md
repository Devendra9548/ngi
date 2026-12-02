# Home Page CMS - Install

Zip ke andar ki files apne Laravel project root me copy karo (same folder structure, overwrite karo).

## Naye files
- config/home_cms.php                         (sections + fields ki list)
- database/migrations/2026_12_01_..._create_home_cms_tables.php
- database/seeders/HomeCmsSeeder.php          (abhi ka content DB me daalta hai)
- app/Models/HomeContent.php, HomeItem.php
- app/Services/HomeCms.php
- app/Http/Controllers/HomeCmsController.php
- app/Http/Middleware/AdminAuth.php
- resources/views/templates/admin/cms.blade.php   (naya admin layout)
- resources/views/admin/home/*                     (dashboard + editor)
- resources/views/partials/torn-edge.blade.php

## Badli hui files (purani ka backup le lo)
- routes/web.php                     (admin/home-page routes)
- app/Http/Kernel.php                (admincms middleware alias)
- app/Http/Controllers/frontendController.php  (sirf home() badla)
- resources/views/home.blade.php     (ab sab content DB se)
- resources/views/components/header.blade.php, footer.blade.php, adminheader.blade.php

## Commands
php artisan migrate
php artisan db:seed --class=HomeCmsSeeder
php artisan config:clear && php artisan view:clear
mkdir -p public/uploads/home && chmod -R 775 public/uploads

Phir /admin login -> sidebar me "Home Page".

## Note
Video upload (50 MB) ke liye php.ini me upload_max_filesize / post_max_size 64M rakho.

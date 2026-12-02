# Pages CMS (Home + About + Team + Gallery + Blog + Contact + Privacy + Terms)

Zip ki files apne Laravel project root me copy karo (same folder structure, overwrite). Purani files ka backup le lo.

## Commands
```
php artisan migrate
php artisan db:seed --class=HomeCmsSeeder     # sirf pehli baar (home content)
php artisan db:seed --class=PagesCmsSeeder    # inner pages ka content
php artisan config:clear && php artisan view:clear && php artisan cache:clear
mkdir -p public/uploads/home && chmod -R 775 public/uploads
```
Dobara seeder chalane se us page ka content default par reset ho jata hai.

## Admin
/admin login -> sidebar "Pages" me har page ka alag tab.
Home | About Us | Our Team | Gallery | Blog Page | Contact Us | Privacy Policy | Terms & Conditions | Header & Footer

## Badli hui files
routes/web.php, app/Http/Kernel.php, app/Http/Controllers/frontendController.php (home() + blog pagination),
views: home, about, our-team, gallery, blog, contact, privacy-policy, terms-and-conditions,
components/header, footer, adminheader.

## Notes
- Gallery: "Bulk upload" se ek saath 20-50 photos. php.ini: upload_max_filesize / post_max_size 64M, max_file_uploads 50.
- Naya field/section: config/home_cms.php me add karo, admin form apne aap ban jata hai.
- Our Team me abhi 3 same placeholder members seed hue hain - asli members admin se daalo.

## Blog admin fix (v3)
Naya: app/Http/Controllers/BlogAdminController.php, resources/views/admin/blogs/*, admin/blogs-categories/* (6 purani files replace).
Badla: routes/web.php (blog routes), frontendController (blog + singleblog), single-blog, blog, home views, templates/admin/cms (jQuery + sidebar).
Naye URLs: /admin/all-blogs, /admin/add-blog (purane /all-products, /add-product redirect ho jate hain).
Purane backendController ke blog functions ab use nahi hote (delete kar sakte ho).

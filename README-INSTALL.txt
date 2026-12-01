EP LOGISTICS GLOBAL - FRONTEND STARTER

This package contains the Laravel frontend views, routes, CSS and JavaScript.

INSTALLATION
1. Make a backup copy of your existing routes/web.php and resources/views/home.blade.php.
2. Extract this ZIP into the ROOT of your Laravel project (the folder containing artisan).
3. Allow the files to merge into the existing resources, routes and public folders.
4. The included routes/web.php defines:
   /           Home
   /about      About Us
   /services   Services
   /contact    Contact
5. Run:
   php artisan optimize:clear
6. Refresh http://127.0.0.1:8000

NOTES
- This is a frontend starter. The contact form is not connected to a database or email yet.
- Replace placeholder company phone, email and address with verified details.
- The logo mark is currently a temporary globe icon. Replace it with the official EP Logistics Global logo when available.
- Images are loaded from Unsplash and require an internet connection.
- Brand colours: Burgundy #77021b, Navy #052156, Gold #f6a60f.
- The sea freight/about page image URLs may need replacing if an image provider changes its photo availability.
- No npm install or Vite build is required. W3.CSS is not required for this version; custom CSS handles the design.

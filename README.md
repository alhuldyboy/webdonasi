# Webdonasi - Pondok Pesantren Tuma'ninah Yasin

Situs sederhana untuk menerima donasi dan mempublikasikan berita/blog.

Location: c:\xampp\htdocs\webdonasi

How to run:
1. Start XAMPP Apache server.
2. Open browser and go to http://localhost/webdonasi/

Files added:
- index.php - homepage with donation form and list of posts
- donate.php - simple donation receiver (stores to data/donations.json)
- post.php - view single blog post
- assets/css/styles.css - site styles (green-yellow + white)
- assets/js/main.js - placeholder JS
- posts/posts.json - sample posts
- data/ (created after first donation) - stores donations.json

Notes:
- This is a prototype for your tugas. It's intentionally simple and stores data in JSON files.
- For production, migrate to a proper database and add CSRF/auth as needed.

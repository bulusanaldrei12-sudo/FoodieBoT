# 🤖 FOODIE BOT – Food Selling Management System
PHP + MySQL + Three.js robot chef (blue game theme). Tracks foods, sales, revenue, capital and profit in ₱ (Asia/Manila).
## Features
Login (hashed passwords, sessions) · Food CRUD + search · Transactions with auto-calculated revenue/capital/profit (prices are saved per sale, so old profit never changes) · Dashboard + Chart.js · Sales history (search, date filter, edit, delete, CSV for Excel) · Profit & Revenue with daily/weekly/monthly reports (Print → Save as PDF) · Settings · Interactive 3D robot (blinks, follows cursor/touch, waves, celebrates on save, looks confused on errors).
## Install (XAMPP)
1. Extract the ZIP; put the `foodie-bot` folder in `C:\xampp\htdocs\`.
2. Open XAMPP, start **Apache** and **MySQL**.
3. Go to http://localhost/phpmyadmin → **Import** → choose `database/foodie_bot.sql` → Go.
4. Default XAMPP settings work as-is. If yours differ, copy `config.example.php` to `config.php` and edit it.
5. Open http://localhost/foodie-bot/ (internet needed for Three.js/Chart.js CDN).
6. Login: **admin / admin123** (created on first visit). Change it in Settings right away.
## GitHub
`git init && git add . && git commit -m "Foodie Bot" && git remote add origin <your-repo-url> && git push -u origin main`. `config.php` is git-ignored. Add screenshots below.
## Deploy online
GitHub Pages can't run PHP. Use PHP/MySQL hosting (e.g. InfinityFree, Hostinger): upload files via File Manager/FTP, create a MySQL DB, import the SQL (remove the `CREATE DATABASE`/`USE` lines if needed), and create `config.php` with the host's DB details.
## Screenshots
_(add images here)_

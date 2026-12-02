# Rumah Pulang
Situs adopsi kucing dan anjing. PHP 8 native, MySQL (PDO), HTML, CSS, JS vanilla.
## Instalasi (XAMPP)
1. Salin folder ke htdocs sebagai root virtual host (path aset memakai `/assets`).
2. Impor `database/schema.sql` lewat phpMyAdmin.
3. Salin `config/database.example.php` menjadi `config/database.local.php`, sesuaikan.
4. Buat admin: `INSERT INTO users(username,password_hash) VALUES('admin','<hash>');`
   Hash: `php -r "echo password_hash('PASSWORD_KAMU', PASSWORD_DEFAULT);"`
5. Buka `/admin/login.php`.

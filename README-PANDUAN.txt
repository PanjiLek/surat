PANDUAN MENJALANKAN SIPS PRO LARAVEL

1. Ekstrak ZIP ke folder:
   C:\xampp\htdocs\

2. Buka folder project di VS Code.

3. Jalankan terminal di folder project:
   cd C:\xampp\htdocs\sips-pro-laravel-lengkap

4. Install dependency:
   composer install --no-dev

5. Buat file .env:
   copy .env.example .env

6. Generate key:
   php artisan key:generate

7. Jalankan XAMPP dan START MySQL.

8. Buat database dan tabel:
   php artisan migrate
   Jika ditanya create database, ketik: yes

9. Jalankan server:
   php artisan serve

10. Buka browser:
   http://127.0.0.1:8000

LOGIN DEFAULT:
Email    : admin@sipspro.test
Password : admin123

FITUR:
- Login admin
- Dashboard statistik
- Surat masuk
- Surat keluar
- Upload file PDF/gambar/dokumen
- Lihat file
- Edit data surat
- Hapus data surat
- Cetak/print data surat

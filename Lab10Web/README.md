# Praktikum 11 - Autentikasi dan Manajemen Sesi PHP

Project ini merupakan pengembangan dari base project Praktikum 10 (Lab10Web).

## Fitur
- Registrasi pengguna
- Password disimpan menggunakan `password_hash()`
- Login menggunakan `password_verify()`
- Session dan regenerasi session ID setelah login
- Dashboard yang hanya dapat dibuka setelah login
- Logout dan penghapusan session
- Role dasar `user` dan `admin`

## Instalasi
1. Pastikan project Praktikum 10 berada di `C:\xampp\htdocs\Lab10Web`.
2. Salin file/folder tambahan dari paket ini ke folder project yang sama.
3. Jangan menimpa file CRUD, `Form.php`, `config.php`, atau template lama.
4. Tambahkan dua method dari `database-methods-patch.txt` ke dalam class `Database`.
5. Sesuaikan `index.php` dengan router project. Pertahankan semua route Praktikum 10 yang masih digunakan.
6. Pastikan `.htaccess` menggunakan `RewriteBase /Lab10Web/`. Jika nama folder berbeda, sesuaikan.
7. Jalankan Apache dan MySQL melalui XAMPP.
8. Buka phpMyAdmin, pilih database project, lalu jalankan SQL pada `database.sql` sesuai kondisi tabel.
9. Buka `http://localhost/Lab10Web/auth/register`.
10. Daftar akun, lalu login melalui `http://localhost/Lab10Web/auth/login`.

## Daftar route
- `/auth/register`
- `/auth/login`
- `/auth/logout`
- `/dashboard/index`
- `/artikel/index`
- `/artikel/tambah`
- `/artikel/ubah`
- `/artikel/hapus`

## Pengaturan role admin
Registrasi publik selalu membuat role `user`. Untuk mengubah akun uji menjadi admin, jalankan melalui phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'email-admin-yang-digunakan';
```

Jangan menyediakan pilihan role admin pada form registrasi publik.

## Pengujian
1. Registrasi dengan data valid.
2. Coba email yang sama untuk memastikan duplikasi ditolak.
3. Coba password kurang dari 8 karakter.
4. Coba login dengan password salah.
5. Login dengan akun benar dan buka dashboard.
6. Logout, lalu coba akses dashboard kembali.
7. Pastikan kolom `password_hash` berisi hash, bukan password asli.

## Catatan integrasi
Paket ini adalah file tambahan dan contoh integrasi Praktikum 11. File `Database.php`, `config.php`, `Form.php`, dan template Praktikum 10 milik project awal harus dipertahankan. Periksa kembali nama database dan struktur tabel `users` sebelum menjalankan migrasi.

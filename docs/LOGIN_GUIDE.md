# SYAHDU — Login Guide

## Overview

SYAHDU (Sistem Yakin Amal Harian Dalam Ukhuwah) adalah aplikasi web Ramadan tracker berbasis Laravel dengan dukungan multi-user.  
Pengguna dapat membuat akun baru (register) atau login menggunakan akun yang sudah terdaftar untuk mengakses dashboard dan fitur pelacakan amal harian.

---

## Requirements

- Project SYAHDU sudah terinstall dan dapat dijalankan di environment lokal.
- File `.env` sudah dikonfigurasi dengan benar.
- Database sudah dibuat dan perintah berikut sudah dijalankan:
  - `php artisan migrate`
- (Opsional) Jika tersedia seeder akun demo, jalankan seeder untuk membuat akun contoh.

> Catatan: Jika belum ada akun demo, Anda tetap bisa menggunakan **Opsi B — Buat Akun Baru (Register)**.

---

## Option A — Login dengan Akun Demo (Seeder)

Jika project SYAHDU menyediakan seeder akun demo, biasanya akan dibuat akun pengguna standar yang bisa langsung dipakai untuk mencoba aplikasi.

**Contoh kredensial demo (placeholder aman):**

- Email: `demo@syahdu.test`
- Password: `password`

### 1. Generate akun demo dengan seeder

Jalankan perintah berikut untuk menghapus data lama dan mengisi ulang database dengan data awal (termasuk akun demo):

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:

- Menghapus seluruh tabel dan data yang ada.
- Menjalankan ulang seluruh migration.
- Menjalankan seeder yang terdaftar (termasuk seeder akun demo, jika tersedia).

### 2. Buka halaman login

1. Jalankan Laravel development server (jika belum berjalan):

   ```bash
   php artisan serve
   ```

2. Buka browser dan akses:

   ```text
   http://localhost:8000/login
   ```

3. Masukkan email dan password akun demo:
   - Email: `demo@syahdu.test`
   - Password: `password`
4. Klik **Login** untuk masuk ke dashboard SYAHDU.

> Jika seeder akun demo belum ada atau kredensial di atas tidak bekerja, gunakan **Opsi B — Buat Akun Baru (Register)**.

---

## Option B — Buat Akun Baru (Register)

Opsi ini digunakan jika Anda ingin membuat akun pribadi baru di SYAHDU.

### Langkah-langkah:

1. Pastikan server Laravel sudah berjalan:

   ```bash
   php artisan serve
   ```

2. Buka browser dan akses halaman register:

   ```text
   http://localhost:8000/register
   ```

3. Isi form registrasi dengan data berikut:
   - **Nama**: nama lengkap atau display name Anda.
   - **Email**: alamat email yang valid (contoh: `user@syahdu.test`).
   - **Password**: password yang cukup kuat.
   - **Konfirmasi Password**: ulangi password yang sama.

4. Klik tombol **Register** / **Daftar**.

5. Jika validasi berhasil, Anda akan:
   - Terdaftar sebagai user baru di database.
   - Secara otomatis **login** dan diarahkan ke **dashboard** SYAHDU.

---

## Option C — Reset Password

Jika fitur reset password sudah diaktifkan di project SYAHDU, Anda dapat menggunakannya ketika lupa password.

### Langkah-langkah:

1. Buka halaman lupa password:

   ```text
   http://localhost:8000/forgot-password
   ```

2. Masukkan email yang sudah terdaftar di SYAHDU.

3. Submit form untuk meminta link reset password.

4. Di environment lokal, email reset password biasanya:
   - Dikirim ke log (file `storage/logs/laravel.log`), atau
   - Dikirim ke tool mail testing seperti Mailpit/MailHog (jika dikonfigurasi di `.env`).

5. Buka link reset password dari log/mailpit, lalu masukkan password baru dan konfirmasi.

- Jika fitur reset password **belum tersedia** di instalasi SYAHDU Anda:
  - Status: **Belum diaktifkan**.
  - Anda dapat mengatur ulang password langsung di database (misalnya via phpMyAdmin) atau menambahkan fitur reset password menggunakan scaffolding auth Laravel.

---

## Troubleshooting

Beberapa masalah umum saat login dan cara mengatasinya:

- **Salah password**
  - Pastikan Caps Lock tidak aktif.
  - Coba reset password (jika fitur reset tersedia) atau periksa kembali data di database.

- **User belum ada**
  - Pastikan seeder akun demo sudah dijalankan: `php artisan migrate:fresh --seed`.
  - Jika tetap tidak ada, gunakan **Opsi B — Register** untuk membuat akun baru.

- **Error session / cookie**
  - Coba clear cache dan cookie browser.
  - Coba login lewat **incognito/private window**.

- **Database belum migrate**
  - Jalankan:

    ```bash
    php artisan migrate
    ```

  - Ulangi proses register atau login setelah migration sukses.

- **Vite assets tidak muncul (tampilan berantakan)**
  - Pastikan Vite dev server berjalan:

    ```bash
    npm run dev
    ```

  - Refresh halaman login/register setelah perintah ini berjalan.

---

## Security Notes

- Jangan pernah membagikan password asli akun Anda ke orang lain.
- Jika menggunakan akun demo (`demo@syahdu.test` / `password`) di environment yang akan dipublikasikan:
  - Ganti password demo agar tidak mudah disalahgunakan.
  - Pertimbangkan untuk membatasi akses akun demo hanya pada data contoh.
- Gunakan password yang kuat dan berbeda dari akun penting lain di luar SYAHDU.


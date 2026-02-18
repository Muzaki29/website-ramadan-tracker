## SYAHDU 🌙

Sistem **SYAHDU (Sistem Yakin Amal Harian Dalam Ukhuwah)** adalah aplikasi web Ramadan tracker berbasis Laravel yang membantu pengguna memantau amal ibadah harian dengan cara yang terstruktur, modern, dan mudah digunakan.  
Fokus utama SYAHDU adalah mendukung konsistensi ibadah malam Ramadan (qiyam, tilawah, doa, dan sedekah) dengan antarmuka dashboard yang rapi, progres yang jelas, serta pengelolaan data per pengguna yang aman.

---

## ✨ Features

- **Multi-user authentication**  
  Setiap pengguna memiliki akun sendiri dengan sesi login terpisah dan proteksi akses ke data pribadinya.

- **Ramadan tracker (daily targets, tilawah, notes)**  
  Pantau target harian (shalat malam, tilawah, sedekah, dan doa), update progres, dan simpan catatan/refleksi per malam.

- **Prayer time API integration (Aladhan API)**  
  Integrasi dengan API waktu salat (seperti **Aladhan API**) untuk menampilkan jadwal Isya, Tarawih, dan Witr berdasarkan lokasi.

- **Progress calculation system**  
  Perhitungan progres mingguan/bulanan, jumlah malam yang tercapai, dan ringkasan pencapaian Ramadan.

- **Dashboard modern UI**  
  Tampilan dashboard dengan desain modern, mendukung dark mode, animasi halus, dan layout responsif.

- **Settings (location & timezone)**  
  Pengaturan lokasi dan zona waktu untuk menyesuaikan jadwal ibadah dan tampilan data.

- **Secure authorization with Policies**  
  Laravel Policies digunakan untuk membatasi akses resource (catatan, progres, dsb.) hanya kepada pemiliknya.

---

## 🏗 Tech Stack

- **Framework**: [Laravel ^12.0](https://laravel.com) (PHP ^8.2)
- **Templating**: Blade
- **Frontend**: Tailwind CSS (v4, via Laravel preset)
- **Bundler**: Vite
- **Database**: MySQL atau SQLite
- **API Eksternal**: Aladhan API (Prayer Times)

---

## 📂 Project Structure (Important Folders)

- `app/Services`  
  Berisi service class untuk logika bisnis terpisah dari controller, misalnya penghitungan progres Ramadan, integrasi API jadwal salat, dan helper domain lain.

- `app/Policies`  
  Menyimpan Laravel Policies yang mengatur hak akses setiap model (misalnya: hanya pemilik yang boleh melihat/mengubah catatan amalnya).

- `app/Http/Controllers`  
  Controller HTTP untuk menangani request utama: auth, dashboard, tracker Ramadan, pengaturan user, dsb. Di sinilah route `web.php` diarahkan.

- `resources/views`  
  Blade templates untuk seluruh tampilan: layout utama, navbar, halaman auth (login/register), dashboard Ramadan, dan komponen UI lainnya.

- `routes/web.php`  
  Definisi route berbasis web (HTTP) untuk halaman publik, auth, dan area dashboard Ramadan. Di sini juga dihubungkan dengan controller dan middleware (auth, policies, dsb.).

---

## ⚙️ Installation (Local Development)

Berikut langkah-langkah menjalankan SYAHDU secara lokal.

### 1. Clone repository

```bash
git clone https://github.com/your-username/syahdu.git
cd syahdu
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Salin file environment

```bash
cp .env.example .env
```

Di Windows (PowerShell), Anda bisa menggunakan:

```bash
copy .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Konfigurasi database

Atur variabel berikut di file `.env` sesuai environment Anda:

- `APP_NAME=SYAHDU`
- `APP_ENV=local`
- `APP_DEBUG=true`
- `APP_URL=http://localhost`

Konfigurasi database (pilih salah satu, misalnya MySQL):

- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=syahdu`
- `DB_USERNAME=root`
- `DB_PASSWORD=`

Untuk SQLite, Anda bisa membuat file `database/database.sqlite` dan mengubah:

- `DB_CONNECTION=sqlite`

### 6. Migrasi database

```bash
php artisan migrate
```

Jika tersedia seeder khusus untuk data awal (contoh pengguna demo, setting default, dsb.):

```bash
php artisan db:seed
```

### 7. Install frontend dependencies

```bash
npm install
```

### 8. Jalankan Vite dev server

```bash
npm run dev
```

### 9. Jalankan Laravel development server

```bash
php artisan serve
```

Aplikasi kemudian dapat diakses melalui:

```text
http://localhost:8000
```

---

## 🧪 Running Tests

SYAHDU menggunakan test bawaan Laravel (PHPUnit) untuk menjaga kualitas kode dan keamanan fitur inti.

Untuk menjalankan seluruh test:

```bash
php artisan test
```

Secara umum, test diharapkan mencakup:

- **Authentication & authorization**  
  Login, register, proteksi route dashboard, akses berdasarkan role/policy.

- **CRUD data Ramadan tracker**  
  Pencatatan, pembaruan, dan penghapusan catatan/progres amal harian per pengguna.

- **Policies & data isolation**  
  Memastikan user tidak bisa mengakses resource milik user lain.

- **API integration**  
  Pengujian lapisan integrasi (service) terhadap API jadwal salat (bisa dengan mocking).

---

## 🔒 Security Notes

- **Data isolation per user**  
  Setiap catatan dan progres Ramadan disimpan terikat ke user ID, dengan akses dibatasi oleh middleware `auth` dan policies.

- **Policies implemented**  
  Laravel Policies digunakan untuk mengontrol siapa yang dapat melihat, mengubah, atau menghapus resource tertentu.

- **CSRF protection**  
  Semua form web dilindungi oleh CSRF token bawaan Laravel.

- **FormRequest validation**  
  Validasi input dilakukan menggunakan Form Request atau validator Laravel untuk mencegah input yang tidak valid.

- **API caching**  
  Respon dari API jadwal salat dapat dicache agar lebih cepat dan mengurangi beban permintaan ke API eksternal.

---

## 🚀 Future Improvements

- **Gamification**  
  Penambahan sistem poin, badge, atau streak untuk mendorong konsistensi ibadah.

- **Mobile version**  
  Optimalisasi pengalaman pada perangkat mobile, termasuk kemungkinan PWA atau aplikasi mobile terpisah.

- **Push notification**  
  Notifikasi pengingat sebelum waktu ibadah penting (Isya, Tarawih, Witr, dsb.).

- **Deployment guide**  
  Dokumentasi khusus untuk deployment ke lingkungan production (contoh: VPS, Laravel Forge, Docker).

---

## 📜 License

Proyek **SYAHDU** dirilis di bawah lisensi **MIT**.  
Silakan gunakan, modifikasi, dan distribusikan sesuai ketentuan lisensi tersebut.

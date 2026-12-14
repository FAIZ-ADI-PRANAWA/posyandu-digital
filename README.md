# Posyandu Digital — Sistem Informasi KMS Digital & Jadwal Imunisasi

Aplikasi web berbasis **Laravel 12** untuk membantu kader Posyandu mencatat data balita, memantau pertumbuhan anak melalui grafik **Kartu Menuju Sehat (KMS) Digital** berdasarkan standar **Permenkes RI No. 2 Tahun 2020**, mengelola jadwal imunisasi dasar wajib, mencetak laporan PDF, serta mengirimkan pengingat ke WhatsApp orang tua.

---

## Fitur Utama

- **Autentikasi Kader Posyandu:** Login/logout berbasis session Laravel (tanpa registrasi publik), seluruh rute utama dilindungi middleware `auth`.
- **Dashboard Posyandu:**
  - 4 kartu ringkasan: Total Balita Aktif, Ditimbang Bulan Ini, Perlu Pemantauan Gizi, dan Jadwal Imunisasi.
  - Tabel **Daftar Balita Perlu Pemantauan Gizi** (status gizi *Berat Badan Kurang* / *Berat Badan Sangat Kurang*) dan **Pengingat Imunisasi Bulan Ini**.
- **Manajemen Data Balita:**
  - CRUD data balita & orang tua, pencarian berdasarkan Nama/NIK, serta filter jenis kelamin.
  - Validasi NIK wajib 16 digit unik dan normalisasi otomatis nomor WhatsApp (`08...` menjadi `628...`).
  - Otomatisasi pembuatan 7 jadwal imunisasi dasar wajib di dalam `DB::transaction()` saat pendaftaran balita baru.
- **Pencatatan Penimbangan Bulanan:**
  - Hitung usia (`umur_bulan`) otomatis dari tanggal lahir ke tanggal timbang (`Carbon::diffInMonths`).
  - Pratinjau otomatis usia dan klasifikasi status gizi BB/U sebelum disimpan.
  - Validasi anti-duplikasi penimbangan pada usia bulan yang sama (dengan opsi perbarui data).
  - Klasifikasi status gizi otomatis sesuai **Permenkes RI No. 2 Tahun 2020** (`Berat Badan Sangat Kurang`, `Berat Badan Kurang`, `Berat Badan Normal`, `Risiko Berat Badan Lebih`).
- **Grafik KMS Digital (Chart.js):**
  - Grafik pertumbuhan interaktif BB/U dengan tombol toggle **0–24 Bulan** dan **0–60 Bulan**.
  - Menampilkan 5 kurva referensi (`-3 SD`, `-2 SD`, `Median`, `+1 SD`, `+2 SD`) sesuai jenis kelamin anak dan garis pertumbuhan berat badan aktual.
- **Jadwal Imunisasi & Pengingat WhatsApp (`wa.me`):**
  - Checklist imunisasi pada profil balita serta halaman khusus jadwal imunisasi jatuh tempo/terlewat.
  - Tombol **Kirim WA** untuk mengirim ringkasan penimbangan atau pengingat jadwal imunisasi ke orang tua.
- **Cetak PDF & Laporan Bulanan (`barryvdh/laravel-dompdf`):**
  - **Cetak Kartu KMS (PDF)** berkop Posyandu dari halaman profil balita.
  - **Laporan Bulanan Posyandu** dengan filter bulan & tahun (rekap Sasaran `S`, Ditimbang `D`, Partisipasi `D/S`, distribusi status gizi, detail penimbangan) serta ekspor PDF.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel 12
- **Database:** MySQL
- **Frontend:** Laravel Blade, Tailwind CSS (CDN), Alpine.js (CDN)
- **Visualisasi Grafik:** Chart.js (CDN)
- **Generator PDF:** `barryvdh/laravel-dompdf`

---

## Struktur Tabel Database

- `users` — Akun kader Posyandu
- `balita` — Data identitas balita dan orang tua
- `standar_antropometri` — Referensi BB/U 0–60 bulan (Laki-laki & Perempuan) sesuai Permenkes RI No. 2 Tahun 2020
- `penimbangan` — Riwayat pengukuran berat badan, tinggi badan, lingkar kepala, dan status gizi otomatis
- `jenis_imunisasi` — 7 master imunisasi dasar wajib (`HB-0` hingga `DPT-HB-Hib & MR Lanjutan`)
- `riwayat_imunisasi` — Jadwal dan status pelaksanaan imunisasi per balita

---

## Cara Instalasi & Menjalankan Secara Lokal

1. **Clone repositori ini**
   ```bash
   git clone <url-repositori-github-anda>
   cd posyandu-digital
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Salin dan sesuaikan file `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Atur konfigurasi database MySQL dan lokal pada `.env`:
   ```env
   APP_TIMEZONE=Asia/Jakarta
   APP_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=posyandu_digital
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Buat database MySQL `posyandu_digital` lalu jalankan migrasi & seeder**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Jalankan server pengembangan Laravel**
   ```bash
   php artisan serve
   ```
   Buka aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Akun Login Default (Seeder)

- **Email:** `kader@posyandu.test`
- **Kata Sandi:** `password`

---

## Menjalankan Pengujian

```bash
php artisan test --filter="BalitaManagementTest|PenimbanganTest|KmsDanImunisasiTest|DashboardDanLaporanTest"
```

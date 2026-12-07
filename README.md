# Aplikasi Absensi Karyawan Outsourcing (OS)

Aplikasi web sederhana untuk mencatat kehadiran karyawan outsourcing berdasarkan lokasi penempatan (site).

**Teknologi:** Laravel 12, MySQL, Vue.js 3 (CDN), Bootstrap 5 (CDN)

## Fitur

1. **Data karyawan**: ID, nama lengkap, dan site. Tersedia 6 karyawan fiktif di 2 site (via seeder).
2. **Absen masuk dan pulang**: pilih karyawan dari daftar, tanggal dan jam dicatat otomatis dari server (zona waktu Asia/Jakarta).
3. **Validasi absensi**:
   - Absen masuk lebih dari sekali pada hari yang sama ditolak
   - Absen pulang lebih dari sekali pada hari yang sama ditolak
   - Absen pulang sebelum absen masuk ditolak
   - Validasi dilakukan di backend, ditambah unique constraint `(employee_id, date)` di database
4. **Riwayat dan rekap**: nama, site, tanggal, jam masuk, jam pulang, dengan filter tanggal dan site.
5. **Responsif**: nyaman dipakai di komputer maupun ponsel.

## Cara Menjalankan

Syarat: PHP 8.2+, Composer, MySQL.

```bash
git clone https://github.com/nadintaaalwaz/absensi-os.git
cd absensi-os
composer install
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `absensi_os`, lalu atur `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=absensi_os
DB_USERNAME=root
DB_PASSWORD=
APP_TIMEZONE=Asia/Jakarta
```

Jalankan migrasi, seeder, dan server:

```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Data Awal (Seeder)

| ID | Nama | Site |
|---|---|---|
| OS-001 | Budi Santoso | PT Maju Jaya - Surabaya |
| OS-002 | Kim Jisoo | PT Maju Jaya - Surabaya |
| OS-003 | Arsya Maheswara | PT Maju Jaya - Surabaya |
| OS-004 | Namiya Diraya | RS Sehat Sentosa - Kediri |
| OS-005 | Rudi Hartono | RS Sehat Sentosa - Kediri |
| OS-006 | Mala Artadinata | RS Sehat Sentosa - Kediri |

## Endpoint API

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/employees` | Daftar karyawan |
| POST | `/api/attendance/check-in` | Absen masuk |
| POST | `/api/attendance/check-out` | Absen pulang |
| GET | `/api/attendance?date=&site=` | Riwayat dengan filter |

## Skenario Pengujian

| Skenario | Hasil |
|---|---|
| Pulang sebelum masuk | Ditolak |
| Masuk pertama kali | Berhasil |
| Masuk kedua kali | Ditolak |
| Pulang pertama kali setelah masuk | Berhasil |
| Pulang kedua kali | Ditolak |
| Filter tanggal dan site | Data tersaring sesuai filter |

Untuk mengulang pengujian dari awal: `php artisan migrate:fresh --seed`

## Tautan Demo

(https://drive.google.com/file/d/1TO1LRBlkZZ0AqPyME8sRfKhoQEC2_K8C/view?usp=sharing)
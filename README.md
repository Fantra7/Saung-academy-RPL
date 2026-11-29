# Saung Academy — Sistem Manajemen Bimbingan Belajar, Absensi QR & Pemantauan Orang Tua

**Saung Academy** adalah aplikasi berbasis web dan *Progressive Web App* (PWA) yang dirancang untuk mendigitalisasi operasional bimbingan belajar mulai dari jenjang TK/SD, SMP, hingga SMA/SMK. Sistem ini menghubungkan **Admin**, **Mentor**, dan **Orang Tua/Wali** secara *real-time* melalui pemindaian kartu identitas berbasis QR Code serta pelaporan capaian belajar harian.

---

## Fitur Utama Sistem

### Level 1 — Absensi QR Code & Pemantauan Real-Time Orang Tua
1. **Kartu Identitas QR Siswa (`ID Card`)**: Pembuatan kode QR unik otomatis untuk setiap siswa terdaftar lengkap dengan fitur cetak kartu dan penerbitan ulang (*reissue*) jika kartu hilang.
2. **QR Scanner Absensi (Kamera & Input Manual)**: Pemindaian kartu QR siswa melalui kamera perangkat maupun input kode manual oleh Admin/Mentor untuk mencatat *Check-In* (Hadir/Terlambat) dan *Check-Out* (Selesai Belajar).
3. **Portal Orang Tua (*Mobile-First* & PWA)**:
   - **Live Status Card**: Indikator status belajar anak secara langsung (*Sedang Aktif Belajar*, *Siap Dijemput*, atau *Jadwal Berikutnya*).
   - **Pusat Notifikasi Otomatis**: Pemberitahuan otomatis saat siswa melakukan *Check-In*, *Check-Out*, maupun saat sesi kelas ditutup oleh mentor.
   - **Halaman Cek Cepat Publik (`/cek-siswa/{qr_code}`)**: Memungkinkan wali/penjemput memindai QR pada kartu fisik siswa menggunakan kamera ponsel biasa.

### Level 2 — Evaluasi Capaian Mentor, Transcript Report & Rekapitulasi Admin
1. **Laporan & Capaian Harian Mentor**: Mentor dapat menginput materi yang telah dikuasai siswa, area perbaikan, skor pemahaman (`1–100`), serta menandai rekomendasi **Sesi Remedial** beserta jadwal penguatannya.
2. **Transcript Report & Cetak PDF**: Orang tua dapat memantau perkembangan akademik anak per pertemuan dan mengunduh/mencetak rapor perkembangan dalam format PDF.
3. **Laporan & Rekapitulasi Admin**: Rekap statistik kehadiran dan nilai per kelas maupun per siswa dengan filter rentang tanggal, cetak laporan, serta **Export CSV / Excel**.

---

## Arsitektur & Stack Teknologi

| Komponen | Teknologi yang Digunakan |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (PHP 8.2+) |
| **Database** | PostgreSQL (`db_saung_academy`) |
| **Frontend & Styling** | Blade Templates, Tailwind CSS, Alpine.js, Vite |
| **QR Code Generator & Scanner** | `simplesoftwareio/simple-qrcode` (SVG) & `html5-qrcode` |
| **Dukungan Mobile** | Progressive Web App (`manifest.json` & Service Worker `sw.js`) |

---

## Skema Relasi Tabel Database (13 Tabel)

1. `users` — Akun autentikasi terpadu dengan peran (`admin`, `mentor`, `parent`).
2. `mentors` — Profil tenaga pengajar yang terhubung ke `users`.
3. `guardians` — Profil orang tua/wali siswa yang terhubung ke `users`.
4. `students` — Data induk peserta didik (NIS, nama lengkap, jenjang, kelas).
5. `student_guardian` — Tabel relasi *many-to-many* antara siswa dan wali.
6. `id_cards` — Penyimpanan kode QR unik aktif dan riwayat kartu identitas siswa.
7. `subjects` — Data master mata pelajaran.
8. `courses` — Data kelas/program belajar yang menghubungkan mata pelajaran dan mentor.
9. `enrollments` — Pendaftaran peserta didik ke kelas aktif.
10. `class_sessions` — Jadwal pertemuan harian kelas beserta topik materi dan status sesi (`scheduled`, `ongoing`, `completed`, `cancelled`).
11. `attendances` — Log kehadiran siswa per sesi (`present`, `late`, `excused`), waktu *check-in*, dan waktu *check-out*.
12. `notifications` — Riwayat notifikasi *real-time* untuk akun orang tua/wali.
13. `session_notes` — Catatan evaluasi capaian mentor per siswa per pertemuan, skor pemahaman, dan flag rekomendasi remedial.

---

## Panduan Instalasi Lokal

1. **Prasyarat Sistem**:
   - PHP 8.2+ dengan ekstensi `pgsql`, `pdo_pgsql`, dan `zip` aktif.
   - Composer, Node.js & NPM, serta PostgreSQL Server.
2. **Konfigurasi Environment**:
   - Salin `.env.example` menjadi `.env`, lalu sesuaikan koneksi database PostgreSQL (`DB_CONNECTION=pgsql`, `DB_DATABASE=db_saung_academy`).
3. **Instalasi Dependensi & Migrasi Database**:
   ```bash
   composer install
   npm install
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan db:seed --class=SessionNoteSeeder
   npm run build
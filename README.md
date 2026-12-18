# Saung Academy — Sistem Manajemen Bimbingan Belajar, Absensi QR & Pemantauan Orang Tua

**Saung Academy** adalah aplikasi berbasis web dan *Progressive Web App* (PWA) untuk mengelola operasional bimbingan belajar mulai dari jenjang TK/SD, SMP, hingga SMA/SMK. Aplikasi ini menghubungkan **Admin**, **Mentor**, **Orang Tua/Wali**, dan **Siswa** dalam satu sistem mencakup pendaftaran mandiri, absensi berbasis Kartu ID QR, catatan belajar harian, pembayaran tagihan kelas, hingga penggajian mentor.

Dikembangkan oleh **Tim Zingiber** untuk memenuhi kebutuhan sistem informasi akademik dan dokumentasi *Software Requirements Specification* (SRS) Rekayasa Perangkat Lunak.

---

## Spesifikasi Kebutuhan Sistem

Berdasarkan dokumen **Laporan SRS RPL — Tim Zingiber**, berikut spesifikasi perangkat keras, perangkat lunak, dan server yang digunakan untuk pengembangan serta operasional sistem:

### 1. Spesifikasi Perangkat Keras (*Hardware Specification*)

| Komponen | Spesifikasi |
| :--- | :--- |
| **Processor** | Intel Core i3 / AMD Ryzen 3 |
| **RAM** | Minimal 4 GB |
| **Storage** | SSD 256 GB |
| **Perangkat** | Laptop / PC |

### 2. Spesifikasi Perangkat Lunak (*Software Specification*)

| Software | Keterangan |
| :--- | :--- |
| **OS** | Windows 10/11 |
| **Code Editor** | Visual Studio Code |
| **Bahasa Pemrograman** | PHP 8.5 / JavaScript |
| **Framework** | Laravel 13 (`13.44`), Tailwind CSS v4, Alpine.js, Vite |
| **Database** | PostgreSQL (`db_saung_academy`) |

### 3. Spesifikasi Server

Spesifikasi server merupakan kebutuhan perangkat keras dan perangkat lunak untuk menjalankan aplikasi serta menyimpan data siswa, absensi, jadwal, dan aktivitas pembelajaran.

| Komponen | Spesifikasi |
| :--- | :--- |
| **Processor** | Minimal 2 vCPU |
| **RAM** | Minimal 4 GB |
| **Storage** | SSD 50 GB |
| **OS** | Ubuntu Server 22.04 LTS |

---

## Fitur Utama Sistem

### 1. Pendaftaran Mandiri & Manajemen Profil
* **Registrasi Pengguna Baru (`/register`):** Pendaftaran mandiri untuk peran **Siswa Baru**, **Orang Tua/Wali**, dan **Mentor**. Pendaftaran siswa baru otomatis menerbitkan Nomor Induk Siswa (NIS), kartu identitas QR digital, serta pendaftaran kelas pilihan.
* **Pengaturan Profil & Foto (`/profile`):** Seluruh peran (Admin, Mentor, Orang Tua, dan Siswa) dapat mengunggah foto profil dengan pratinjau langsung, memperbarui nama akun, serta mengganti kata sandi.

### 2. Admin
* **Manajemen Data Master & Akademik:** Mengelola data siswa, orang tua/wali, mentor, mata pelajaran, program kelas, pendaftaran siswa (*enrollments*), dan jadwal sesi pertemuan.
* **Cetak Kartu ID QR Siswa:** Menerbitkan kode QR unik (UUID) secara otomatis untuk setiap siswa lengkap dengan halaman cetak kartu identitas.
* **QR Scanner Absensi:** Memindai kartu QR siswa melalui kamera perangkat maupun input manual/scanner USB untuk mencatat *Check-In* dan *Check-Out*.
* **Otomatisasi Notifikasi Kelas Berakhir (*Scheduler*):** Mengecek sesi kelas yang melewati jam selesai (`end_time`) setiap menit secara otomatis, melakukan *auto check-out*, dan mengirim notifikasi siap jemput ke akun Orang Tua.
* **Manajemen Pembayaran Siswa:** Membuat tagihan satuan maupun menerbitkan tagihan bulanan massal, memeriksa bukti transfer orang tua, dan memverifikasi status **Lunas**.
* **Slip Gaji & Pencairan Honor Mentor:** Menghitung honor mengajar berdasarkan jumlah sesi, menambahkan bonus/potongan, menerbitkan slip gaji, serta mencatat pencairan dana ke rekening mentor.

### 3. Mentor / Guru
* **Manajemen Sesi Kelas:** Membuka sesi pertemuan harian, mencatat topik materi yang diajarkan, mengelola presensi peserta didik, dan menutup sesi.
* **Laporan & Capaian Siswa:** Mengisi evaluasi per pertemuan meliputi materi yang dikuasai, area perbaikan, skor pemahaman (`1–100`), serta rekomendasi jadwal klinik penguatan/remedial.
* **Slip Gaji & Honor:** Melihat rincian slip gaji per periode, memantau status pencairan honor, dan mencetak slip gaji.

### 4. Orang Tua / Wali (Portal PWA)
* **Live Status Card (*Auto-Refresh*):** Memantau status kehadiran anak secara langsung di ponsel (*Sedang Aktif Belajar*, *Siap Dijemput*, atau jadwal kelas berikutnya).
* **Pusat Notifikasi:** Menerima pemberitahuan otomatis saat anak melakukan *Check-In*, *Check-Out*, maupun saat jam kelas berakhir.
* **Cek Publik Kartu QR (`/cek-siswa/{uuid}`):** Memeriksa status kehadiran cepat dengan memindai QR pada kartu fisik siswa tanpa perlu masuk terlebih dahulu.
* **Rapor Perkembangan (*Transcript Report*):** Melihat catatan evaluasi mentor per pertemuan dan mencetak laporan perkembangan dalam format PDF.
* **Pembayaran Belajar:** Melihat rincian tagihan, mengirim konfirmasi pembayaran (Transfer Bank, QRIS, atau Tunai) beserta bukti bayar, dan mencetak kuitansi resmi berstatus **LUNAS**.

### 5. Siswa (Ruang Belajar Siswa)
* **Login Fleksibel:** Masuk ke portal menggunakan **NIS** maupun **Email** siswa.
* **Kartu Presensi Digital:** Menampilkan kode QR pribadi langsung dari layar ponsel untuk dipindai saat tiba dan pulang kelas.
* **Jadwal & Catatan Evaluasi:** Melihat jadwal kelas hari ini, jadwal pertemuan berikutnya, riwayat kehadiran, serta skor dan catatan masukan dari mentor.

---

## Struktur Database (15 Tabel PostgreSQL)

Aplikasi ini menggunakan database PostgreSQL **`db_saung_academy`** yang terdiri atas 15 tabel utama:

1. **Autentikasi & Profil:** `users`, `mentors`, `guardians`, `students`, `student_guardian`, `id_cards`
2. **Kurikulum & Penjadwalan:** `subjects`, `courses`, `enrollments`, `class_sessions`
3. **Presensi, Evaluasi & Notifikasi:** `attendances`, `session_notes`, `notifications`
4. **Keuangan & Penggajian:** `payments`, `mentor_payrolls`

---

## Panduan Instalasi & Menjalankan Proyek

### 1. Clone Repository & Instal Dependensi
```bash
git clone [https://github.com/Fantra7/Saung-academy-RPL.git](https://github.com/Fantra7/Saung-academy-RPL.git)
cd Saung-academy-RPL
composer install
npm install

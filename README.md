ABSENSI SISWA IKHBAR2

Sistem Informasi Absensi 3 Peran (Admin, Guru, Siswa)
Dibangun menggunakan PHP murni, struktur modular, dan mudah dikembangkan.

📂 Struktur Utama

Struktur dioptimalkan agar rapi, scalable, dan jelas per-role.

dashboard.php → pusat routing backend (admin & guru)

index.php → routing publik (landing)

siswa.php → routing khusus dashboard siswa

includes/ → koneksi, fungsi umum, middleware akses

pages/user/ → layout backend admin & guru (header, navbar, sidebar, footer)

pages/siswa/ → layout dashboard siswa

views/

views/admin/ → modul admin

views/guru/ → modul guru

views/siswa/ → modul siswa

views/absen/ → logika absensi

views/auth/ → login/logout

views/landing/ → tampilan publik

assets/ → CSS, JS, gambar, ikon

db/ → SQL dan konfigurasi database

🧩 Fitur Utama

Fitur difokuskan untuk memenuhi kebutuhan sekolah dasar–menengah.

🔒 Multi-Role (Admin / Guru / Siswa)

Admin

Manajemen siswa

Manajemen guru

Manajemen kelas

Rekap absensi global

Laporan PDF / Excel

Dashboard statistik lengkap

Guru

Rekap absensi kelas yang diajar

Melihat siswa di kelasnya

Input keterangan tambahan kehadiran (opsional)

Dashboard ringkas (harian/mingguan)

Siswa

Isi absensi (foto + device)

Melihat riwayat pribadi

Dashboard sederhana

Edit profil sendiri

🧱 Modul Backend
Admin

admin/siswa/* → CRUD siswa

admin/kelas/* → CRUD kelas

admin/guru/* → CRUD guru

admin/rekap/* → rekapitulasi harian/bulanan

admin/laporan/* → export laporan

admin/dashboard.php

Guru

guru/kelas/* → lihat siswa kelasnya

guru/rekap/* → rekap absensi kelas

guru/dashboard.php

Siswa

siswa/formabsen.php

siswa/riwayat.php

siswa/dashboard.php

🔐 Akses Role
Modul / Folder	Admin	Guru	Siswa
Dashboard backend	✅	✅	❌
Dashboard siswa	❌	❌	✅
CRUD Siswa	✅	❌	❌
CRUD Kelas	✅	❌	❌
CRUD Guru	✅	❌	❌
Rekap absensi	✅	✅	❌
Absensi diri	❌	❌	✅
Laporan (PDF/Excel)	✅	⚠️	❌
Profil	✅	✅	✅
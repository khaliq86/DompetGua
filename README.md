# 💰 DompetGua — Personal Expense Tracker

**Aplikasi Pencatat Keuangan Pribadi Modern, Responsif, & Real-Time**

[![Live Demo](https://img.shields.io/badge/Live_Demo-dompetgua.free.je-4f46e5?style=for-the-badge&logo=googlechrome&logoColor=white)](https://dompetgua.free.je/)
[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)

_Pantau arus kas pemasukan dan pengeluaran harianmu dengan antarmuka yang bersih, kalender interaktif, visualisasi grafik dinamis, serta ekspor laporan keuangan siap cetak._

---

## 🌐 Live Demo

Coba langsung aplikasi secara online tanpa perlu instalasi:

👉 **[https://dompetgua.free.je/](https://dompetgua.free.je/)**

> 💡 **Tips:** Pada halaman utama/login, klik tombol **"Masuk dengan Akun Demo"** untuk langsung masuk ke dashboard dengan data simulasi transaksi yang sudah terisi otomatis.

---

## 🖼️ Preview Aplikasi

|                Halaman Login & Akun Demo                |               Dashboard Utama (Light Mode)                |
| :-----------------------------------------------------: | :-------------------------------------------------------: |
|   ![Halaman Login DompetGua](docs/preview-login.png)    | ![Dashboard Light Mode](docs/preview-dashboard-light.png) |
|                **Dashboard (Dark Mode)**                |         **Kalender Interaktif & Rincian Harian**          |
| ![Dashboard Dark Mode](docs/preview-dashboard-dark.png) |     ![Kalender Interaktif](docs/preview-calendar.png)     |

---

## 📖 Tentang Proyek

**DompetGua** adalah aplikasi web _Personal Expense Tracker_ berbasis **Laravel** yang dirancang untuk membantu pengguna mencatat, mengelompokkan, dan menganalisis kondisi keuangan pribadi secara praktis. Aplikasi ini dilengkapi dengan dukungan penuh tampilan responsif (_Mobile-First_), tema **Dark Mode / Light Mode**, serta fitur **Akun Demo** satu klik bagi pengunjung yang ingin langsung mencoba tanpa mendaftar.

---

## ✨ Fitur Utama

- 🔐 **Sistem Autentikasi & Akun Demo 1-Klik**
    - Registrasi, login, pengelolaan profil, dan isolasi data pribadi per pengguna (_multi-user_).
    - Tombol **"Masuk dengan Akun Demo"** di halaman login yang otomatis mengisi contoh transaksi awal agar pengunjung dapat langsung mengeksplorasi dashboard.

- 📊 **Ringkasan Arus Kas Real-Time**
    - Tiga kartu indikator utama: **Sisa Saldo** (dilengkapi status kesehatan arus kas), **Total Pemasukan**, dan **Total Pengeluaran**.

- 💸 **Manajemen Transaksi Lengkap (CRUD)**
    - Tambah pemasukan maupun pengeluaran dengan pilihan kategori otomatis yang menyesuaikan tipe transaksi.
    - Edit transaksi melalui modal interaktif serta konfirmasi aman sebelum menghapus data.

- 📈 **Visualisasi Data & Analitik (Chart.js)**
    - **Doughnut Chart:** Menampilkan persentase dan nominal pengeluaran berdasarkan kategori.
    - **Bar Chart:** Membandingkan total pemasukan dan pengeluaran secara berdampingan.
    - Warna teks dan grid grafik otomatis menyesuaikan saat tema **Dark Mode** diaktifkan.

- 📅 **Kalender Keuangan Interaktif**
    - Navigasi bulanan dengan indikator titik hijau (pemasukan) dan merah (pengeluaran) pada setiap tanggal.
    - Klik tanggal tertentu untuk melihat rincian transaksi harian serta tombol catat cepat (_prefill date_).

- 🔍 **Pencarian & Filter Multi-Kriteria**
    - Filter riwayat transaksi berdasarkan **Bulan**, **Kata Kunci Judul**, **Tipe Transaksi** (Masuk/Keluar), dan **Kategori**.

- 📄 **Ekspor Laporan Keuangan (CSV, Excel, & PDF)**
    - Unduh laporan transaksi yang sudah difilter ke dalam format `.csv`, `.xlsx` (Excel), maupun laporan `.pdf` yang dilengkapi kop dokumen, ringkasan saldo, dan grafik batang persentase kategori.

- 🌓 **Desain Responsif & Dark Mode**
    - Tampilan adaptif untuk layar HP (kartu ringkas & _accordion form_), Tablet, hingga Desktop (tabel proporsional), dilengkapi penyimpanan preferensi tema otomatis.

---

## 🛠️ Teknologi yang Digunakan

| Lapisan                     | Teknologi / Library                                                        |
| :-------------------------- | :------------------------------------------------------------------------- |
| **Backend Framework**       | Laravel (PHP 8.2+)                                                         |
| **Database**                | MySQL / MariaDB / SQLite                                                   |
| **Frontend & Styling**      | Blade Template, Tailwind CSS, Google Fonts (_Plus Jakarta Sans_ & _Inter_) |
| **Interaktivitas & Grafik** | Vanilla JavaScript (ES6+), Chart.js, Lucide Icons                          |
| **Ekspor Laporan**          | DomPDF (PDF Generator), PhpSpreadsheet (Excel `.xlsx`), CSV Stream         |

---

## 📁 Struktur Direktori Utama

```text
DompetGua/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php          # Logika ringkasan, filter & data kalender
│   │   ├── TransactionController.php        # Proses CRUD transaksi pengguna
│   │   ├── TransactionExportController.php  # Ekspor laporan ke PDF & Excel
│   │   └── Auth/DemoLoginController.php     # Autentikasi otomatis Akun Demo
│   └── Models/
│       └── Transaction.php                  # Relasi & skema data transaksi
├── database/
│   └── migrations/                          # Struktur tabel users & transactions
├── docs/                                    # Screenshot preview aplikasi untuk README
├── public/
│   └── js/
│       ├── tailwind-setup.js                # Konfigurasi tema gelap/terang Tailwind
│       ├── guest.js                         # Interaktivitas halaman Login & Register
│       └── dashboard.js                     # Logika kalender, Chart.js, modal & responsivitas
├── resources/
│   └── views/
│       ├── dashboard.blade.php              # Halaman utama dashboard pengguna
│       ├── layouts/guest.blade.php          # Layout halaman autentikasi
│       └── exports/                         # Template laporan PDF siap cetak
└── routes/
    └── web.php                              # Definisi rute web aplikasi
```

---

## ⚙️ Panduan Instalasi (Lokal)

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer kamu:

### 1. Prasyarat

Pastikan di komputer kamu sudah terpasang:

- **PHP** >= 8.2
- **Composer**
- **MySQL / MariaDB** (atau gunakan SQLite)
- **Git**

### 2. Clone Repository

```bash
git clone https://github.com/khaliq86/DompetGua.git
cd DompetGua
```

### 3. Instal Dependensi PHP

```bash
composer install
```

### 4. Konfigurasi Environment (`.env`)

Salin file contoh `.env.example` menjadi `.env` dan buat _application key_:

```bash
cp .env.example .env
php artisan key:generate
```

Buka file `.env` dan sesuaikan pengaturan database kamu:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dompetku
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrasi Database

Jalankan migrasi untuk membuat seluruh tabel yang dibutuhkan:

```bash
php artisan migrate
```

### 6. Jalankan Server Lokal

```bash
php artisan serve
```

Buka browser dan akses **`http://127.0.0.1:8000`**.

---

## 🚀 Tutorial Penggunaan Aplikasi

### 1. Masuk ke Aplikasi

- **Cara Cepat (Demo):** Kunjungi [https://dompetgua.free.je/](https://dompetgua.free.je/), lalu klik tombol **"Masuk dengan Akun Demo"** untuk langsung masuk ke dashboard dengan data simulasi.
- **Akun Pribadi:** Klik **Daftar / Register**, isi nama, email, dan kata sandi untuk mulai mencatat keuanganmu sendiri.

### 2. Mencatat Transaksi Baru

1. Pada panel **"Catat Transaksi Baru"** (di layar HP ketuk panel tersebut untuk membuka formulir), pilih tipe transaksi: **Pengeluaran** atau **Pemasukan**.
2. Isi **Judul/Keterangan** (misalnya: _Makan Siang_ atau _Gaji Bulanan_).
3. Masukkan **Nominal** dalam Rupiah.
4. Pilih **Kategori** yang sesuai dan tentukan **Tanggal** transaksi.
5. Klik **Simpan Transaksi**. Kartu saldo, grafik, kalender, dan riwayat akan langsung diperbarui.

### 3. Menggunakan Kalender Interaktif

- Lihat kalender bulanan untuk memantau tanggal mana saja yang memiliki aktivitas keuangan (ditandai titik **hijau** untuk pemasukan dan **merah** untuk pengeluaran).
- Klik pada salah satu tanggal untuk melihat rincian transaksi khusus di hari tersebut pada panel sebelah kanan.
- Klik tombol **"+ Catat"** di panel rincian harian untuk langsung mengisi formulir transaksi pada tanggal yang sedang dipilih.

### 4. Mencari, Mengedit, & Menghapus Transaksi

- Gunakan bilah **Filter** di bagian atas untuk menyaring data berdasarkan **Periode Bulan** (pojok kanan atas), **Pencarian Judul**, **Tipe**, atau **Kategori**.
- Klik ikon **Pensil (Edit)** pada baris transaksi untuk mengubah nominal, kategori, atau tanggal, lalu klik **Simpan Perubahan**.
- Klik ikon **Tempat Sampah (Hapus)** untuk menghapus transaksi yang tidak diinginkan.

### 5. Mengunduh Laporan Keuangan

- Klik tombol **Excel** atau **PDF** di bagian atas dashboard untuk mengunduh rekap transaksi sesuai filter yang sedang aktif dalam format `.xlsx` maupun dokumen `.pdf` formal.

---

## 🤝 Kontribusi

Kontribusi, laporan _bug_, maupun saran pengembangan fitur baru sangat terbuka! Silakan buat _Issue_ atau ajukan _Pull Request_ pada repository ini.

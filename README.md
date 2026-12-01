# LaundryKu

**Sistem Manajemen Laundry Modern**

LaundryKu adalah aplikasi berbasis web untuk membantu pengelolaan operasional usaha laundry secara terintegrasi. Aplikasi ini menyediakan pengelolaan pelanggan, layanan, paket, transaksi, pembayaran, laporan keuangan, serta manajemen pengguna berdasarkan hak akses.

## Tampilan Aplikasi

<!-- Tambahkan screenshot halaman utama dan dashboard di sini -->

## Fitur Utama

### Admin
- Dashboard dan ringkasan operasional.
- Manajemen pelanggan.
- Manajemen layanan dan paket laundry.
- Manajemen transaksi dan pembayaran.
- Manajemen staf dan hak akses.
- Laporan transaksi dan keuangan.
- Pengelolaan pengeluaran dan laba rugi.
- Activity log.
- Pengaturan landing page, testimoni, dan galeri.

### Kasir
- Dashboard kasir.
- Pengelolaan transaksi laundry.
- Manajemen data pelanggan.
- Pengelolaan pembayaran.

### Owner
- Dashboard pemilik.
- Pemantauan laporan operasional.
- Laporan laba rugi.
- Pemantauan aktivitas sistem.

### Fitur Lainnya
- Pelacakan status pesanan.
- Barcode pada transaksi.
- Ekspor laporan Excel.
- Sistem poin loyalitas pelanggan.
- Landing page informasi layanan laundry.

## Teknologi

| Teknologi | Keterangan |
|---|---|
| PHP | 8.3+ |
| Laravel | 13 |
| MySQL / SQLite | Database |
| Tailwind CSS | Styling |
| Alpine.js | Interaksi frontend |
| Vite | Frontend build tool |
| Composer | Dependency management |
| npm | Package management |

## Persyaratan Instalasi

Pastikan perangkat sudah memiliki:

- PHP 8.3 atau lebih baru.
- Composer 2.x.
- Node.js dan npm.
- MySQL atau SQLite.
- Ekstensi PHP yang dibutuhkan Laravel.

## Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/jamal236/laundryku.git
cd laundryku
```

### 2. Install Dependency

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
```

Kemudian sesuaikan konfigurasi database pada file `.env`.

Contoh konfigurasi MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Migrasi Database

```bash
php artisan migrate
```

### 6. Build Frontend

```bash
npm run build
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui:

```text
http://127.0.0.1:8000
```

## Struktur Proyek

```text
laundryku/
├── app/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── composer.json
└── package.json
```

## Developer

**Jamalul Husnil Mubaraq**

GitHub: [@jamal236](https://github.com/jamal236)


## License

Distribusi dan penggunaan proyek ini mengikuti ketentuan lisensi proyek sumber. Silakan lihat file `LICENSE` untuk informasi selengkapnya.
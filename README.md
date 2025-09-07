# Sistem Pengaduan Masyarakat - Humas Polda Jawa Tengah

Aplikasi web untuk mengelola pengaduan masyarakat yang ditujukan kepada Humas Polda Jawa Tengah. Sistem ini memungkinkan masyarakat untuk mengajukan pengaduan secara online dan admin untuk mengelola serta menindaklanjuti pengaduan tersebut.

## ✨ Fitur Aplikasi

### 🏠 Portal Masyarakat
- **Form Pengaduan Online**: Masyarakat dapat mengajukan pengaduan dengan mudah
- **Upload Bukti**: Mendukung upload file gambar (JPG, PNG) dan dokumen PDF
- **Kategori Pengaduan**: Kriminal, Lalu Lintas, Korupsi, Terorisme, Cyber Crime, dan Lainnya
- **Interface Responsif**: Dapat diakses dari desktop maupun mobile
- **Tema Police/Sheriff**: Desain yang sesuai dengan identitas kepolisian

### 👮‍♂️ Panel Admin
- **Dashboard Admin**: Overview statistik pengaduan dan laporan terbaru
- **Manajemen Laporan**: Melihat semua pengaduan yang masuk dengan pagination
- **Detail Pengaduan**: Melihat informasi lengkap pengaduan termasuk bukti yang diupload
- **Update Status**: Mengubah status pengaduan (Menunggu, Diproses, Selesai, Ditolak)
- **Catatan Tindak Lanjut**: Menambahkan catatan untuk setiap pengaduan
- **Hapus Pengaduan**: Menghapus pengaduan yang tidak valid
- **Viewer Bukti**: Modal untuk melihat gambar bukti dalam ukuran penuh

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 12.24.0
- **Frontend**: Blade Templates, Tailwind CSS, Custom CSS
- **Database**: MySQL
- **Icons**: Font Awesome 6.0
- **File Storage**: Laravel Storage (Local/Public)
- **Authentication**: Laravel Multi-Guard (Admin & User)

## 📋 Persyaratan Sistem

- PHP >= 8.3
- Composer
- Node.js & NPM
- MySQL/MariaDB
- Web Server (Apache/Nginx) atau Laravel Artisan Serve

## 🚀 Cara Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd humas-pol-main
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install NPM dependencies
npm install
```

### 3. Konfigurasi Environment
```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=humas_polda
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database
Buat database MySQL dengan nama sesuai konfigurasi (contoh: `humas_polda`)

### 6. Migrasi Database
```bash
php artisan migrate
```

### 7. Create Storage Link
```bash
php artisan storage:link
```

### 8. Compile Assets
```bash
npm run dev
# atau untuk production
npm run build
```

### 9. Jalankan Aplikasi
```bash
php artisan serve
```

Aplikasi akan dapat diakses di `http://localhost:8000`

## 👤 Akun Admin Default

Untuk membuat akun admin pertama, jalankan command berikut di terminal:

```bash
php artisan tinker
```

Kemudian execute kode berikut:
```php
$admin = new App\Models\Admin();
$admin->name = 'Admin Humas';
$admin->email = 'admin@polda.jateng.go.id';
$admin->password = Hash::make('password123');
$admin->save();
```

**Login Admin:**
- Email: `admin@polda.jateng.go.id`
- Password: `password123`

> ⚠️ **Penting**: Segera ganti password default setelah login pertama!

## 📖 Cara Penggunaan

### Untuk Masyarakat

1. **Mengakses Portal**
   - Buka website di browser
   - Klik tombol "BUAT PENGADUAN" di navbar

2. **Mengisi Form Pengaduan**
   - Isi data pribadi (nama, email, nomor HP, alamat)
   - Pilih kategori pengaduan yang sesuai
   - Tulis detail pengaduan dengan jelas
   - Upload bukti pendukung (opsional)
   - Klik "Kirim Pengaduan"

3. **Konfirmasi**
   - Sistem akan menampilkan pesan konfirmasi
   - Pengaduan akan masuk ke sistem dengan status "Menunggu"

### Untuk Admin

1. **Login ke Panel Admin**
   - Klik "Admin" di navbar
   - Masukkan email dan password admin
   - Akan diarahkan ke dashboard admin

2. **Melihat Dashboard**
   - Dashboard menampilkan statistik pengaduan
   - Melihat 5 pengaduan terbaru
   - Grafik status pengaduan

3. **Mengelola Laporan**
   - Klik menu "Laporan" untuk melihat semua pengaduan
   - Gunakan tombol "Detail" untuk melihat detail pengaduan
   - Gunakan tombol "Hapus" untuk menghapus pengaduan

4. **Menindaklanjuti Pengaduan**
   - Buka detail pengaduan
   - Lihat informasi lengkap termasuk bukti (jika ada)
   - Update status pengaduan sesuai progress
   - Tambahkan catatan tindak lanjut
   - Klik "Update Status" untuk menyimpan

5. **Logout**
   - Klik tombol "Keluar" di pojok kanan navbar admin

## 📁 Struktur Database

### Tabel `pengaduans`
- `id` - Primary key
- `nama` - Nama pelapor
- `email` - Email pelapor
- `nomor_hp` - Nomor telepon pelapor
- `alamat` - Alamat lengkap pelapor
- `kategori` - Kategori pengaduan
- `deskripsi` - Detail pengaduan
- `foto_video` - Path file bukti (nullable)
- `status` - Status pengaduan (menunggu/diproses/selesai/ditolak)
- `catatan_tindak_lanjut` - Catatan dari admin (nullable)
- `created_at` - Tanggal pengaduan dibuat
- `updated_at` - Tanggal terakhir diupdate

### Tabel `admins`
- `id` - Primary key
- `name` - Nama admin
- `email` - Email admin (unique)
- `password` - Password terenkripsi
- `created_at` - Tanggal akun dibuat
- `updated_at` - Tanggal terakhir diupdate

## 🎨 Kustomisasi Tema

Aplikasi menggunakan tema police/sheriff dengan skema warna:
- **Primary**: Gradient biru gelap ke coklat `#1a365d → #8B5A3C`
- **Accent**: Emas `#FFD700`
- **Background**: Glass morphism dengan backdrop blur
- **Icons**: Font Awesome dengan tema kepolisian

Untuk mengubah tema, edit file:
- `resources/views/layouts/app.blade.php` (Layout publik)
- `resources/views/layouts/admin.blade.php` (Layout admin)
- File CSS di setiap view untuk styling khusus

## 🐛 Troubleshooting

### Error "No application encryption key"
```bash
php artisan key:generate
```

### Error "The storage link has been connected"
```bash
php artisan storage:link
```

### Error Database Connection
- Pastikan MySQL/MariaDB sudah running
- Cek konfigurasi database di file `.env`
- Pastikan database sudah dibuat

### Error Permission Denied (Linux/macOS)
```bash
sudo chmod -R 755 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

### Error NPM/Node
```bash
npm cache clean --force
npm install
```

## 📝 Development Notes

### Menambah Data Sample
```bash
php artisan tinker
```

```php
// Buat pengaduan sample
$pengaduan = new App\Models\Pengaduan();
$pengaduan->nama = 'John Doe';
$pengaduan->alamat = 'Jl. Sample No. 123';
$pengaduan->nomor_hp = '081234567890';
$pengaduan->email = 'john@example.com';
$pengaduan->kategori = 'Kriminal';
$pengaduan->deskripsi = 'Deskripsi pengaduan sample';
$pengaduan->status = 'menunggu';
$pengaduan->save();
```

### Backup Database
```bash
mysqldump -u root -p humas_polda > backup.sql
```

### Restore Database
```bash
mysql -u root -p humas_polda < backup.sql
```

## 🤝 Kontribusi

Untuk berkontribusi pada project ini:
1. Fork repository
2. Buat branch fitur baru
3. Commit perubahan
4. Push ke branch
5. Buat Pull Request

## 📄 Lisensi

Project ini dibuat untuk keperluan internal Humas Polda Jawa Tengah.

## 📞 Kontak

Untuk pertanyaan atau dukungan teknis, hubungi:
- **Developer**: [Your Name]
- **Email**: [your.email@example.com]
- **Institusi**: Humas Polda Jawa Tengah

---

**© 2025 Humas Polda Jawa Tengah - Sistem Pengaduan Masyarakat**

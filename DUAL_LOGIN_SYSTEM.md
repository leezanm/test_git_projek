# Sistem Autentikasi Dual Login - Peserta dan Kakitangan

## Ringkasan Perubahan

Sistem login telah diperbarui untuk mendukung dua tipe pengguna dengan cara login yang berbeza:

### 1. **Peserta** 
- **Login ID**: Menggunakan No. SSM
- **Halaman Login**: `/login`
- **Guard**: `participant`
- **Database Field**: `no_ssm`

### 2. **Kakitangan & Pentadbir**
- **Login ID**: Menggunakan Alamat Emel
- **Halaman Login**: `/login/staff`
- **Guard**: `staff`
- **Database Field**: `email`

### 3. **Halaman Pemilihan**
- **URL**: `/login/selection`
- Menampilkan dua pilihan login untuk peserta dan kakitangan
- Mengarahkan pengguna ke halaman login yang sesuai

---

## File yang Diubah/Dibuat

### Views (Blade Templates)
1. **`resources/views/auth/login-selection.blade.php`** (BARU)
   - Halaman pemilihan type login
   - Menyediakan pilihan untuk Peserta dan Kakitangan
   - Desain responsif dengan kartu interaktif

2. **`resources/views/auth/login-staff.blade.php`** (BARU)
   - Halaman login untuk kakitangan
   - Menggunakan input email alih-alih No. SSM
   - Tema warna ungu untuk membedakan dari peserta

3. **`resources/views/auth/login.blade.php`** (DIUBAH)
   - Ditambahkan tombol kembali ke halaman pemilihan
   - Tetap menggunakan No. SSM untuk peserta

4. **`resources/views/welcome.blade.php`** (DIUBAH)
   - Semua link login dijalankan ke `login.selection`
   - Pengguna sekarang memilih tipe login mereka

### Controllers
1. **`app/Http/Controllers/Auth/AuthenticatedSessionController.php`** (DIUBAH)
   - Menggunakan `participant` guard
   - Autentikasi menggunakan `no_ssm` dan `password`
   - Menangani logout untuk kedua jenis pengguna

2. **`app/Http/Controllers/Auth/StaffAuthenticatedSessionController.php`** (BARU)
   - Menangani autentikasi kakitangan
   - Menggunakan `staff` guard
   - Autentikasi menggunakan `email` dan `password`
   - Validasi bahwa pengguna bukan peserta
   - Menyediakan halaman pemilihan

### Middleware
1. **`app/Http/Middleware/SetAuthGuard.php`** (BARU)
   - Mendeteksi guard mana yang aktif
   - Mengatur context guard untuk operasi berikutnya
   - Memastikan operasi autentikasi menggunakan guard yang benar

2. **`app/Http/Middleware/AuthenticateWithEitherGuard.php`** (BARU)
   - Memeriksa apakah pengguna diautentikasi melalui salah satu guard
   - Mengizinkan akses ke rute terlindungi untuk kedua jenis pengguna
   - Mengarahkan ke halaman pemilihan jika tidak diautentikasi

### Configuration
1. **`config/auth.php`** (DIUBAH)
   - Menambahkan dua guard baru:
     - `participant`: Menggunakan `users_no_ssm` provider
     - `staff`: Menggunakan `users_email` provider
   - Menambahkan dua provider baru:
     - `users_no_ssm`: Menggunakan kolom `no_ssm` untuk identifikasi
     - `users_email`: Menggunakan kolom `email` untuk identifikasi

### Routes
1. **`routes/web.php`** (DIUBAH)
   - Menambahkan rute `login/selection`
   - Menambahkan rute `login/staff` (GET dan POST)
   - Mengubah middleware route dari `auth` ke custom middleware:
     - `AuthenticateWithEitherGuard` - memeriksa autentikasi
     - `SetAuthGuard` - mengatur context guard
   - Route `/logout` bekerja untuk kedua jenis pengguna

---

## Alur Login

### Untuk Peserta:
1. Kunjungi `/login/selection`
2. Klik "Masuk Sebagai Peserta"
3. Masukkan No. SSM dan Kata Laluan
4. Diarahkan ke Dashboard

### Untuk Kakitangan:
1. Kunjungi `/login/selection`
2. Klik "Masuk Sebagai Kakitangan"
3. Masukkan Alamat Emel dan Kata Laluan
4. Validasi dilakukan untuk memastikan user bukan peserta
5. Diarahkan ke Dashboard

---

## Fitur Keamanan

1. **Validasi Peran**: 
   - Peserta hanya dapat login melalui portal peserta
   - Kakitangan hanya dapat login melalui portal kakitangan
   - Jika ada percubaan silang, login ditolak dengan pesan error yang tepat

2. **Dual Guard System**: 
   - Setiap tipe user memiliki guard-nya sendiri
   - Mencegah konflik autentikasi
   - Memastikan session management yang tepat

3. **Logout Fleksibel**: 
   - Sistem secara otomatis mendeteksi guard mana yang aktif
   - Logout bekerja untuk kedua jenis pengguna
   - Session dan token diinvalidasi dengan benar

---

## Struktur Database

User table memerlukan field berikut:
- `id` - Primary Key
- `no_ssm` - No. SSM untuk peserta (unique, nullable)
- `email` - Email untuk kakitangan (unique)
- `password` - Hash password
- `name` - Nama pengguna
- `role` - Enum dengan nilai: 'participant', 'admin', 'reviewer'
- `company_name` - Nama perusahaan (untuk peserta)

---

## Testing Checklist

- [ ] Peserta dapat login dengan No. SSM
- [ ] Kakitangan dapat login dengan Email
- [ ] Peserta tidak dapat login melalui portal kakitangan
- [ ] Kakitangan tidak dapat login melalui portal peserta
- [ ] Logout bekerja dengan benar untuk kedua jenis user
- [ ] Dashboard dapat diakses setelah login
- [ ] Remembering login berfungsi
- [ ] Error messages ditampilkan dengan benar
- [ ] Responsive design bekerja di mobile
- [ ] Navigasi dari welcome page bekerja dengan benar


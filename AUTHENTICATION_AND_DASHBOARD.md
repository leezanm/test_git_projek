# Sistem Autentikasi dan Dashboard - SP3-POC PQC

Dokumentasi lengkap untuk sistem autentikasi dan dashboard utama aplikasi SP3-POC PQC.

## Gambaran Keseluruhan

Sistem telah dilengkapi dengan:
- ✅ Halaman login (Daftar Masuk)
- ✅ Halaman pendaftaran (Daftar Akaun)
- ✅ Dashboard sebagai halaman utama selepas login
- ✅ Halaman pendaratan (Landing Page)
- ✅ Sistem autentikasi lengkap dengan validasi
- ✅ Proteksi rute dengan middleware 'auth'

## Struktur File

### Pelanggan (Frontend)

```
resources/views/
├── layouts/
│   ├── auth.blade.php          # Layout untuk halaman autentikasi
│   └── app.blade.php           # Layout utama untuk aplikasi
├── auth/
│   ├── login.blade.php         # Halaman login
│   └── register.blade.php      # Halaman pendaftaran
├── dashboard.blade.php         # Halaman dashboard
└── welcome.blade.php           # Halaman pendaratan
```

### Kawalan (Backend)

```
app/Http/Controllers/
├── Auth/
│   ├── AuthenticatedSessionController.php    # Logik login/logout
│   └── RegisteredUserController.php          # Logik pendaftaran
├── DashboardController.php                   # Logik dashboard
└── PermohonanController.php                  # Logik modul permohonan
```

### Rute

```
routes/web.php
├── GET  /                               # Halaman pendaratan / redirect
├── GET  /login                          # Borang login
├── POST /login                          # Proses login
├── GET  /register                       # Borang pendaftaran
├── POST /register                       # Proses pendaftaran
├── POST /logout                         # Proses logout
├── GET  /dashboard                      # Dashboard (Require Auth)
└── Rute Permohonan (Require Auth)       # Semua rute permohonan
```

## Aliran Autentikasi

### 1. Pendaftaran Akaun Baru

```
Pelawat → GET /register
        ↓
Papar Borang Pendaftaran
        ↓
Pengguna Isikan Maklumat (Nama, Email, Kata Laluan)
        ↓
POST /register
        ↓
Validasi Data:
  - Nama: diperlukan, string, max 255 aksara
  - Email: diperlukan, email valid, unik
  - Kata Laluan: diperlukan, dikonfirmasikan, kuat
        ↓
Buat Pengguna Baharu (Hash Kata Laluan)
        ↓
Auto-Login Pengguna
        ↓
Redirect → Dashboard dengan pesan kejayaan
```

### 2. Login

```
Pelawat (Tidak Login) → GET /login
                    ↓
        Papar Borang Login
                    ↓
        Pengguna Isikan Email & Kata Laluan
                    ↓
        POST /login (dengan Remember Me - pilihan)
                    ↓
        Validasi Email & Kata Laluan
                    ↓
        Autentikasi Berjaya?
        ├─ YA  → Regenerate Session → Redirect ke Dashboard
        └─ TIDAK → Kembali dengan Error Message
```

### 3. Logout

```
Pengguna Login → Klik Logout
             ↓
        POST /logout
             ↓
        Invalidate Session
             ↓
        Redirect → Halaman Pendaratan
```

### 4. Proteksi Rute

```
Pengguna Tidak Login → Akses Rute /dashboard
                    ↓
        Middleware 'auth' Periksa
                    ↓
        Tidak Login?
        ├─ YA  → Redirect ke /login
        └─ TIDAK → Lanjut ke Dashboard
```

## Halaman Login

**URL:** `GET /login`
**File:** `resources/views/auth/login.blade.php`

### Ciri-Ciri:
- Borang dengan input: Email, Kata Laluan, Remember Me
- Validasi error display
- Link ke halaman pendaftaran
- Link "Lupa kata laluan" (untuk masa depan)
- Design gradient biru dengan SVG icon
- Responsif untuk mobile dan desktop

### Contoh HTML:
```html
<form action="{{ route('login') }}" method="POST">
    @csrf
    <input type="email" name="email" required>
    <input type="password" name="password" required>
    <input type="checkbox" name="remember">
    <button type="submit">Daftar Masuk</button>
</form>
```

## Halaman Pendaftaran

**URL:** `GET /register`
**File:** `resources/views/auth/register.blade.php`

### Ciri-Ciri:
- Borang dengan input: Nama, Email, Kata Laluan, Konfirmasi Kata Laluan
- Validasi error display
- Link ke halaman login
- Persyaratan kata laluan yang kuat
- Pengesahan unik email
- Design konsisten dengan login

### Contoh HTML:
```html
<form action="{{ route('register') }}" method="POST">
    @csrf
    <input type="text" name="name" required>
    <input type="email" name="email" required>
    <input type="password" name="password" required>
    <input type="password" name="password_confirmation" required>
    <button type="submit">Pendaftaran</button>
</form>
```

## Halaman Dashboard

**URL:** `GET /dashboard`
**Memerlukan:** Autentikasi (Middleware 'auth')
**File:** `resources/views/dashboard.blade.php`

### Ciri-Ciri Dashboard:

1. **Bahagian Sambutan**
   - Ucapan personal "Selamat Datang, [Nama]!"
   - Tarikh hari ini
   - Penerangan sistem

2. **Kad Statistik** (4 Kad)
   - Jumlah Permohonan (Total)
   - Dalam Draf (Count)
   - Diluluskan (Count)
   - Ditolak (Count)

3. **Aplikasi Terbaru**
   - 5 permohonan terbaru pengguna
   - Status badge (warna-warni)
   - Link "Lihat Semua"

4. **Paparan Pantas** (Quick Actions)
   - Buat Permohonan Baru
   - Lihat Senaraian Permohonan

5. **Maklumat Sokongan**
   - Tarikh penting
   - Maklumat hubungan

## Halaman Pendaratan (Landing Page)

**URL:** `GET /` (redirect berdasarkan status autentikasi)
**File:** `resources/views/welcome.blade.php`

### Ciri-Ciri:

1. **Navigasi Top**
   - Logo dan nama sistem
   - Link login/register untuk pelawat
   - Link dashboard untuk pengguna login

2. **Bahagian Hero**
   - Tajuk besar dengan gradient
   - Huraian sistem
   - Tombol CTA (Mulai Sekarang / Daftar Masuk)
   - Maklumat kepercayaan

3. **Bahagian Ciri-Ciri** (6 Kad)
   - Pendaftaran Dalam Talian
   - Dashboard Pemantauan
   - Pemprosesan Pantas
   - Muat Naik Dokumen
   - Notifikasi E-mel
   - Keamanan Tinggi

4. **Bahagian CTA**
   - Ajakan untuk mendaftar
   - Tombol Daftar Akaun Baru / Daftar Masuk

5. **Footer**
   - Pautan Pantas
   - Maklumat dan FAQ
   - Maklumat Hubungan
   - Hak Cipta

## Model Pengguna

**File:** `app/Models/User.php`

### Atribut:
```php
protected $fillable = [
    'name',
    'email',
    'password',
];

protected $hidden = [
    'password',
    'remember_token',
];
```

### Hubungan:
```php
public function permohonan()
{
    return $this->hasMany(Permohonan::class);
}
```

## Pengeposan Middleware

**Fail:** `app/Http/Middleware/Authenticate.php`

- Middleware `auth` melindungi rute yang memerlukan autentikasi
- Pengunjung tidak autentikasi akan dirujuk ke `/login`
- Konfigurasi dalam `routes/web.php`:

```php
Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // ... rute lainnya
});
```

## Pengesahan Borang

### Login Validation:
```php
$request->validate([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);
```

### Pendaftaran Validation:
```php
$request->validate([
    'name' => ['required', 'string', 'max:255'],
    'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
    'password' => ['required', 'confirmed', Rules\Password::defaults()],
]);
```

## Pesan Flash dan Notifikasi

### Login Berjaya:
```
"Selamat datang kembali!"
```

### Pendaftaran Berjaya:
```
"Akaun berjaya dibuat. Selamat datang!"
```

### Error Login:
```
"E-mel atau kata laluan tidak sah."
```

## Pengaturan Aplikasi

### config/app.php
```php
'timezone' => 'Asia/Kuala_Lumpur',
'locale' => 'ms',
```

### .env Configuration:
```
APP_NAME="SP3-POC PQC"
SESSION_LIFETIME=120
REMEMBER_ME_LIFETIME=525600
```

## Ujian Senario

### Senario 1: Pendaftaran Pengguna Baru
1. Lawati `/register`
2. Isikan nama, email, kata laluan
3. Klik Pendaftaran
4. ✅ Sepatutnya auto-login dan redirect ke dashboard

### Senario 2: Login Pengguna Sedia Ada
1. Lawati `/login`
2. Isikan email dan kata laluan yang sah
3. Klik Daftar Masuk
4. ✅ Sepatutnya redirect ke dashboard

### Senario 3: Akses Rute Terlindung Tanpa Login
1. Lawati `/dashboard` tanpa login
2. ✅ Sepatutnya redirect ke `/login`

### Senario 4: Logout
1. Login ke sistem
2. Klik logout dari menu pengguna
3. ✅ Sepatutnya redirect ke halaman pendaratan

### Senario 5: Validasi Pendaftaran
1. Daftar dengan email yang sudah wujud
2. ✅ Sepatutnya tunjuk error "Email sudah didaftarkan"
3. Daftar dengan kata laluan lemah
4. ✅ Sepatutnya tunjuk error "Kata laluan tidak cukup kuat"

## Keselamatan

### Perlindungan:
- ✅ CSRF Protection (Token dalam borang)
- ✅ Hash Kata Laluan (bcrypt)
- ✅ Session Management
- ✅ Middleware Authentication
- ✅ Email Unique Validation
- ✅ Password Confirmation

### Best Practices:
- Semua kata laluan disimpan sebagai hash
- Session di-regenerate selepas login
- CSRF token wajib untuk semua POST request
- Email mesti unik di dalam sistem

## Kustomisasi Masa Depan

### Ciri-ciri yang Boleh Ditambah:
1. Password Reset / Lupa Kata Laluan
2. Email Verification
3. Two-Factor Authentication
4. Social Login (Google, Facebook)
5. User Profile Management
6. Activity Logging
7. Custom Error Pages

## Troubleshooting

### Masalah: Borang login tidak berfungsi
**Penyelesaian:**
1. Periksa database connection di `.env`
2. Jalankan `php artisan migrate` jika belum
3. Periksa CSRF token dalam borang

### Masalah: Session tidak disimpan
**Penyelesaian:**
1. Periksa `.env` SESSION_DRIVER
2. Jalankan `php artisan cache:clear`
3. Periksa cookies dalam browser

### Masalah: Email unique validation fail
**Penyelesaian:**
1. Jalankan `php artisan migrate`
2. Periksa table `users` di database
3. Periksa duplikat email

## Perintah CLI Berguna

```bash
# Migrate database
php artisan migrate

# Reset database
php artisan migrate:refresh

# Buat pengguna test
php artisan tinker
>>> User::create(['name' => 'Test', 'email' => 'test@test.com', 'password' => Hash::make('password')])

# Clear cache
php artisan cache:clear
php artisan config:cache

# Jalankan aplikasi
php artisan serve
```

## Maklumat Kontak

**Support Email:** support@sp3pocpqc.gov.my
**Telefon:** +603-1234-5678
**Jam Operasi:** Isnin - Jumaat, 9am - 5pm

---

**Versi:** 1.0.0
**Dikemaskini:** Januari 2024
**Status:** ✅ Siap untuk Produksi

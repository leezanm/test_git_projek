# MODUL PERMOHONAN - SISTEM SP3-POC PQC

## Gambaran Keseluruhan

Modul Permohonan adalah komponen utama Sistem Pengurusan dan Pemantauan Program (SP3-POC PQC) yang membolehkan peserta program untuk membuat, mengemukakan, dan memantau status permohonan mereka secara atas talian.

## Struktur Sistem

### Database
- **Jadual `permohonan`**: Menyimpan maklumat permohonan utama
- **Jadual `ahli_projek`**: Menyimpan maklumat ahli-ahli projek (relationships one-to-many)

### Models
- `Permohonan`: Model utama untuk permohonan dengan relasi ke User dan AhliProjek
- `AhliProjek`: Model untuk ahli projek dengan relasi ke Permohonan

### Controller
- `PermohonanController`: Menangani semua operasi CRUD dan logik bisnis untuk permohonan

### Views
1. **index.blade.php**: Senaraian permohonan pengguna
2. **create.blade.php**: Borang permohonan dengan struktur tab (7 tab)
3. **edit.blade.php**: Borang edit permohonan (hanya untuk draf)
4. **show.blade.php**: Paparan butiran permohonan lengkap
5. **status.blade.php**: Paparan status alur permohonan

### Policy
- `PermohonanPolicy`: Mengawal akses dan otorisasi permohonan

## Struktur Tab Borang Permohonan

Borang permohonan dibahagikan kepada 7 tab untuk kemudahan:

### Tab 1: Maklumat Permohonan
- Nama Syarikat
- No. Pendaftaran Syarikat
- Tahun Penubuhan
- Alamat Syarikat (Berdaftar)
- Kategori Syarikat
- Bidang Perniagaan
- Maklumat Ketua Projek (Nama, No. KP, Jawatan, E-mel, No. Telefon, No. H/P)

### Tab 2: Maklumat Ahli Projek
- Nama Ahli
- No. KP
- Jawatan
- E-mel
- No. H/P
- *Boleh menambah lebih dari satu ahli*

### Tab 3: Latar Belakang Syarikat
- Pengalaman dalam Bidang Teknologi Kuantum
  - Tempoh penglibatan
  - Projek yang pernah dijalankan
  - Tahun dan status (aktif/tidak aktif/tamat)

### Tab 4: Cadangan Teknologi POC PQC
- Tajuk Cadangan
- Tahap TRL (TRL 1-9)
- Skop Projek (Keselamatan Data, Komunikasi Selamat, Kriptografi, Lain-lain)
- Objektif Projek
- Hasil Yang Dijangka
- Kategori Cadangan

### Tab 5: Sumber dan Keperluan Projek
- Perlukan Geran? (Ya/Tidak)
- Jumlah Geran Yang Dipohon (RM) - *jika ya*
- Sumber Tambahan / Sokongan
- Keperluan Khas (Peralatan, Kemudahan Makmal, Akses Khusus, dsb)

### Tab 6: Dokumen Sokongan
- Profil Syarikat (PDF)
- Salinan Pendaftaran Syarikat SSM (PDF)
- CV Pasukan Teknikal (PDF)
- Kertas Cadangan Penuh (PDF)
- Garis Masa Pelaksanaan Projek - 6 Bulan (PDF)
- Jadual Perancangan Projek - 6 Bulan (Excel)

### Tab 7: Perakuan dan Pengesahan
- Pernyataan Kebenaran
- Nama Penuh Penandatangan
- Jawatan Penandatangan
- Tandatangan Digital / Imej Cop Syarikat

## Status Permohonan

Permohonan mempunyai 5 status:

1. **Draf**: Permohonan masih dalam bentuk draf, boleh diubah/diedit
2. **Dikemukakan**: Permohonan telah dikemukakan untuk semakan
3. **Semakan**: Permohonan sedang disemak oleh panel penilai
4. **Diluluskan**: Permohonan telah diluluskan
5. **Ditolak**: Permohonan telah ditolak (dengan catatan penolakan)

## Alur Permohonan

```
Draf → Dikemukakan → Semakan → Diluluskan
                          ↓
                       Ditolak
```

## Routes

```
GET     /permohonan              - Senaraian permohonan
GET     /permohonan/create       - Borang buat permohonan
POST    /permohonan              - Simpan permohonan baru
GET     /permohonan/{id}         - Lihat butiran permohonan
GET     /permohonan/{id}/edit    - Borang edit permohonan
PATCH   /permohonan/{id}         - Kemaskini permohonan
PATCH   /permohonan/{id}/submit  - Kemukakan permohonan
GET     /permohonan/{id}/status  - Lihat status permohonan
```

## Fitur Utama

### Borang Permohonan dengan Tab
- Navigasi mudah antara 7 tab
- Validation error ditunjukkan untuk setiap tab
- Simpan sebagai draf atau kemukakan untuk semakan
- Sokongan untuk multiple ahli projek (dynamic fields)

### Senaraian Permohonan
- Memaparkan semua permohonan pengguna
- Filter status dengan warna (Draf, Dikemukakan, Semakan, Diluluskan, Ditolak)
- Pautan cepat untuk Lihat Butiran, Edit, dan Status
- Pagination untuk kemudahan navigasi

### Paparan Status
- Timeline visual alur status permohonan
- Maklumat detail setiap tahap
- Catatan untuk permohonan yang ditolak
- Info kontak untuk soalan

### Keamanan
- Authentication diperlukan untuk akses modul
- Authorization policy untuk memastikan pengguna hanya boleh mengakses permohonan mereka sendiri
- Permohonan hanya boleh diedit ketika status Draf

## Validasi

Semua field yang bertanda `*` adalah mandatory dan akan divalidasi:
- Format email untuk e-mel
- Format tahun untuk tahun penubuhan
- Format currency untuk jumlah geran
- Unique value untuk no. pendaftaran syarikat (per create)
- File upload untuk dokumen (optional)

## Catatan Penting

1. **Simpan Draf**: Pengguna boleh menyimpan permohonan sebagai draf dan meneruskannya kemudian
2. **Edit Permohonan**: Hanya permohonan berstatus Draf yang boleh diedit
3. **Kemukakan Permohonan**: Setelah dikemukakan, status berubah ke "Dikemukakan" dan pengguna tidak boleh lagi mengedit
4. **Pemantauan Status**: Pengguna boleh memantau status permohonan mereka dalam halaman status
5. **Ahli Projek**: Boleh menambah lebih dari satu ahli, minimum seorang (ketua projek)
6. **Dokumen**: Semua dokumen adalah optional tetapi disarankan untuk dilengkapkan

## Setup & Migrasi

```bash
# Jalankan migration
php artisan migrate

# Seeding (optional)
php artisan db:seed
```

## UI/UX

- Menggunakan Tailwind CSS untuk styling responsive
- Dark mode compatibility
- Mobile-friendly design
- Accessible form inputs dengan label yang jelas
- Error messages yang jelas dan helpful

---

**Terakhir dikemas kini**: 9 Februari 2026
**Versi**: 1.0
**Status**: Aktif

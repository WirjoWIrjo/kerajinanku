# Panduan Deploy ke InfinityFree

## Struktur File di htdocs/

```
htdocs/
├── index.php              ← GANTI dari htdocs_index.php
├── .htaccess              ← GANTI dari htdocs_htaccess
├── .env                   ← GANTI dari .env.production
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── vite.config.js
├── phpunit.xml
├── app/
├── bootstrap/
├── config/
├── database/
│   └── database.sqlite    ← HAPUS (gunakan MySQL)
├── public/
│   ├── index.php          ← JANGAN GUNAKAN (index.php di root)
│   ├── .htaccess          ← HAPUS
│   ├── storage/           ← SYMLINK ke storage/
│   └── *.png/jpg          ← Pindahkan ke storage/app/public/
├── resources/
├── routes/
├── storage/
│   ├── app/
│   │   └── public/        ← Upload gambar produk di sini
│   ├── framework/
│   └── logs/
├── tests/
└── vendor/
```

## Langkah Deploy

### 1. Buat Database di InfinityFree
1. Login ke https://dash.infinityfree.com
2. Pilih akun hosting Anda
3. Klik **MySQL Databases**
4. Buat database baru (nama: `db_uas_241011750197`)
5. Buat database user
6. Tambahkan user ke database
7. **Catat**: nama DB, username, password

### 2. Import Database
1. Klik **phpMyAdmin** di dashboard InfinityFree
2. Login dengan credentials database
3. Klik tab **Import**
4. Pilih file `database.sql`
5. Klik **Go**

### 3. Upload File
1. Gunakan **FileZilla** (FTP client)
2. Host: `ftpupload.net`
3. Username: `if0_XXXXXXXX` (dari dashboard)
4. Password: hosting account password
5. Upload SEMUA file project ke folder `htdocs/`

### 4. Konfigurasi File
Setelah upload, lakukan hal berikut:

1. **Rename files**:
   - `htdocs_index.php` → `index.php` (timpa yang ada)
   - `htdocs_htaccess` → `.htaccess` (timpa yang ada)
   - `.env.production` → `.env` (timpa yang ada)

2. **Edit `.env`** - ganti placeholder:
   ```
   APP_URL=https://YOUR_DOMAIN.infinityfree.net
   DB_DATABASE=YOUR_DATABASE_NAME
   DB_USERNAME=YOUR_DATABASE_USERNAME
   DB_PASSWORD=YOUR_DATABASE_PASSWORD
   ```

3. **Hapus file** yang tidak perlu:
   - `public/index.php` (sudah ada root index.php)
   - `public/.htaccess` (sudah ada root .htaccess)
   - `database/database.sqlite` (gunakan MySQL)

4. **Buat symlink storage** via phpMyAdmin atau FileZilla:
   - Buka phpMyAdmin → tab SQL → jalankan:
     ```sql
     -- Tidak bisa buat symlink dari SQL, harus via file manager
     ```

### 5. Setup Storage
1. Buka **File Manager** di dashboard InfinityFree
2. Pergi ke `storage/app/`
3. Buat folder `public` jika belum ada
4. Upload gambar produk ke `storage/app/public/produks/`
5. Buat file `.htaccess` di `storage/` dengan isi:
   ```
   Deny from all
   ```
6. Buat file `.htaccess` di `storage/app/` dengan isi:
   ```
   Deny from all
   ```

### 6. Generate APP_KEY
Jika APP_KEY belum di-set, jalankan via SSH atau buat script:
1. Buka phpMyAdmin
2. Jalankan query SQL untuk generate key (atau set manual di `.env`)

### 7. Set Permission
Pastikan folder berikut writable:
- `storage/` (recursive)
- `bootstrap/cache/` (recursive)

## Login Admin
- URL: `https://YOUR_DOMAIN.infinityfree.net/login`
- Username: `admin`
- Password: `password`

## Troubleshooting

### Error 500
- Cek file `.env` sudah benar
- Pastikan `APP_DEBUG=false` di production
- Cek permissions folder `storage/`

### Gambar Tidak Muncul
- Pastikan gambar di-upload ke `storage/app/public/produks/`
- Cek path di database sesuai dengan nama file

### Database Error
- Pastikan credentials di `.env` benar
- Jalankan `database.sql` via phpMyAdmin

## Catatan Penting
- File HTML/PHP maks 1MB
- File lain maks 10MB
- Gunakan FTP (FileZilla) untuk upload lebih stabil
- Jangan upload ZIP langsung, extract dulu di PC

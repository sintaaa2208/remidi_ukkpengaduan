# Setup Storage untuk Menampilkan Foto

Jika foto tidak ditampilkan di aplikasi, ikuti langkah-langkah di bawah ini:

## Opsi 1: Menggunakan Script (Recommended)

```bash
cd c:\laragon\www\pengaduan_saranasekolah
php setup-storage.php
```

## Opsi 2: Menggunakan Artisan Command

```bash
php artisan storage:link
```

## Opsi 3: Manual Setup untuk Windows

Jika kedua opsi di atas tidak berfungsi, lakukan ini secara manual:

### Langkah 1: Buka Command Prompt sebagai Administrator

1. Tekan `Win + R`
2. Ketik `cmd`
3. Tekan `Ctrl + Shift + Enter` untuk membuka sebagai Administrator

### Langkah 2: Navigasi ke Folder Project

```cmd
cd c:\laragon\www\pengaduan_saranasekolah
```

### Langkah 3: Buat Junction Link

Untuk Windows (lebih reliable daripada symlink):

```cmd
mklink /D public\storage storage\app\public
```

## Verifikasi Setup

Setelah selesai, cek apakah setup sukses:

1. Refresh browser aplikasi
2. Upload foto pada form aspirasi
3. Foto seharusnya muncul di tabel "Data Aspirasi"

## Troubleshooting

### Jika Foto Masih Tidak Muncul:

1. **Check folder permissions**:
   - Buka `storage/app/public/aspirasi/` folder
   - Pastikan folder memiliki permission read/write

2. **Check symlink/junction**:
   - Buka folder `public/` di Windows Explorer
   - Cari folder `storage` (seharusnya bergambar link/shortcut)
   - Jika tidak ada, maka symlink belum berhasil dibuat

3. **Clear cache**:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

4. **Cek file foto**:
   - Buka `storage/app/public/aspirasi/` 
   - Pastikan file foto ada di folder
   - Nama file harus berformat: `{timestamp}_{original_filename}`

## Perlu Bantuan?

Jika masih mengalami masalah:
1. Pastikan Laragon sudah berjalan
2. Buka PHP terminal di Laragon
3. Jalankan: `php artisan storage:link`

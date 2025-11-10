# Aplikasi Pemesanan Kurir Online

## Deskripsi Aplikasi
Aplikasi web untuk melakukan pemesanan layanan pengiriman barang secara online. Aplikasi ini memungkinkan pengguna untuk memilih jenis layanan pengiriman, menghitung biaya pengiriman berdasarkan jarak, dan menyimpan riwayat pemesanan.

## Tujuan Aplikasi
1. Memudahkan pengguna dalam melakukan pemesanan layanan kurir
2. Memberikan perhitungan biaya pengiriman yang transparan
3. Menyediakan antarmuka yang mudah digunakan
4. Menyimpan riwayat pemesanan dalam format JSON

## Cara Penggunaan
1. Pastikan server web (seperti Laragon) sudah berjalan
2. Buka aplikasi melalui browser dengan mengakses: http://localhost/latihansoal/
3. Isi form pemesanan:
   - Nama lengkap
   - Nomor HP
   - Pilih jenis layanan
   - Masukkan jarak pengiriman (dalam km)
4. Klik tombol "Hitung Biaya" untuk melihat rincian biaya
5. Data pemesanan akan otomatis tersimpan

## Struktur Folder
latihansoal/ 
├── css/ # File CSS 
│ └── bootstrap.css # Framework CSS Bootstrap 
├── img/ # File gambar 
| └── logo.png # Logo perusahaan 
├── data/ # Penyimpanan data 
| └── orders.json # Data riwayat pemesanan
├──index.php # File utama aplikasi
└──README.md # File dokumentasi

## Teknologi yang Digunakan
- PHP 7.4+
- Bootstrap 5.1.3
- Font Awesome 6.0.0
- JSON untuk penyimpanan data

## Fitur
- Pilihan layanan pengiriman yang bervariasi
- Perhitungan biaya otomatis
- Tampilan responsif
- Penyimpanan riwayat pemesanan
- Validasi form

## Catatan
- Pastikan folder `data` memiliki izin tulis (permission 777) untuk menyimpan file JSON
- Aplikasi ini menggunakan Bootstrap dari CDN untuk performa yang lebih baik

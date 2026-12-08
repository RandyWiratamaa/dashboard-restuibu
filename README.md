## Alur
``https://app.diagrams.net/#G1e61DwQuwLDjSLsnVTjfLE3VwIkv5DWqj#%7B%22pageId%22%3A%224TZBgPNMWhUiqQSX_QKz%22%7D``

## Installasi 
**Clone Repositories**
``git clone https://github.com/RandyWiratamaa/dashboard-restuibu``
Masuk ke dalam directory 
**Update Composer**
``composer update``
**Copy File** *.env.example* **menjadi** *.env*
**Sesuaikan database dengan database Khanza**

## FITUR DASHBOARD ANTRIAN

### Poliklinik
> Registrasi Mandiri bagi pasien umum / BPJS / Asuransi Lainnya yang sudah terdaftar di RS Restu Ibu

### Administrasi
> Mengambil nomor antrean bagi pasien yang baru pertama kali (Pasien Baru) ke RS Restu Ibu

### Check-in Mobile JKN
> Menu untuk pasien yang sudah mengambil nomor antrean / Surat Kontrol pada Mobile JKN

### Dashboard Pemanggil Petugas
> Buka `/pemanggil/poliklinik` untuk petugas poliklinik dan `/pemanggil/administrasi` untuk petugas administrasi.

> Antrean poliklinik diambil dari `antripoli` dan `reg_periksa`, sedangkan administrasi diambil dari `antriloketcetak`, masing-masing berdasarkan tanggal hari ini. Posisi pemanggilan disimpan di browser petugas dan event panggilan diteruskan ke display melalui file cache Laravel. Voice tidak diputar di panel petugas.

### Display Informasi Antrean
> Buka `/display-antrean` untuk menampilkan nomor antrean yang sedang dipanggil, nama pasien, dan poliklinik. Audio panggilan dibuat dengan Laravel Edge TTS dan dikirim sebagai MP3.

> File cache harus dapat ditulis oleh aplikasi; jika aplikasi berjalan di beberapa server, gunakan penyimpanan cache file yang sama agar panggilan diterima oleh display.

### Laravel Edge TTS
Paket `bestmomo/laravel-edge-tts` memakai layanan Edge TTS online. Server Laravel harus memiliki akses internet keluar melalui HTTPS/WSS agar dapat membuat audio. Tidak perlu memasang Python, mengunduh model suara, atau membuat akun Azure.

```dotenv
EDGE_TTS_VOICE=id-ID-GadisNeural
EDGE_TTS_RATE=+0%
EDGE_TTS_TIMEOUT=30
EDGE_TTS_CACHE_TTL=86400
```

Voice bahasa Indonesia yang tersedia antara lain `id-ID-GadisNeural` dan `id-ID-ArdiNeural`. Nilai `EDGE_TTS_RATE` mengatur kecepatan, contohnya `+10%` lebih cepat atau `-10%` lebih lambat.

Setelah memperbarui `.env`, jalankan `php artisan config:clear`. Browser TV memutar audio MP3; tekan **Aktifkan suara panggilan** sekali di TV untuk mengizinkan pemutaran.


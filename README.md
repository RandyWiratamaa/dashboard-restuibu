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
> Buka `/display-antrean` untuk menampilkan nomor antrean yang sedang dipanggil, nama pasien, dan poliklinik. Panggilan baru dibacakan melalui voice browser.

> File cache harus dapat ditulis oleh aplikasi; jika aplikasi berjalan di beberapa server, gunakan penyimpanan cache file yang sama agar panggilan diterima oleh display.


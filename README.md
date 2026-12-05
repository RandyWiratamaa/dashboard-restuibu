## Installasi 
**Clone Repositories**
``git clone https://github.com/RandyWiratamaa/dashboard-restuibu``
Masuk ke dalam directory 
**Update Composer**
``composer update``
**Copy File** *.env.example* **menjadi** *.env*
**Sesuaikan database dengan database Khanza**

# DASHBOARD ANTRIAN
## Poliklinik
> Registrasi Mandiri bagi pasien umum / BPJS / Asuransi Lainnya yang sudah terdaftar di RS Restu Ibu

## Administrasi
> Mengambil nomor antrean bagi pasien yang baru pertama kali (Pasien Baru) ke RS Restu Ibu

## Check-in Mobile JKN
> Menu untuk pasien yang sudah mengambil nomor antrean / Surat Kontrol pada Mobile JKN

## Dashboard Pemanggil Petugas
> Buka `/pemanggil/poliklinik` untuk petugas poliklinik dan `/pemanggil/administrasi` untuk petugas administrasi.
> Antrean poliklinik diambil dari `antripoli` dan `reg_periksa`, sedangkan administrasi diambil dari `antriloketcetak`, masing-masing berdasarkan tanggal hari ini. Posisi pemanggilan disimpan di browser petugas.
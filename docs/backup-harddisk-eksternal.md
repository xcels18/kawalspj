# Backup manual KawalSPJ ke harddisk eksternal

Hanya admin yang memulai pencadangan. Menyambungkan atau mendaftarkan disk, membuka halaman, dan menghidupkan server tidak membuat titik pemulihan. Tidak ada jadwal otomatis. Integrasi NAS ditunda.

## Penggunaan

1. Sambungkan disk terenkripsi yang sudah dibuka ke komputer server. Pada macOS izinkan akses ke volume eksternal untuk proses server. Gunakan akun server dengan hak baca dan tulis ke disk. Diperlukan SQLite dan Python 3.9+ dengan modul sqlite3. Pada Windows gunakan Python Launcher (py -3), pada macOS atau Linux gunakan python3. Aktifkan fungsi proc_open untuk PHP.
2. Di Backup Aplikasi pilih volume dan klik Daftarkan harddisk. Aplikasi membuat folder KawalSPJ-Backup beserta penanda identitas. Pendaftaran tidak menyalin data. Disk yang berisi folder backup tak dikenal tidak ditimpa.
3. Setelah pekerjaan penting selesai, klik Backup sekarang. Pengguna lain dapat bekerja. Perubahan setelah waktu pengambilan database masuk pada backup berikutnya. Jika ada PDF dipotong atau dihapus selama penyalinan, aplikasi dapat membatalkan titik yang belum konsisten. Klik kembali saat perubahan selesai.
4. Pastikan waktu titik pemulihan yang baru sudah tampil, kemudian keluarkan disk dengan aman. Jika gagal atau disk terlepas, sambungkan kembali dan tekan Backup sekarang. Berkas lengkap yang sudah ada dapat dipakai kembali. Perubahan yang belum tersalin tetap berisiko jika server hilang.
5. Untuk memulihkan di komputer baru ikuti PANDUAN-HDD.txt di harddisk. Uji pemulihan berkala dan simpan salinan kedua di lokasi lain. Gunakan media tepercaya. Arsip memuat data dan APP_KEY tanpa enkripsi tambahan. Simpan sertifikat dan kredensial layanan eksternal secara terpisah.

## Cara penyimpanan

- Aplikasi mengelompokkan konten berdasarkan SHA-256. Dokumen identik hanya disimpan sekali. Saat backup berikutnya, katalog menggunakan identitas berkas, ukuran dan waktu modifikasi untuk memakai kembali hasil pemeriksaan berkas yang tidak berubah. Setiap objek baru dibaca ulang dan diverifikasi. Pemulihan memeriksa kembali seluruh objek yang dibutuhkan.
- Database aktif disalin dengan SQLite Online Backup. Salinan dibersihkan dari sesi, cache dan token reset, kemudian dipisah menjadi bagian terkompresi 1 MiB sebelum penyimpanan berdasarkan isi. Data status dan catatan ikut tercakup meski tidak ada unggahan baru.
- Berkas aplikasi disimpan sebagai ZIP terpisah tanpa direktori dokumen. Sediakan ruang lokal untuk ZIP aplikasi, database sementara, katalog dan versi tertunda. Sejak disk terdaftar, sebelum bukti ditimpa atau dihapus, server menahan versi lama secara lokal sampai admin berhasil mencadangkannya. Ini tidak memulai transfer ke disk.
- Halaman menampilkan lima titik terakhir. Titik dan objek lama di harddisk tidak dihapus otomatis. Jangan menghapus objects atau points secara manual karena beberapa titik dapat memakai objek yang sama. Waktu pada ID dan halaman menggunakan WIT.
- Simpan data asli di server termasuk storage/backup-state. Katalog, pasangan identitas disk dan versi menunggu berada di sana. Jalur ZIP penuh lama tersedia sebagai opsi terpisah dan tetap memerlukan ruang untuk seluruh arsip.

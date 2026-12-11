# Caesar Cipher

Website ini membantu Anda mencoba enkripsi dan dekripsi pesan menggunakan Caesar Cipher. Masukkan pesan, pilih kunci pergeseran, lalu lihat hasilnya melalui formulir yang mudah digunakan.

Proyek ini dibuat sebagai portofolio website interaktif bertema kriptografi dasar.

## Tentang Website

Caesar Cipher adalah metode klasik yang mengubah pesan dengan menggeser huruf di dalam alfabet. Website ini ditujukan bagi pelajar, pemula, dan siapa saja yang ingin memahami konsep tersebut melalui praktik langsung.

Dengan website ini, Anda dapat:

- Mengenkripsi atau mendekripsi pesan menggunakan kunci 1–25.
- Mempertahankan huruf besar dan huruf kecil pada pesan.
- Membiarkan spasi, angka, tanda baca, dan karakter selain huruf A–Z tetap seperti semula.
- Melihat hasil pada halaman yang sama dan mengunduhnya dengan nama yang menggabungkan teks masukan dan hasil, misalnya `h_k.txt`.
- Mengisi teks contoh atau membuat teks acak dari menu garis tiga.
- Melihat hingga 20 pesan yang berhasil diproses sebelumnya. Riwayat disimpan di browser pada perangkat ini.
- Membuka panel panduan untuk mempelajari langkah penggunaan.
- Mengakses tampilan yang menyesuaikan ukuran layar desktop maupun perangkat kecil.

## Tujuan Website

Website ini dibuat agar proses pergeseran huruf lebih mudah dipahami dan dicoba. Anda dapat melihat hubungan antara kunci yang dipilih dan perubahan huruf, kemudian mencoba dekripsi untuk mengembalikan pesan.

Formulir mengurangi kebutuhan menghitung pergeseran huruf secara manual. Hasilnya dapat langsung dibaca dan disimpan sebagai berkas teks.

Caesar Cipher cocok untuk pembelajaran konsep kriptografi dasar. Metode ini tidak dirancang untuk melindungi informasi rahasia.

## Cara Menggunakan

1. Buka halaman utama, lalu pilih **Alat**, **Mulai sekarang**, atau **Mulai proses** untuk menuju formulir.
2. Masukkan pesan pada kolom **Teks**.
3. Masukkan kunci berupa bilangan bulat dari 1 sampai 25.
4. Pilih **Enkripsi** untuk menggeser huruf maju atau **Dekripsi** untuk menggesernya kembali.
5. Tekan **Proses pesan**. Hasilnya akan muncul di bawah formulir tanpa memuat ulang halaman.
6. Pilih tombol **Unduh** yang menampilkan nama berkas, misalnya `h_k.txt`, untuk menyimpan hasil ke perangkat Anda.
7. Buka menu garis tiga pada kartu pesan untuk mengisi contoh, membuat teks acak, atau melihat riwayat pemrosesan.

Jika ingin mengetahui langkahnya sebelum mencoba, pilih **Pelajari caranya** atau **Cara kerja** untuk membuka panel panduan.

## Apa yang Terjadi Saat Pesan Diproses?

Saat Anda menekan **Proses pesan**, formulir mengirim data ke server di latar belakang tanpa memuat ulang halaman. Website memeriksa bahwa pesan terisi, kunci berupa bilangan bulat dalam rentang 1–25, dan aksi yang dipilih valid. Huruf A–Z dan a–z kemudian digeser sesuai kunci; pergeseran akan kembali ke awal alfabet setelah mencapai Z. Karakter lain disalin tanpa perubahan.

Setelah berhasil, hasil langsung ditampilkan pada halaman dan disimpan di `hasil.txt` pada folder proyek. Berkas tersebut diperbarui setiap kali pesan berhasil diproses. Saat diunduh, nama berkas mengikuti pola `<teks>_<hasil>.txt`, misalnya `h_k.txt`. Spasi dalam teks dipertahankan, sedangkan karakter yang tidak sesuai untuk nama berkas dirapikan menjadi spasi. Jika masukan tidak valid atau penyimpanan gagal, pesan kesalahan muncul tanpa menghapus isian formulir.

## Informasi Proyek

- **Teknologi:** PHP, HTML, CSS, dan JavaScript.
- **Validasi dan pemrosesan:** dilakukan oleh PHP di server.
- **Penyimpanan hasil:** berkas teks `hasil.txt`; proyek ini tidak menggunakan basis data.
- **Persyaratan:** PHP 7.0 atau lebih baru dan server web seperti Apache.

Untuk mencoba website secara lokal dengan XAMPP:

1. Letakkan folder proyek di dalam `htdocs`, misalnya `C:\xampp\htdocs\caesar-cipher`.
2. Jalankan Apache melalui XAMPP Control Panel.
3. Buka `http://localhost/caesar-cipher/` di browser.
4. Pastikan PHP dapat menulis berkas di folder proyek agar `hasil.txt` dapat dibuat atau diperbarui.

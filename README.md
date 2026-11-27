# GOWES

GOWES adalah aplikasi penyewaan sepeda yang dibangun dengan Laravel 12, Blade, dan MySQL. Implementasi saat ini mencakup Authentication & Authorization, Inventory Management, serta Booking & Payment.

## Menjalankan secara lokal

Atur koneksi MySQL lokal di `.env` dan gunakan akun aplikasi khusus. Simpan kredensial di `.env`; jangan gunakan akun MySQL `root` untuk aplikasi. Pastikan database yang dipilih sudah tersedia dan memiliki skema GOWES yang sesuai sebelum menjalankan aplikasi.

```powershell
php artisan storage:link
php artisan serve
```

Untuk database lokal yang baru dibuat, jalankan migration hanya setelah target koneksi diverifikasi. Jangan gunakan perintah reset database terhadap database yang berisi data.

Seeder inventaris demo bersifat khusus pengembangan dan memeriksa bahwa environment aktif adalah `local` serta database yang dipilih adalah `gowes`:

```powershell
php artisan db:seed --class=BikeInventoryDemoSeeder
```

## Pemesanan dan harga

Customer dapat memilih durasi sewa per jam penuh dari 4 sampai 24 jam. Aplikasi menghitung harga di server menggunakan data `rental_rates` dan menyimpan snapshot harga pada setiap booking, sehingga perubahan tarif berikutnya tidak mengubah booking lama:

- Empat jam pertama: Rp35.000.
- Setiap jam tambahan: Rp10.000.
- Tarif maksimal: Rp60.000 untuk durasi 7–24 jam.

Booking berstatus menunggu pembayaran menahan unit selama 15 menit. Bukti pembayaran yang dikirim sebelum batas waktu tetap berada dalam antrean pemeriksaan Admin dan terus mencegah booking lain yang waktunya bertumpang tindih sampai ditinjau.

Pembayaran untuk pemesanan baru menggunakan QRIS statis secara manual; belum ada integrasi payment gateway. Gambar QRIS yang tersedia menampilkan merchant **Netnot Store**. Customer harus memasukkan nominal yang sama dengan total booking, mengunggah bukti pembayaran, lalu menunggu verifikasi Admin. Upload bukti tidak otomatis menandai pembayaran lunas atau mengonfirmasi booking. File publik `public/images/payment/qris-gowes.png` dikonfigurasi melalui `GOWES_QRIS_IMAGE`; konfigurasi juga mendukung file pada public storage disk. Booking lama dengan metode bank transfer tidak diubah; booking tersebut hanya dapat melanjutkan pembayaran jika instruksi resmi `GOWES_PAYMENT_INSTRUCTIONS` sebelumnya masih dikonfigurasi.

Setelah bukti berhasil disimpan, notifikasi Customer ditampilkan sebagai toast sementara. Notifikasi verifikasi untuk Admin disimpan melalui Laravel database notifications dalam transaksi yang sama dengan perubahan status pembayaran, lalu ditampilkan pada navigasi Admin setelah halaman dimuat atau di-refresh. Notifikasi tidak menggunakan WebSocket dan tidak memuat path atau tautan bukti privat. Migration `create_notifications_table` harus diterapkan pada environment sebelum fitur notifikasi Admin digunakan.

Serah-terima penyewaan, proses pengembalian, dan kebijakan refund berada di luar implementasi saat ini.

## Pengujian

Automated test menggunakan database MySQL terpisah bernama `gowes_test` dan akun `gowes_test_app`, diatur melalui `.env.testing` dan konfigurasi PHPUnit. Jangan arahkan test ke database development.

```powershell
php artisan test
```

# Integrasi AJAX Pertemuan 10

Fitur yang sudah digabungkan ke project:

- Live search buku dan anggota menggunakan Axios, debounce 300 ms, dan AbortController.
- Pencarian buku mencakup kode buku, judul, pengarang, dan penerbit.
- Endpoint JSON: `books/search`, `members/search`, `members/cek-nis`, dan `books/cek-kode`.
- Validasi realtime NIS/NIM pada form tambah dan edit anggota. Form edit mengirim parameter `abaikan` agar NIS/NIM milik anggota sendiri tidak dianggap duplikat.
- Validasi realtime kode buku pada form tambah buku.
- Validasi `unique` di server untuk NIS/NIM dan kode buku tetap dipertahankan.
- Semua route AJAX berada di dalam middleware `auth` dan ditulis sebelum `Route::resource`.

## Menjalankan project

1. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database.
2. Jalankan `composer install`.
3. Jalankan `npm install` (Axios sudah tercatat pada `package.json` dan `package-lock.json`).
4. Jalankan `php artisan key:generate` jika `APP_KEY` belum tersedia.
5. Jalankan `php artisan migrate` bila memakai database baru.
6. Jalankan `php artisan serve` dan `npm run dev` pada terminal terpisah.

Tidak ada migration atau tabel baru untuk fitur AJAX ini.

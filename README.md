# Scoop & Smile

Landing page toko es krim berbahasa Indonesia, dengan katalog rasa, filter kategori, harga, cerita toko, dan tombol order WhatsApp. Halaman dan endpoint menu berjalan dengan PHP; CSS/JS menjadi aset statis. Database memakai PostgreSQL Neon.

## Menjalankan lokal

- Jalankan `php -S localhost:8000 -t public` lalu buka `http://localhost:8000`.
- Isi `DATABASE_URL` pada environment untuk mengambil katalog dari Neon. Tanpa variabel itu, endpoint menyajikan menu contoh.

## Menjalankan dengan Docker

`docker build -t scoop-and-smile .` lalu `docker run --rm -p 8080:80 -e DATABASE_URL="..." scoop-and-smile`.

## Neon

Jalankan SQL dalam `database/schema.sql` pada SQL Editor proyek Neon. Lalu tambahkan variabel `DATABASE_URL` di environment Vercel. Jangan commit `.env` atau kredensial.

## Vercel

Vercel mendeteksi `Dockerfile` di root dan membangun aplikasi PHP dengan FrankenPHP. Hubungkan repository GitHub, pilih project root, dan tambahkan `DATABASE_URL` sebagai environment variable sebelum deployment production.

## Sesuaikan data toko

Ubah nama, alamat, jam buka, dan nomor WhatsApp di `public/index.php`; konten menu ada di `public/api/menu.php` dan `database/schema.sql`. Nomor WhatsApp contoh saat ini `6281234567890`.

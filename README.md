# Petshop Cashier

Petshop Cashier adalah aplikasi kasir petshop full-stack berbasis Laravel 12, MySQL, Blade, dan Bootstrap. Aplikasi ini dibuat untuk kebutuhan tugas kuliah dengan fitur login admin, CRUD produk, transaksi kasir, riwayat transaksi, dan cetak struk.

## Fitur

- Login dan logout admin.
- Dashboard total produk, total transaksi, total pendapatan, dan produk stok menipis.
- CRUD produk: kode produk, nama produk, kategori, harga, stok, deskripsi, detail, edit, hapus.
- Transaksi kasir: cari produk, tambah jumlah beli, keranjang, subtotal otomatis, total bayar, uang bayar, kembalian, dan simpan transaksi.
- Stok produk otomatis berkurang setelah transaksi disimpan.
- Riwayat transaksi lengkap dengan detail barang yang dibeli.
- Cetak struk berisi nama toko, tanggal, daftar produk, jumlah, harga, total, uang bayar, dan kembalian.
- UI admin responsif dengan sidebar, navbar, dashboard card, tabel produk, dan form transaksi.

## Tech Stack

- Laravel 12
- PHP 8.3
- MySQL
- Blade
- Bootstrap 5

## Akun Default Admin

```text
email: admin@petshop.com
password: password
```

## Cara Install

1. Clone repository.

```bash
git clone https://github.com/USERNAME/petshop-cashier.git
cd petshop-cashier
```

2. Install dependency PHP.

```bash
composer install
```

3. Salin file environment.

```bash
cp .env.example .env
```

4. Atur koneksi database di `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasir_petshop
DB_USERNAME=root
DB_PASSWORD=
```

5. Generate key aplikasi.

```bash
php artisan key:generate
```

6. Jalankan migration dan seeder.

```bash
php artisan migrate --seed
```

7. Jalankan server lokal.

```bash
php artisan serve
```

Buka aplikasi di `http://127.0.0.1:8000`.

## Struktur Database

### users

- id
- name
- email
- email_verified_at
- password
- remember_token
- timestamps

### products

- id
- code
- name
- category
- price
- stock
- description
- timestamps

### transactions

- id
- code
- user_id
- total_amount
- paid_amount
- change_amount
- timestamps

### transaction_details

- id
- transaction_id
- product_id
- product_code
- product_name
- quantity
- price
- subtotal
- timestamps

## Perintah GitHub

Buat repository kosong bernama `petshop-cashier` di GitHub, lalu jalankan:

```bash
git remote add origin https://github.com/USERNAME/petshop-cashier.git
git branch -M main
git push -u origin main
```

# Sistem Pemesanan Restoran Burger

## Penjelasan Project

**Sistem Pemesanan Restoran Burger** adalah REST API (tanpa antarmuka) untuk restoran burger bertema *Krusty Krab*. API ini dibuat dengan **Laravel** + **Laravel Sanctum** (autentikasi token) dan semua responsnya berformat **JSON**.

- **Untuk siapa:** tiga peran pengguna, yaitu **Customer** (memesan), **Cashier** (mengonfirmasi pesanan) dan **Manager** (mengelola menu & stok).
- **Masalah yang diselesaikan:** pemesanan manual di restoran sering menimbulkan salah catat pesanan, stok tidak sinkron, dan tidak ada bukti transaksi. Sistem ini mengotomatiskan alur *keranjang → checkout → pembayaran → konfirmasi kasir → receipt* sekaligus mencatat setiap perubahan stok.

Fitur utama:

- Registrasi, login, logout dengan token Sanctum dan pembatasan akses per peran (`role:customer|cashier|manager`).
- Katalog menu (burger, minuman, side dish) dengan filter kategori.
- Keranjang dengan **kustomisasi burger** (mengurangi bahan tertentu, mis. tanpa selada).
- Checkout yang otomatis memotong stok dan mencatat riwayat pergerakan stok.
- Pembayaran **QRIS** dan **Transfer** (GoPay / DANA / ShopeePay) memakai *Strategy Pattern*.
- Siklus status pesanan: `pending → paid → confirmed → completed` (atau `cancelled`).
- Receipt otomatis terbit saat kasir mengonfirmasi pesanan.
- Manager dapat menambah/ubah/hapus menu (soft delete), restock, dan melihat riwayat stok.

Penerapan OOP: Repository Pattern + Dependency Injection lewat constructor, interface (`PaymentStrategyInterface` dan interface repository), enum berperilaku, serta custom exception berbasis `KrustyKrabException`.

## Instalasi

Prasyarat: **PHP 8.4+**, **Composer**, **MySQL/MariaDB**, dan Thunder Client / Postman.

1. Clone repository
   ```bash
   git clone https://github.com/lazydam11-byte/project-pbo-a-krusty-krab
   cd "Sistem Pemesanan Restoran Burger"
   ```
2. Install dependensi
   ```bash
   composer install
   ```
3. Salin file environment lalu buat app key
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   (Windows PowerShell: `copy .env.example .env`)
4. Buat database kosong bernama `krusty-krab` di MySQL, lalu sesuaikan bagian berikut di `.env` bila perlu:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=krusty-krab
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jalankan migrasi dan seeder (data dummy: 5 pengguna, 7 bahan, 20 menu)
   ```bash
   php artisan migrate:fresh --seed
   ```
6. Jalankan server
   ```bash
   php artisan serve
   ```
   API aktif di `http://localhost:8000` dan semua endpoint berawalan `/api`. Cek dengan `GET http://localhost:8000/api/ping`.
7. (Opsional) Jalankan unit test
   ```bash
   php artisan test
   ```
8. Import file `Sistem_Pemesanan_Restoran_Burger.thunder-collection.json` dan `Sistem_Pemesanan_Restoran_Burger.thunder-environment.json` ke Thunder Client, lalu aktifkan environment **Local - Burger API**.

Akun hasil seeder (password semuanya `password123`):

| Peran | Email |
| --- | --- |
| Manager | manager@krustykrab.com |
| Cashier | cashier@krustykrab.com, cashier1@krustykrab.com |
| Customer | customer@krustykrab.com, customer1@krustykrab.com |

## Alur Penggunaan

Collection Thunder Client sudah berurutan, jalankan folder dari atas ke bawah (token dan ID tersimpan otomatis ke environment).

1. `GET /api/ping` untuk memastikan API berjalan.
2. `POST /api/login` sebagai **customer**, **cashier**, dan **manager**. Simpan token tiap peran (otomatis di collection) dan kirim sebagai `Authorization: Bearer <token>`.
3. **Customer:** `GET /api/menus` untuk melihat menu, lalu `POST /api/cart/items` untuk memasukkan menu ke keranjang. Untuk burger, bahan yang boleh dikurangi dikirim lewat `removed_ingredient_ids`.
4. **Customer:** ubah atau hapus item lewat `PATCH`/`DELETE /api/cart/items/{id}`, lalu `POST /api/orders` untuk checkout. Stok dipotong dan status pesanan menjadi `pending`.
5. **Customer:** `POST /api/orders/{id}/payment` dengan `method` `qris` atau `transfer` (transfer wajib `transfer_provider`). Status menjadi `paid`. Pesanan berstatus `pending` masih bisa dibatalkan lewat `PATCH /api/orders/{id}/cancel` (stok dikembalikan).
6. **Cashier:** `GET /api/cashier/orders?status=paid`, lalu `POST /api/cashier/orders/{id}/confirm` (status `confirmed`, receipt terbit), kemudian `POST /api/cashier/orders/{id}/complete` (status `completed`).
7. **Customer:** `GET /api/orders/{id}/receipt` atau `GET /api/receipts` untuk melihat bukti transaksi.
8. **Manager:** kelola menu dengan `POST/PUT/DELETE /api/manager/menus`, atur stok lewat `POST /api/manager/menus/{id}/stock`, dan pantau `GET /api/manager/stock` serta `GET /api/manager/stock-movements`.

Aturan transisi status pesanan:

| Dari | Boleh menjadi |
| --- | --- |
| pending | paid, cancelled |
| paid | confirmed |
| confirmed | completed |
| completed, cancelled | tidak ada |

## Endpoint

Base URL: `http://localhost:8000/api`. Kolom **Auth** menunjukkan token yang dibutuhkan (`-` berarti publik). Kolom **Hasil** berisi contoh respons JSON (satu data saja bila panjang).

### Umum & Autentikasi

| Method | URL | Auth | Deskripsi | Hasil |
| --- | --- | --- | --- | --- |
| GET | http://localhost:8000/api/ping | - | Cek API berjalan | `{"message":"API is Running!"}` |
| POST | http://localhost:8000/api/register | - | Registrasi customer baru. Body: `name`, `email`, `password` (min 8) | `{"message":"Registrasi berhasil","data":{"user":{"id":6,"name":"Tester Baru","email":"tester.baru@krustykrab.com","role":"customer"},"token":"1\|AbC..."}}` |
| POST | http://localhost:8000/api/login | - | Login semua peran. Body: `email`, `password` | `{"message":"Login berhasil","data":{"user":{"id":4,"name":"Dita","email":"customer@krustykrab.com","role":"customer"},"token":"2\|XyZ..."}}` |
| POST | http://localhost:8000/api/logout | semua | Hapus token yang sedang dipakai | `{"message":"Logout berhasil"}` |

### Menu (publik)

| Method | URL | Auth | Deskripsi | Hasil |
| --- | --- | --- | --- | --- |
| GET | http://localhost:8000/api/menus | - | Daftar menu. Filter opsional `?category=burger\|beverage\|sidedish` | `{"data":[{"id":1,"name":"Krabby Patty","description":"Burger legendaris Krusty Krab dengan resep rahasia.","price":25000.0,"category":"burger","category_label":"Burger","is_available":true}]}` |
| GET | http://localhost:8000/api/menus/1 | - | Detail menu beserta bahan | `{"data":{"id":1,"name":"Krabby Patty","price":25000.0,"category":"burger","category_label":"Burger","is_available":true,"ingredients":[{"id":1,"name":"Roti Bun","is_removable":false},{"id":3,"name":"Selada","is_removable":true}]}}` |

### Customer

| Method | URL | Auth | Deskripsi | Hasil |
| --- | --- | --- | --- | --- |
| GET | http://localhost:8000/api/cart | customer | Lihat keranjang aktif | `{"data":{"cart_id":1,"items":[],"total_quantity":0,"subtotal":0.0}}` |
| POST | http://localhost:8000/api/cart/items | customer | Tambah item. Body: `menu_id`, `quantity`, `removed_ingredient_ids` (opsional) | `{"message":"Item ditambahkan ke keranjang","data":{"cart_id":1,"items":[{"id":1,"menu_id":1,"menu_name":"Krabby Patty","category":"burger","unit_price":25000.0,"quantity":2,"removed_ingredients":["Selada","Tomat"],"line_total":50000.0}],"total_quantity":2,"subtotal":50000.0}}` |
| PATCH | http://localhost:8000/api/cart/items/1 | customer | Ubah jumlah item. Body: `quantity` | `{"message":"Jumlah item diperbarui","data":{"cart_id":1,"total_quantity":3,"subtotal":75000.0,"items":[...]}}` |
| DELETE | http://localhost:8000/api/cart/items/1 | customer | Hapus item dari keranjang | `{"message":"Item dihapus dari keranjang","data":{"cart_id":1,"items":[],"total_quantity":0,"subtotal":0.0}}` |
| POST | http://localhost:8000/api/orders | customer | Checkout keranjang menjadi order (stok dipotong) | `{"data":{"id":1,"order_number":"KK-20261209-AB12C","status":"pending","status_label":"Menunggu Pembayaran","total":53000.0,"items":[{"menu_id":4,"menu_name":"Kelp Fries","unit_price":15000.0,"quantity":1,"removed_ingredients":[],"line_total":15000.0}],"payment":null,"confirmed_at":null,"created_at":"2026-12-09 10:00:00"},"message":"Pesanan berhasil dibuat, silakan lakukan pembayaran"}` |
| GET | http://localhost:8000/api/orders | customer | Riwayat order milik sendiri | `{"data":[{"id":1,"order_number":"KK-20261209-AB12C","status":"pending","status_label":"Menunggu Pembayaran","total":53000.0,"items":[...],"payment":null}]}` |
| GET | http://localhost:8000/api/orders/1 | customer | Detail order milik sendiri | `{"data":{"id":1,"order_number":"KK-20261209-AB12C","status":"pending","total":53000.0,"items":[...],"payment":null}}` |
| PATCH | http://localhost:8000/api/orders/1/cancel | customer | Batalkan order (hanya status `pending`, stok dikembalikan) | `{"data":{"id":1,"status":"cancelled","status_label":"Dibatalkan","total":53000.0,"items":[...]},"message":"Pesanan dibatalkan"}` |
| POST | http://localhost:8000/api/orders/1/payment | customer | Bayar order. Body: `method` (`qris`\|`transfer`), `transfer_provider` (`gopay`\|`dana`\|`shopeepay`, wajib untuk transfer) | `{"data":{"id":1,"status":"paid","status_label":"Sudah Dibayar","total":53000.0,"items":[...],"payment":{"method":"qris","method_label":"QRIS","transfer_provider":null,"transfer_provider_label":null,"amount":53000.0,"status":"paid","reference_code":"QRIS-KK-20261209-AB12C","paid_at":"2026-12-09 10:05:00"}},"message":"Pembayaran berhasil"}` |
| GET | http://localhost:8000/api/receipts | customer | Daftar receipt milik sendiri | `{"data":[{"id":1,"receipt_number":"RCP-20261209-00001","issued_at":"2026-12-09 10:10:00","order_number":"KK-20261209-AB12C","customer":"Dita","cashier":"Kevin","items":[...],"payment":{...},"total":53000.0}]}` |
| GET | http://localhost:8000/api/orders/1/receipt | customer | Receipt dari satu order (404 bila belum dikonfirmasi kasir) | `{"data":{"id":1,"receipt_number":"RCP-20261209-00001","order_number":"KK-20261209-AB12C","customer":"Dita","cashier":"Kevin","total":53000.0,"items":[...],"payment":{...}}}` |

### Cashier

| Method | URL | Auth | Deskripsi | Hasil |
| --- | --- | --- | --- | --- |
| GET | http://localhost:8000/api/cashier/orders | cashier | Semua order. Filter opsional `?status=pending\|paid\|confirmed\|completed\|cancelled` | `{"data":[{"id":1,"order_number":"KK-20261209-AB12C","status":"paid","customer":{"id":4,"name":"Dita"},"cashier":null,"total":53000.0,"items":[...],"payment":{...}}]}` |
| GET | http://localhost:8000/api/cashier/orders/1 | cashier | Detail satu order | `{"data":{"id":1,"status":"paid","customer":{"id":4,"name":"Dita"},"cashier":null,"total":53000.0,"items":[...]}}` |
| POST | http://localhost:8000/api/cashier/orders/1/confirm | cashier | Konfirmasi order berstatus `paid` dan terbitkan receipt | `{"data":{"id":1,"status":"confirmed","status_label":"Dikonfirmasi Kasir","cashier":"Kevin","confirmed_at":"2026-12-09 10:10:00",...},"message":"Pesanan dikonfirmasi dan receipt diterbitkan"}` |
| POST | http://localhost:8000/api/cashier/orders/1/complete | cashier | Tandai order `confirmed` menjadi selesai | `{"data":{"id":1,"status":"completed","status_label":"Selesai",...},"message":"Pesanan selesai"}` |
| GET | http://localhost:8000/api/cashier/receipts | cashier | Semua receipt | `{"data":[{"id":1,"receipt_number":"RCP-20261209-00001","order_number":"KK-20261209-AB12C","total":53000.0,...}]}` |
| GET | http://localhost:8000/api/cashier/receipts/1 | cashier | Detail receipt | `{"data":{"id":1,"receipt_number":"RCP-20261209-00001","customer":"Dita","cashier":"Kevin","total":53000.0,"items":[...],"payment":{...}}}` |

### Manager

| Method | URL | Auth | Deskripsi | Hasil |
| --- | --- | --- | --- | --- |
| GET | http://localhost:8000/api/manager/stock | manager | Stok seluruh menu | `{"data":[{"id":1,"name":"Krabby Patty","price":25000.0,"category":"burger","category_label":"Burger","stock":50,"is_available":true}]}` |
| GET | http://localhost:8000/api/manager/stock-movements | manager | Riwayat pergerakan stok. Filter opsional `?menu_id=1` | `{"data":[{"id":1,"menu":"Krabby Patty","user":"Dita","type":"sale","quantity":-2,"stock_after":48,"note":"Order KK-20261209-AB12C","created_at":"2026-12-09 10:00:00"}]}` |
| POST | http://localhost:8000/api/manager/menus | manager | Tambah menu baru. Body: `name`, `price`, `category`, `stock`, `is_available`, `ingredients[]` | `{"data":{"id":11,"name":"Spicy Krabby Patty","price":30000.0,"category":"burger","category_label":"Burger","stock":20,"is_available":true,"ingredients":[{"id":1,"name":"Roti Bun","is_removable":false}]},"message":"Menu berhasil ditambahkan"}` |
| PUT | http://localhost:8000/api/manager/menus/11 | manager | Ubah data menu (`name`, `description`, `price`, `category`, `is_available`) | `{"data":{"id":11,"name":"Spicy Krabby Patty","price":32000.0,...},"message":"Menu berhasil diperbarui"}` |
| DELETE | http://localhost:8000/api/manager/menus/11 | manager | Hapus menu (soft delete) | `{"message":"Menu berhasil dihapus"}` |
| POST | http://localhost:8000/api/manager/menus/11/stock | manager | Restock / penyesuaian stok. Body: `type` (`restock`\|`adjustment`), `quantity`, `note` | `{"data":{"id":11,"name":"Spicy Krabby Patty","stock":45,...},"message":"Stok berhasil diperbarui"}` |
| GET | http://localhost:8000/api/manager/receipts | manager | Semua receipt | `{"data":[{"id":1,"receipt_number":"RCP-20261209-00001",...}]}` |
| GET | http://localhost:8000/api/manager/receipts/1 | manager | Detail receipt | `{"data":{"id":1,"receipt_number":"RCP-20261209-00001",...}}` |

### Format error

| Kode | Kapan terjadi | Contoh respons |
| --- | --- | --- |
| 401 | Token tidak ada / login salah | `{"message":"Email atau password salah"}` |
| 403 | Peran tidak berhak | `{"message":"Anda tidak memiliki akses ke endpoint ini"}` |
| 404 | Data tidak ditemukan | `{"message":"Data tidak ditemukan"}` |
| 409 | Stok kurang, menu tidak tersedia, transisi status tidak valid | `{"message":"Stok Coral Bits tidak cukup (diminta 999, tersedia 50)","data":{"menu_name":"Coral Bits","requested":999,"available":50}}` |
| 422 | Validasi gagal, keranjang kosong, jumlah < 1, bahan wajib, provider belum dipilih | `{"message":"Keranjang kosong, tambahkan menu sebelum checkout","data":{"cart_id":1}}` |

## ERD

![ERD](documentation/ERD.png)

Sumber PlantUML: [documentation/ERD.puml](docs/diagram/erd.puml)

## Class Diagram

![Class Diagram](documentation/class-diagram.png)

Sumber PlantUML: [docs/diagram/class-diagram.puml](documentation/class-diagram.puml)

## Tim Pengembang

| Nama | NPM | Kontribusi |
| --- | --- | --- |
| *Kevin Samuel Fernatyanan* | *4525210033* | *Quality Check, Manager, ERD, Class Diagram, README, Bug Fixer, Laporan, Ppt* |
| *Khairul Adam Efendi* | *4525210035* | *Inisialisasi, Auth, Menu, Cart, Checkout, Payments, Reciept, Laporan, Ppt* |

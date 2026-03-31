Untuk mengecek semua API yang sudah kita buat, cara paling mudah dan umum digunakan oleh *developer* adalah menggunakan aplikasi *API Client* seperti **Postman**, **Insomnia**, atau ekstensi **Thunder Client** di VS Code.

Tapi sebelum kita mulai *testing*, ada satu hal penting: rute *cart* kita dilindungi oleh `auth:sanctum`, yang artinya butuh **Token**. Karena di kode sebelumnya kita belum membuat fitur *Login*, saya akan berikan trik cepat untuk *generate* token langsung dari terminal.

Berikut adalah langkah-langkah lengkap untuk menguji semuanya dari awal sampai akhir:

### 1. Siapkan Data Dummy di Database
Pastikan *server* Laravel kamu sudah jalan (`php artisan serve`) dan *database* `mini_e_commerce` sudah terisi data minimal:
* **1 User** di tabel `users` (bisa kamu *insert* manual lewat phpMyAdmin atau *seeder*).
* **Beberapa Produk** di tabel `products` (pastikan kolom `stock` dan `price` ada isinya).

### 2. Generate Token Sanctum (Jalan Pintas)
Buka terminal baru di folder *project* kamu, lalu masuk ke mode Tinker (fitur Laravel untuk interaksi langsung dengan *database*):
```bash
php artisan tinker
```
Lalu jalankan kode ini satu per satu di dalam Tinker untuk membuat token bagi *User* dengan ID 1:
```php
$user = App\Models\User::find(1);
$user->createToken('test-token')->plainTextToken;
```
Tinker akan mengembalikan sebuah *string* panjang (misal: `1|AbCdEfGhIjKlMnOp...`). **Copy token tersebut**, kita akan pakasi ini sebagai "kunci masuk" di Postman. Ketik `exit` untuk keluar dari Tinker.

---

### 3. Mulai Pengujian di Postman / Thunder Client

Setiap kali kamu memanggil *endpoint* yang butuh autentikasi (semua *route* cart), kamu **wajib** menambahkan dua *Headers* ini di aplikasi Postman kamu:
* `Accept` : `application/json` *(Ini penting agar Laravel membalas dengan format JSON jika error, bukan melempar halaman HTML)*
* `Authorization` : `Bearer <paste_token_kamu_disini>`

#### Urutan Pengecekan:

**A. Skenario Guest (Publik)**
1.  **List Produk** * **Method**: `GET`
    * **URL**: `http://localhost:8000/api/products`
    * **Ekspektasi**: Muncul daftar semua produk dari *database*.
2.  **Detail Produk**
    * **Method**: `GET`
    * **URL**: `http://localhost:8000/api/products/1` *(ganti 1 dengan ID produk yang ada)*
    * **Ekspektasi**: Muncul detail satu produk saja.

**B. Skenario Auth (Protected - Gunakan Headers di atas)**
3.  **Tambah ke Cart**
    * **Method**: `POST`
    * **URL**: `http://localhost:8000/api/cart/items`
    * **Body (JSON)**:
        ```json
        {
            "product_id": 1,
            "quantity": 2
        }
        ```
    * **Ekspektasi**: Sukses masuk cart. Coba tes *edge case*: masukkan *quantity* yang lebih besar dari stok produk, pastikan muncul *error* "Insufficient stock".
4.  **Lihat Isi Cart & Total Price**
    * **Method**: `GET`
    * **URL**: `http://localhost:8000/api/cart`
    * **Ekspektasi**: Muncul daftar item yang barusan ditambahkan beserta kalkulasi `total_price` yang benar.
5.  **Update Quantity**
    * **Method**: `PUT`
    * **URL**: `http://localhost:8000/api/cart/items/1` *(1 di sini adalah ID dari cart_items, bukan product_id)*
    * **Body (JSON)**:
        ```json
        {
            "quantity": 5
        }
        ```
    * **Ekspektasi**: *Quantity* berubah jadi 5, dan jika kamu hit *GET /api/cart* lagi, total harganya ikut berubah.
6.  **Hapus 1 Item**
    * **Method**: `DELETE`
    * **URL**: `http://localhost:8000/api/cart/items/1`
    * **Ekspektasi**: Item terhapus dari *cart*.
7.  **Clear Cart**
    * **Method**: `DELETE`
    * **URL**: `http://localhost:8000/api/cart`
    * **Ekspektasi**: Seluruh isi *cart* milik *user* tersebut kosong.

---

Kamu sudah menginstal Postman atau Thunder Client di komputermu, atau mau saya buatkan *route* khusus sementara untuk fitur *Login* agar kamu bisa dapat token dari API langsung tanpa pakai Tinker?
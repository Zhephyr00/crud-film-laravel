# 🎬 CRUD Film Laravel

Project ini adalah aplikasi sederhana berbasis Laravel untuk mengelola data film (Create, Read, Update, Delete).

---

## 📌 Fitur

* ✅ Tambah data film
* ✅ Tampilkan daftar film
* ✅ Edit data film
* ✅ Hapus data film

---

## 🛠️ Teknologi

* PHP (Laravel Framework)
* MySQL / SQLite
* Blade Template

---

## 📂 Struktur Database

Tabel: `films`

| Field       | Tipe        |
| ----------- | ----------- |
| id          | bigint (PK) |
| judul       | varchar     |
| genre       | varchar     |
| tahun_rilis | integer     |
| sutradara   | varchar     |
| created_at  | timestamp   |
| updated_at  | timestamp   |

---

## ⚙️ Cara Menjalankan Project

1. Clone repository:

```bash
git clone https://github.com/Zhephyr00/crud-film-laravel.git
```

2. Masuk ke folder project:

```bash
cd crud-film-laravel
```

3. Install dependency:

```bash
composer install
```

4. Copy file environment:

```bash
cp .env.example .env
```

5. Generate key:

```bash
php artisan key:generate
```

6. Atur database di `.env`:

```env
DB_DATABASE=db_film
DB_USERNAME=root
DB_PASSWORD=
```

7. Jalankan migration:

```bash
php artisan migrate
```

8. Jalankan server:

```bash
php artisan serve
```

9. Buka di browser:

```
http://127.0.0.1:8000/films
```

---

## 📸 Tampilan

* Halaman Data Film
* Form Tambah Film
* Form Edit Film

---

## 👨‍💻 Developer

* Nama: Zhephyr00
* Project: Tugas CRUD Laravel

---

## 📄 Lisensi

Project ini dibuat untuk keperluan pembelajaran.

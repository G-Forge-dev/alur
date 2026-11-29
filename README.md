# Alur

Alur adalah aplikasi manajemen tugas ala kanban (Trello mini) untuk tim kecil. Buat board, atur kolom, lalu pindahkan kartu tugas dengan drag and drop atau lewat pilihan kolom di dialog kartu. Setiap kartu punya tenggat dan thread komentar, sementara anggota board bisa diundang lewat email dengan peran **Owner** dan **Member** yang berbeda.

**Live demo:** [https://alur.onrender.com](https://alur.onrender.com)

## Screenshot

### Daftar board

![Daftar board](docs/screenshots/boards-index.png)

### Papan kanban

![Papan kanban](docs/screenshots/board-kanban.png)

### Dialog kartu dan komentar

![Dialog kartu](docs/screenshots/card-dialog.png)

## Fitur

- Board dengan tiga kolom default: **Akan Dikerjakan**, **Sedang Dikerjakan**, dan **Selesai**.
- CRUD kolom dan kartu, lengkap dengan konfirmasi sebelum menghapus.
- Drag and drop kartu antar kolom (mouse dan touch) lewat endpoint `PUT /cards/{card}/move`.
- Alternatif keyboard: pilih kolom tujuan di dialog kartu, memakai endpoint yang sama.
- Tenggat kartu dengan penanda merah **Terlewat** untuk tanggal yang sudah lewat.
- Komentar per kartu, ditulis oleh anggota board.
- Undang anggota lewat email; owner bisa menghapus anggota.
- Hak akses per board: owner bisa mengganti nama board, mengelola anggota, dan menghapus board; member bisa mengelola kolom, kartu, dan komentar.
- Otorisasi server-side lewat Policy — non-anggota mendapat `403`.
- Responsive di layar 360px, 768px, dan 1280px.
- TypeScript end-to-end dengan route typed dari Wayfinder.

## Stack

- **Laravel 13** (PHP 8.6) + **Fortify** untuk autentikasi.
- **Inertia 3 + Vue 3.5 + TypeScript**.
- **shadcn-vue** (reka-ui + lucide) dan **Tailwind CSS 4**.
- **vuedraggable** untuk drag and drop.
- **Wayfinder** untuk fungsi route typed.
- SQLite untuk development, **Neon PostgreSQL** untuk produksi.
- **Pest**, **Larastan**, dan **Pint** untuk kualitas kode.

## Akun Demo

| Email              | Password   | Peran                                                         |
| ------------------ | ---------- | ------------------------------------------------------------- |
| `owner@alur.test`  | `password` | Owner di kedua board                                          |
| `member@alur.test` | `password` | Member di "Rilis Produk Mingguan", owner di "Belajar Laravel" |

Data contoh dibuat oleh `DatabaseSeeder`. Seeder bersifat idempoten: menjalankan `php artisan db:seed --force` berulang kali tidak menggandakan data.

## Instalasi Lokal

Prasyarat: PHP 8.3+ (disarankan 8.6), Composer, Node.js 22+, dan npm.

```bash
git clone <url-repo> alur
cd alur
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
composer run dev
```

Buka `http://localhost:8000`, lalu masuk dengan akun demo di atas atau daftar akun baru. Pendaftaran tidak memerlukan verifikasi email.

### Menjalankan test

```bash
composer test
npm run types:check
```

`composer test` menjalankan Pint, Larastan, dan Pest. `npm run types:check` menjalankan `vue-tsc`.

## Deploy ke Render + Neon

1. Push repositori ini ke GitHub.
2. Buat project di [Neon](https://neon.com), lalu salin connection string PostgreSQL dan tambahkan `?sslmode=require` bila belum ada. Gunakan host koneksi **langsung** Neon (tanpa `-pooler`) untuk `DATABASE_URL`; host pooler bermasalah dengan transaksi database cache/session Laravel.
3. Di [Render](https://render.com), buat **Web Service** dengan runtime **Docker**, region **Singapore**, dan plan **Free**.
4. Isi environment variable berikut:

    | Key             | Value                                              |
    | --------------- | -------------------------------------------------- |
    | `APP_NAME`      | `Alur`                                             |
    | `APP_KEY`       | Hasil `php artisan key:generate --show` dari lokal |
    | `APP_ENV`       | `production`                                       |
    | `APP_DEBUG`     | `false`                                            |
    | `APP_URL`       | `https://<nama-service>.onrender.com`              |
    | `APP_LOCALE`    | `id`                                               |
    | `DB_CONNECTION` | `pgsql`                                            |
    | `DATABASE_URL`  | Connection string Neon langsung (tanpa `-pooler`)  |

5. Deploy. `Dockerfile` membangun asset non-SSR di stage Node/PHP, lalu menjalankan `migrate --force` dan `db:seed --force` saat container mulai.

Catatan: Neon free tier bisa melakukan autosuspend, sehingga request pertama terasa lebih lama. Filesystem Render bersifat sementara, tetapi aplikasi ini stateless — session, cache, dan queue memakai database.

## Struktur Singkat

```
app/
  Actions/Fortify/        # registrasi & reset password
  Http/Controllers/       # board, kolom, kartu, komentar
  Http/Requests/          # validasi FormRequest
  Models/                 # Board, Column, Card, Comment, User
  Policies/BoardPolicy.php
database/
  factories/              # factory untuk test
  seeders/DatabaseSeeder.php
resources/js/
  components/boards/      # kolom kanban, dialog kartu, dialog anggota
  pages/Boards/           # daftar board & papan kanban
  pages/auth/             # halaman autentikasi Bahasa Indonesia
  types/alur.ts           # tipe data end-to-end
docker/                   # nginx, php-fpm, supervisor, startup script
```

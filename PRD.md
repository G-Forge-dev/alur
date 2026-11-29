# PRD — Alur: Task Manager Kanban

**Versi:** 2.0 · **Status:** siap dibangun
**Menggantikan v1.0** (asumsi starter kit Livewire). PRD ini disesuaikan dengan template asli: repo `laravel/vue-starter-kit` (Laravel 13, Inertia 3, Vue 3.5, TypeScript, shadcn-vue, Wayfinder, Fortify, Pest) di `/home/owner/dev/projects/alur`.
**Posisi:** projek #2 dari 5 projek portofolio Laravel. Level: gampang–sedang.
**Skill yang didemonstrasikan:** relasi banyak-ke-banyak + pivot, authorization via Policy, SPA modern (Inertia + Vue), drag and drop, TypeScript end-to-end.

---

## 1. Ringkasan

Alur adalah aplikasi manajemen tugas ala kanban (Trello mini). User membuat board, board punya kolom, kolom berisi kartu tugas yang bisa di-drag and drop antar kolom. Kartu punya deadline dan komentar. Board diisi dengan mengundang anggota; owner dan member punya hak berbeda.

Target penikmat: recruiter untuk posisi junior/mid full-stack Laravel. Aplikasi live di Render dengan database Neon, akun demo tersedia, README rapi.

## 2. Instruksi untuk AI Agent

- Repo **sudah ada** — jangan membuat ulang, jangan memasang dependency baru **kecuali `vuedraggable` (npm)** yang diizinkan khusus untuk drag and drop.
- **Ikuti `AGENTS.md` repo**: aktifkan skill `inertia-vue-development` saat bekerja di sisi Vue; gunakan `search-docs` sebelum memakai API Inertia v3 / Wayfinder (versi baru, jangan mengarang sintaks); `vendor/bin/pint --dirty --format agent` setelah edit PHP; test via `composer test`; TypeScript harus bersih via `npm run types:check`.
- Halaman Vue di `resources/js/pages` (konvensi starter kit); **satu root element per komponen Vue**; pakai **fungsi route Wayfinder** dari `@/routes/` dan `@/actions/`, bukan URL hard-coded.
- **Komponen UI: pakai shadcn-vue** (tambah via CLI `components.json` yang sudah terpasang) + ikon lucide — konsisten dengan starter kit; jangan memasang library UI lain. Toast pakai `vue-sonner` (sudah terpasang).
- Auth **sudah berfungsi** (Fortify + halaman Vue). Tugasmu: nonaktifkan email verification (tidak ada layanan mail di produksi), hapus route/page `Welcome` + `Dashboard` bawaan, terjemahkan halaman auth ke Bahasa Indonesia.
- Set `.env`: `APP_NAME=Alur`, `APP_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`.
- Semua UI dalam **Bahasa Indonesia**.
- **Jangan menambah fitur di luar scope** (bagian 17).
- Keputusan ambigu besar → tanya pemilik; hal kecil → putuskan sendiri dan catat di commit message.

## 3. Stack Teknologi (terkunci, semuanya sudah terpasang)

| Komponen            | Keputusan                                                                               |
| ------------------- | --------------------------------------------------------------------------------------- |
| Backend             | Laravel 13 (PHP 8.3+) — sesuai repo                                                     |
| Auth                | Fortify (bawaan starter kit), email verification dimatikan                              |
| Frontend            | **Inertia 3 + Vue 3.5** — SPA, TypeScript wajib                                         |
| Komponen UI         | **shadcn-vue** (reka-ui + lucide) + Tailwind 4                                          |
| Route typed         | Wayfinder (`@/routes/`, `@/actions/`)                                                   |
| Drag and drop       | **vuedraggable** (Vue wrapper SortableJS) — satu-satunya dependency baru yang diizinkan |
| Toast               | vue-sonner (bawaan)                                                                     |
| DB development      | **SQLite** (default repo)                                                               |
| DB produksi         | **Neon PostgreSQL** (free tier)                                                         |
| Session/cache/queue | Default repo: `database` driver — pertahankan                                           |
| Deployment          | Render Web Service (free, runtime Docker), build **non-SSR** (`npm run build`)          |

Manajer paket: **npm** (repo punya `package-lock.json`; abaikan `pnpm-workspace.yaml` bawaan starter kit).

## 4. Keputusan Arsitektur & Rasional

1. **Dev SQLite, produksi Neon PostgreSQL** — alasan sama seperti Resensia (disk Render ephemeral). Alur tidak punya fitur search; query lain portabel by default; tetap hindari SQL khusus satu DB.
2. **Aplikasi stateless** — session/cache/queue di DB; tidak ada upload file di projek ini.
3. **Mutasi = endpoint controller + Inertia router** (`router.post/put/delete` dengan fungsi Wayfinder), bukan Livewire. Redirect kembali/partial reload (`router.reload({ only: [...] })`) setelah mutasi.
4. **Drag and drop = vuedraggable di client + endpoint khusus `PUT /cards/{card}/move`** yang menyimpan kolom + posisi baru dalam **DB transaction**, lalu partial reload board. Alternatif keyboard (select di dialog kartu) mengirim ke endpoint yang sama.
5. **Role ada di pivot board, bukan kolom global `users.role`** — Alur tidak punya admin global; kepemilikan per-board (`board_user.role`). Ini inti demo relasi many-to-many + pivot.
6. **Validasi tetap server-side** (FormRequest); error mengalir ke form Vue via Inertia error bag. Validasi client hanya UX, bukan penjaga integritas.
7. **Test wajib** (aturan `AGENTS.md`) + gate TypeScript: `composer test` hijau dan `npm run types:check` bersah sebelum dinyatakan selesai.

## 5. Peran & Keanggotaan

| Peran (per board) | Kemampuan                                                         |
| ----------------- | ----------------------------------------------------------------- |
| Owner             | Semua member + rename board, invite/remove member, hapus board    |
| Member            | Lihat board, CRUD kolom, CRUD kartu, pindahkan kartu, berkomentar |

- Pembuat board otomatis menjadi owner-nya.
- Guest tidak bisa apa-apa: seluruh aplikasi di balik middleware `auth`.

## 6. Skema Database

### users

Default starter kit, **tanpa perubahan** (tidak ada kolom role global).

### boards

| Kolom                  | Tipe                     | Catatan |
| ---------------------- | ------------------------ | ------- |
| id                     | bigint PK auto increment |         |
| name                   | varchar(100) NOT NULL    |         |
| created_at, updated_at | timestamp                |         |

### board_user (pivot many-to-many)

| Kolom    | Tipe                                      | Catatan                             |
| -------- | ----------------------------------------- | ----------------------------------- |
| id       | bigint PK                                 |                                     |
| board_id | bigint FK → boards, **ON DELETE CASCADE** |                                     |
| user_id  | bigint FK → users, **ON DELETE CASCADE**  |                                     |
| role     | varchar(20) NOT NULL, default `'member'`  | nilai: `owner`, `member`            |
| —        | **UNIQUE (board_id, user_id)**            | satu keanggotaan per user per board |

### columns

| Kolom                  | Tipe                                      | Catatan             |
| ---------------------- | ----------------------------------------- | ------------------- |
| id                     | bigint PK auto increment                  |                     |
| board_id               | bigint FK → boards, **ON DELETE CASCADE** |                     |
| name                   | varchar(100) NOT NULL                     |                     |
| position               | integer NOT NULL                          | urutan tampil kolom |
| created_at, updated_at | timestamp                                 |                     |

### cards

| Kolom                  | Tipe                                       | Catatan            |
| ---------------------- | ------------------------------------------ | ------------------ |
| id                     | bigint PK auto increment                   |                    |
| column_id              | bigint FK → columns, **ON DELETE CASCADE** |                    |
| title                  | varchar(255) NOT NULL                      |                    |
| description            | text NULL                                  |                    |
| deadline               | date NULL                                  |                    |
| position               | integer NOT NULL                           | urutan dalam kolom |
| created_at, updated_at | timestamp                                  |                    |

### comments

| Kolom                  | Tipe                                     | Catatan |
| ---------------------- | ---------------------------------------- | ------- |
| id                     | bigint PK auto increment                 |         |
| card_id                | bigint FK → cards, **ON DELETE CASCADE** |         |
| user_id                | bigint FK → users, **ON DELETE CASCADE** |         |
| body                   | text NOT NULL                            |         |
| created_at, updated_at | timestamp                                |         |

### Relasi Eloquent

- `User belongsToMany Board` via `board_user` (bawa pivot `role`) · `Board belongsToMany User`
- `Board hasMany Column` (urut `position`) · `Column hasMany Card` (urut `position`) · `Card hasMany Comment` (urut terlama dulu)
- Semua model `$fillable`; buat factory (`Board`, `Column`, `Card`, `Comment`) untuk test.

## 7. Route

Halaman + endpoint (boleh via `Route::resource` dengan penyesuaian; Wayfinder akan meng-generate fungsi typed):

| Method  | URI                                             | Aksi                                                                       | Middleware           |
| ------- | ----------------------------------------------- | -------------------------------------------------------------------------- | -------------------- |
| GET     | `/`                                             | Redirect ke `/boards`                                                      | `auth`               |
| GET     | `/boards`                                       | Halaman daftar board                                                       | `auth`               |
| GET     | `/boards/{board}`                               | Halaman kanban                                                             | `auth` + Policy view |
| POST    | `/boards`                                       | Buat board (+3 kolom default)                                              | `auth`               |
| PUT     | `/boards/{board}`                               | Rename board                                                               | `auth` + owner       |
| DELETE  | `/boards/{board}`                               | Hapus board                                                                | `auth` + owner       |
| POST    | `/boards/{board}/members`                       | Invite member (email)                                                      | `auth` + owner       |
| DELETE  | `/boards/{board}/members/{user}`                | Hapus member                                                               | `auth` + owner       |
| POST    | `/boards/{board}/columns`                       | Kolom baru                                                                 | `auth` + member      |
| PUT     | `/columns/{column}`                             | Rename kolom                                                               | `auth` + member      |
| DELETE  | `/columns/{column}`                             | Hapus kolom (konfirmasi)                                                   | `auth` + member      |
| POST    | `/columns/{column}/cards`                       | Kartu baru                                                                 | `auth` + member      |
| PUT     | `/cards/{card}`                                 | Edit kartu                                                                 | `auth` + member      |
| **PUT** | **`/cards/{card}/move`**                        | **Pindah kartu (`column_id` + position)** — dipakai drag & drop DAN select | `auth` + member      |
| DELETE  | `/cards/{card}`                                 | Hapus kartu (konfirmasi)                                                   | `auth` + member      |
| POST    | `/cards/{card}/comments`                        | Komentar baru                                                              | `auth` + member      |
| —       | `/login`, `/register`, `/logout`, `/settings/*` | Bawaan starter kit                                                         | sesuai bawaan        |

Route/page `Welcome` dan `Dashboard` bawaan starter kit dihapus.

## 8. Halaman & UI (Vue + shadcn-vue)

**`resources/js/pages/Boards/Index.vue` — daftar board**

- Grid kartu board: nama, jumlah anggota, jumlah kartu
- Tombol "Board Baru" → Dialog (shadcn-vue) + toast sukses via vue-sonner

**`resources/js/pages/Boards/Show.vue` — papan kanban** (boleh dipecah ke komponen anak di `resources/js/components`)

- Header: nama board, susunan avatar anggota, tombol invite (owner), menu rename/hapus (owner)
- Kolom horizontal (scroll ke samping, lebar min 280px); tiap kolom: nama, jumlah kartu, tombol tambah kartu, menu rename/hapus (AlertDialog konfirmasi)
- Kartu: judul, chip deadline (Badge merah "Terlewat" bila lewat), jumlah komentar; klik → Dialog/Sheet detail kartu
- **Drag & drop via vuedraggable** antar/ke dalam kolom → `PUT /cards/{card}/move` → partial reload
- Tombol "+ Kolom" di ujung kanan

**Dialog kartu**

- Edit judul & deskripsi (form Inertia, error bag), edit deadline (DatePicker shadcn-vue)
- **Select "Pindah ke kolom"** — alternatif keyboard untuk memindahkan tanpa drag, mengirim ke endpoint move yang sama
- Thread komentar + form komentar
- Hapus kartu (AlertDialog konfirmasi)

**Dialog anggota (owner)**

- Invite via email; daftar anggota dengan tombol hapus (kecuali owner sendiri)

**Umum**

- Halaman auth bawaan (Login/Register/reset) diterjemahkan ke Bahasa Indonesia
- Responsive: uji 360px, 768px, 1280px
- Semua interaksi punya padanan keyboard (drag → select di dialog kartu)

## 9. Aturan Bisnis

1. Seluruh aplikasi di balik `auth`; semua endpoint **wajib lolos Policy/authorize()** — non-member → **403**.
2. Owner-only: rename board, invite/remove member, hapus board. Semua anggota boleh: CRUD kolom, kartu, komentar, dan memindahkan kartu.
3. Board baru otomatis dibuat dengan 3 kolom default: **"Akan Dikerjakan", "Sedang Dikerjakan", "Selesai"** (position 1–3).
4. Satu keanggotaan per user per board (UNIQUE pivot); role hanya `owner`/`member`.
5. **Pemindahan kartu** (drag & drop maupun select) lewat **endpoint `move` yang sama**, menyimpan kolom + posisi baru dalam DB transaction; urutan konsisten setelah refresh.
6. Cascade: hapus board → kolom + kartu + komentar; hapus kolom → kartu + komentar (dengan konfirmasi); hapus kartu → komentar.
7. Owner tidak bisa menghapus keanggotaannya sendiri — satu-satunya jalan keluar board miliknya adalah hapus board.
8. Deadline < hari ini → chip merah "Terlewat" pada kartu, apa pun kolomnya. _Shortcut: penanda tidak tahu konsep "selesai" (kolom terakhir); upgrade kalau nanti ada status eksplisit._

## 10. Validasi (FormRequest, server-side)

**Board:** `name` required, min 3, max 100.
**Kolom:** `name` required, max 100.
**Kartu:** `title` required, max 255 · `description` nullable, max 2000 · `deadline` nullable, date (`Y-m-d`).
**Move:** `column_id` required, harus kolom di board yang sama · `position` required, integer, min 0.
**Komentar:** `body` required, max 1000.
**Invite anggota:** `email` required, email, **exists:users,email** (pesan ramah "User tidak ditemukan"), belum jadi anggota (pesan ramah).

Error mengalir ke form Vue via Inertia error bag.

## 11. Keamanan

- Setiap endpoint **meng-authorize di server** (Policy di controller/FormRequest `authorize()`), bukan hanya menyembunyikan tombol di UI
- Mass assignment: `$fillable` di semua model
- CSRF: bawaan Laravel/Inertia (XSRF token)
- Produksi memaksa HTTPS: `AppServiceProvider::boot()` — `if (env('APP_ENV') === 'production') $url->forceScheme('https');`
- `APP_DEBUG=false` di produksi
- Lulus `composer test` (Pint + Larastan + Pest) dan `npm run types:check` (vue-tsc)

## 12. Seed Data & Akun Demo

**Akun demo (tercantum di README, `email_verified_at` terisi):**

- `owner@alur.test` / `password` — owner 2 board
- `member@alur.test` / `password` — member di board pertama, owner board kedua (biarkan perbedaan peran terlihat)

**Data seed:**

- Board #1 "Rilis Produk Mingguan": 3 kolom default, 7 kartu (satu deadline terlewat, satu hari ini, dua minggu depan, sisanya tanpa deadline), beberapa komentar dari dua user
- Board #2 "Belajar Laravel": 3 kolom default, 4 kartu, 2 komentar
- **Seeder idempoten** (`db:seed --force` aman berulang): cek `Board::count() > 0` → skip

## 13. Test Wajib (Pest)

Feature test via HTTP endpoint (Inertia pattern: `actingAs` + `post/put/delete` + assertion DB) — pakai factory, tanpa test di luar daftar ini:

1. Guest → redirect login; user terdaftar tapi non-member buka `/boards/{board}` → **403**
2. Member bisa create kartu; member biasa mencoba aksi owner (hapus member) → **403**
3. `PUT /cards/{card}/move` antar kolom → `column_id` dan posisi tersimpan benar (kartu tetap di urutan yang sama setelah reload)
4. Invite: email tidak terdaftar → error validasi; sudah jadi anggota → error; sukses → baris pivot `role=member` tercipta
5. Komentar oleh member tersimpan; komentar oleh non-member → **403**
6. Hapus board → kolom, kartu, dan komentar ikut terhapus (cascade)

## 14. Deployment ke Render + Neon

1. Push repo ke GitHub.
2. **Neon**: buat project → salin connection string (tambah `?sslmode=require` bila belum ada). _Jika tools MCP Neon tersedia di lingkungan agen, boleh dipakai; kalau tidak, via dashboard._
3. **Render** → New → Web Service → repo → runtime **Docker** → region Singapore → free plan. _MCP Render tersedia boleh dipakai, kalau tidak via dashboard._
4. Environment variables:

| Key                     | Value                                          |
| ----------------------- | ---------------------------------------------- |
| `APP_KEY`               | output `php artisan key:generate --show` lokal |
| `APP_ENV` / `APP_DEBUG` | `production` / `false`                         |
| `APP_URL`               | `https://<nama-service>.onrender.com`          |
| `APP_LOCALE`            | `id`                                           |
| `DB_CONNECTION`         | `pgsql`                                        |
| `DATABASE_URL`          | connection string Neon                         |

5. **Docker (mengikat):** satu container NGINX + PHP-FPM dengan `pdo_pgsql` (pola `github.com/render-examples/php-laravel-docker`); document root `public/`; listen di env `PORT`; **build non-SSR**: stage Node (`npm ci && npm run build`), hasil `public/build` dicopy ke image final (jangan `npm run build:ssr`); startup script: `composer install --no-dev --optimize-autoloader` → `config:cache` → `route:cache` → `view:cache` → `migrate --force` → `db:seed --force`; `.dockerignore`: `vendor/`, `node_modules/`, `.env`, `database/database.sqlite`, `.git/`.

**Catatan operasional:** Neon free tier autosuspend → cold start beberapa ratus ms (normal); data persisten; filesystem Render ephemeral — aman karena stateless by design.

**Verifikasi pasca-deploy:** login akun demo → board tampil → drag & drop kartu bekerja di HTTPS → posisi tetap setelah refresh → komentar tersimpan → invite member bekerja.

## 15. README Requirements

1. Nama + satu paragraf deskripsi + link live Render
2. Screenshot: daftar board, papan kanban, dialog kartu dengan komentar
3. Daftar fitur
4. Stack: Laravel 13, Inertia 3 + Vue 3.5 (TypeScript), shadcn-vue, vuedraggable, Tailwind 4, SQLite (dev) / Neon PostgreSQL (prod)
5. Akun demo (bagian 12)
6. Cara install lokal: clone → `composer install` → `cp .env.example .env` → `php artisan key:generate` → `php artisan migrate --seed` → `npm install` → `npm run build` → `composer run dev`
7. Catatan deploy singkat (Render + Neon)

## 16. Kriteria Penerimaan (QA Checklist)

- [ ] `composer test` hijau (Pint + Larastan + Pest)
- [ ] `npm run types:check` bersih (vue-tsc)
- [ ] Register user baru → langsung login (tanpa verifikasi email) → daftar board kosong → create board dengan 3 kolom default
- [ ] Drag & drop kartu (mouse **dan** touch) antar kolom → posisi & kolom tetap setelah refresh
- [ ] Memindah kartu via select di dialog kartu → hasil sama dengan drag
- [ ] Member biasa: bisa CRUD kolom/kartu/komentar; **tidak** melihat tombol owner; aksi owner via direct call → 403
- [ ] Invite email tidak terdaftar → error ramah; invite sukses → anggota baru bisa buka board
- [ ] Kartu deadline kemarin → chip merah "Terlewat"
- [ ] Hapus board → semua isinya terhapus; non-member tidak pernah bisa mengakses board orang lain
- [ ] Responsive 360px, 768px, 1280px
- [ ] **Di Render + Neon:** semua checklist di atas berjalan via HTTPS dengan akun demo
- [ ] README lengkap sesuai bagian 15
- [ ] Seeder idempoten (deploy dua kali tidak menduplikasi)

## 17. Di Luar Scope (jangan dibangun)

SSR · sinkronisasi real-time antar-browser (broadcast/Pusher/Reverb) · assignee kartu · label/tag · checklist/sub-tugas · lampiran file · notifikasi (email/web) · activity log · transfer kepemilikan board · share link publik · drag untuk reorder kolom · REST API publik · dark mode · multi-bahasa.

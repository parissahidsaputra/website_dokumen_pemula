# 📄 Website Dokumen Pemua

Aplikasi web kolaborasi dokumen real-time berbasis **Laravel 12**, memungkinkan pengguna membuat, mengedit, berbagi, dan mengelola dokumen secara bersama-sama — mirip Google Docs versi sederhana.

---

## ✨ Fitur Utama

- 🔐 **Autentikasi** — Registrasi, login, verifikasi email, reset password (Laravel Breeze)
- 📝 **Editor Dokumen** — Buat dan edit dokumen dengan rich text editor (Trix)
- 👥 **Kolaborasi Real-Time** — Edit bersama dengan broadcast perubahan via **Laravel Reverb** (WebSocket)
- 🔗 **Berbagi Dokumen** — Undang pengguna lain melalui email dengan peran **Editor** atau **Viewer**
- 🕓 **Version Control** — Simpan checkpoint versi dokumen dan pulihkan kapan saja
- 💬 **Komentar & Balasan** — Tambahkan komentar pada dokumen, balas, dan tandai sebagai resolved
- ⭐ **Favorit** — Tandai dokumen favorit untuk akses cepat
- 📊 **Riwayat Aktivitas** — Catat setiap aksi (edit, share, restore, checkpoint) pada dokumen
- 📤 **Export PDF & TXT** — Unduh dokumen sebagai file PDF (via DomPDF) atau TXT
- 🖼️ **Avatar Profil** — Upload foto profil pengguna

---

## 🛠️ Teknologi yang Digunakan

| Layer | Teknologi |
|---|---|
| Backend | PHP 8.2, Laravel 12 |
| Frontend | Blade, Tailwind CSS, Alpine.js |
| Real-time | Laravel Reverb (WebSocket) |
| Database | SQLite (default) / MySQL |
| PDF Export | barryvdh/laravel-dompdf |
| Auth Scaffolding | Laravel Breeze |
| Build Tool | Vite |

---

## 🚀 Cara Instalasi & Menjalankan

### Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite (sudah built-in di PHP) atau MySQL

### Langkah-langkah

```bash
# 1. Clone repository
git clone https://github.com/parissahidsaputra/website_dokumen_pemua.git
cd website_dokumen_pemua

# 2. Install dependensi PHP
composer install

# 3. Install dependensi Node.js
npm install

# 4. Salin file environment
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Buat file database SQLite
touch database/database.sqlite

# 7. Jalankan migrasi database
php artisan migrate

# 8. Build assets frontend
npm run build

# 9. Jalankan server development
composer run dev
```

> Server akan berjalan di `http://localhost:8000`

### Menjalankan WebSocket (Real-time)

Untuk fitur kolaborasi real-time, jalankan Laravel Reverb secara terpisah:

```bash
php artisan reverb:start
```

---

## ⚙️ Konfigurasi Environment

Salin `.env.example` ke `.env` dan sesuaikan nilai berikut:

```env
APP_NAME="Website Dokumen Pemua"
APP_URL=http://localhost

DB_CONNECTION=sqlite
# Atau gunakan MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=web_docs
# DB_USERNAME=root
# DB_PASSWORD=

BROADCAST_CONNECTION=reverb
```

---

## 📁 Struktur Direktori Utama

```
app/
├── Events/          # DocumentShared, DocumentUpdated, MemberAccessRevoked
├── Http/
│   ├── Controllers/ # DocumentController, ShareController, VersionController, CommentController
│   └── Requests/    # Form Request validation
├── Models/          # Document, User, DocumentMember, DocumentVersion, Comment, Activity
├── Policies/        # DocumentPolicy (otorisasi aksi per dokumen)
└── Services/        # DocumentService, ActivityService
database/
└── migrations/      # Skema tabel lengkap
resources/
└── views/
    ├── documents/   # Halaman editor dokumen
    ├── dashboard.blade.php
    └── layouts/
```

---

## 🔒 Role & Permission

| Role | Buat | Edit Konten | Ubah Judul | Kelola Member | Export |
|---|:---:|:---:|:---:|:---:|:---:|
| Owner | ✅ | ✅ | ✅ | ✅ | ✅ |
| Editor | — | ✅ | ❌ | ❌ | ✅ |
| Viewer | — | ❌ | ❌ | ❌ | ✅ |

---

## 📸 Screenshot

> *(Tambahkan screenshot aplikasi di sini)*

---

## 📄 Lisensi

Project ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).

---

## 👤 Author

**Parissa Hid Saputra**  
GitHub: [@parissahidsaputra](https://github.com/parissahidsaputra)

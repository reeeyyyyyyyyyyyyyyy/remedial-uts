# 🛒 Sistem Remedial UTS - Manajemen Barang

Aplikasi web Laravel dengan Role-Based Access Control (RBAC) untuk manajemen barang. Dibuat menggunakan Laravel 12, Breeze (Blade), dan Tailwind CSS.

---

## 📋 Fitur Utama

- ✅ Autentikasi dengan Laravel Breeze
- ✅ RBAC (Admin & User)
- ✅ CRUD Barang (Create, Read, Update, Delete)
- ✅ SQLite Database
- ✅ Responsive UI dengan Tailwind CSS

---

## ⚙️ Cara Setup

### 1. Clone / Download Project
```bash
cd /path/to/remedial-uts
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Buat Database SQLite
```bash
touch database/database.sqlite
```

### 5. Jalankan Migrasi & Seeder
```bash
php artisan migrate:fresh --seed
```

### 6. Build Assets
```bash
npm run build
```

### 7. Jalankan Server
```bash
php artisan serve
```

Buka browser: **http://127.0.0.1:8000**

---

## 🔑 Akun Demo

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@toko.com | password |
| **User** | user@toko.com | password |

---

## 🧪 Cara Testing

### Testing Admin (Full Access)

1. Buka http://127.0.0.1:8000
2. Login dengan:
   - Email: `admin@toko.com`
   - Password: `password`
3. **Verifikasi:**
   - ✅ Badge "**Logged in as: ADMIN**" muncul di navigation
   - ✅ Dashboard menampilkan "**Full Access**"
   - ✅ Menu "Manajemen Barang" tersedia
4. Klik "Manajemen Barang"
5. **Verifikasi:**
   - ✅ Tombol "**+ Tambah Barang Baru**" terlihat
   - ✅ Tombol "**Edit**" dan "**Hapus**" terlihat di setiap baris
6. Test CRUD:
   - Klik "+ Tambah Barang Baru" → Isi form → Simpan
   - Klik "Edit" pada salah satu barang → Ubah data → Perbarui
   - Klik "Hapus" → Konfirmasi → Barang terhapus

---

### Testing User (Read Only)

1. Logout dari akun Admin
2. Login dengan:
   - Email: `user@toko.com`
   - Password: `password`
3. **Verifikasi:**
   - ✅ Badge "**Logged in as: USER**" muncul di navigation
   - ✅ Dashboard menampilkan "**Read Only**"
4. Klik "Manajemen Barang"
5. **Verifikasi:**
   - ❌ Tombol "+ Tambah Barang Baru" **TIDAK** terlihat
   - ❌ Tombol "Edit" dan "Hapus" **TIDAK** terlihat
   - ✅ Hanya bisa melihat daftar barang (read-only)
6. Test Akses Langsung (Security):
   - Coba akses URL: `http://127.0.0.1:8000/barang/create`
   - **Expected:** Error 403 Forbidden

---

## 📁 Struktur Project

```
remedial-uts/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── BarangController.php      # CRUD Controller
│   │   └── Middleware/
│   │       └── EnsureUserIsAdmin.php     # Admin Middleware
│   └── Models/
│       ├── Barang.php                    # Model Barang
│       └── User.php                      # User + role
├── database/
│   ├── migrations/
│   ├── seeders/
│   │   └── DatabaseSeeder.php            # Seeder users & barangs
│   └── database.sqlite
├── resources/views/
│   ├── auth/login.blade.php              # Login + "Sistem Remedial UTS"
│   ├── barang/
│   │   ├── index.blade.php               # Table dengan conditional buttons
│   │   ├── create.blade.php              # Form tambah
│   │   └── edit.blade.php                # Form edit
│   └── layouts/navigation.blade.php      # Navigation + Role Badge
└── routes/web.php                        # Routes dengan middleware
```

---

## 🔐 RBAC Access Matrix

| Aksi | Admin | User |
|------|:-----:|:----:|
| Lihat Daftar Barang | ✅ | ✅ |
| Tambah Barang | ✅ | ❌ |
| Edit Barang | ✅ | ❌ |
| Hapus Barang | ✅ | ❌ |

---

## 🛠️ Troubleshooting

### Error: "SQLSTATE[HY000]: General error: 1 no such table"
```bash
php artisan migrate:fresh --seed
```

### Error: "Vite manifest not found"
```bash
npm run build
```

### Reset Database
```bash
php artisan migrate:fresh --seed
```

---

**Dibuat untuk: Remedial UTS** | Laravel 12 + Breeze + Tailwind CSS

# 🔐 SecureVault

<p align="center">
  <img src="public/screenshots/dashboard.png" alt="SecureVault — User Vault Dashboard" width="100%">
</p>

<p align="center">
  <img src="public/screenshots/admin.png" alt="SecureVault — Admin Panel" width="100%">
</p>

<p align="center">
  <img src="public/screenshots/audit-log.png" alt="SecureVault — Audit Log" width="100%">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Database-SQLite%20%2F%20PostgreSQL-003545?style=for-the-badge&logo=sqlite&logoColor=white" alt="Database">
  <img src="https://img.shields.io/badge/Security-HMAC--SHA256%20%7C%20Zero--Trust-00C853?style=for-the-badge&logo=shieldsdotio&logoColor=white" alt="Security">
  <img src="https://img.shields.io/badge/Architecture-MVC%20%2B%20RBAC-0080FF?style=for-the-badge" alt="Architecture">
  <img src="https://img.shields.io/badge/License-MIT-yellow?style=for-the-badge" alt="License">
</p>

<p align="center">
  <strong>Enterprise-grade Private Cloud Storage & Audit Management System built with Laravel 13</strong>
</p>

---

### 🌐 Select Language / Pilih Bahasa
- 🇬🇧 [English](#-english)
- 🇮🇩 [Bahasa Indonesia](#-bahasa-indonesia)

---

<a id="-english"></a>
# 🇬🇧 ENGLISH

## 📋 Overview

**SecureVault** is a self-hosted private cloud storage and file governance platform engineered with **Laravel 13**. It implements a **Zero-Trust Access Architecture** combined with **Cryptographic Time-Bound Delegation** to ensure sensitive digital assets remain secure, completely isolated from direct public web access, and fully auditable throughout their entire lifecycle.

> Built to demonstrate real-world proficiency in **Backend Engineering**, **Web Application Security (Defensive Programming)**, **Database Architecture**, and **System Administration**.

### Why SecureVault?

| Problem | SecureVault's Solution |
| :--- | :--- |
| Files accessible via direct URL | All files stored **outside web root** — unreachable via HTTP |
| Permanent download links can be shared/leaked | **HMAC-SHA256 signed URLs** with configurable expiry (5 min – 24 hrs) |
| No way to detect file corruption | **SHA-256 checksum** computed on every upload |
| Users can consume unlimited storage | **Per-user dynamic quotas** managed by admin |
| No visibility into who accessed what | **Immutable audit trail** on every sensitive operation |

---

## 🛡️ Security Architecture

| Attack Vector | Mitigation Mechanism | Implementation |
| :--- | :--- | :--- |
| **Direct File Browsing / Hotlinking** | Files reside in `storage/app/private/vault/` — outside `public/` | `Storage::disk('local')` |
| **Link Hijacking / Unauthorized Access** | Cryptographic signed routes via **HMAC-SHA256** bound to `APP_KEY` | `URL::temporarySignedRoute()` |
| **URL Parameter Tampering** | Any modification to `expires` or `signature` → HTTP **403 Forbidden** | `ValidateSignature` Middleware |
| **Arbitrary File Upload / RCE** | Dual validation: physical MIME-type + strict extension whitelist | `VaultFileController@store` |
| **Path Traversal & Filename Obfuscation** | Physical filenames randomized as **UUID V4** on disk | `Str::uuid()` |
| **Insecure Direct Object Reference (IDOR)** | Ownership scoped to `auth()->id()` on every endpoint | Eloquent User Scoping |
| **Resource Exhaustion / DoS** | Per-user storage quotas + rate limiting (10 req/min on downloads) | `throttle:vault-download` |
| **Unauthorized Admin-on-Admin Action** | Backend policy blocks admin from deleting peer admin accounts | `AdminController@deleteUser` |

---

## 🚀 Core Features

### 1. 📂 Secure User Vault
- Sleek **Cyber Dark Theme** UI with drag-and-drop upload zone
- Live storage consumption meter with percentage visualization
- Automatic file categorization (Documents, Images, Archives, Others)
- Real-time file search and sorting

### 2. ⏳ Expirable Cryptographic Download Links
- Generate signed private download links with selectable TTL: **5 min**, **10 min**, **30 min**, **1 hr**, **24 hrs**
- One-click copy with inline signature preview modal

### 3. ⚙️ Centralized Admin Panel & Governance
- **User Management:** View users, file counts, storage usage, and delete accounts (cascade purges all files)
- **Dynamic Quota Allocation:** Set per-user storage limits in **MB / GB** units
- **File Moderation:** Admins can remove policy-violating files with a mandatory audit note
- **Dual Storage Visualizer:** Separate progress bars for *actual disk usage* vs *allocated quota*
- **Global Upload Limit:** Dynamically capped by server's `php.ini` (`upload_max_filesize`)
- **Server Capacity Limit:** Dynamically detected from host disk — with shared hosting advisory

### 4. 📋 Immutable Audit Logging
Every sensitive operation is written to `audit_logs` with IP address, User-Agent, timestamp, and action:

| Action Code | Description |
| :--- | :--- |
| `UPLOAD` | File uploaded to vault |
| `GENERATE_LINK` | Signed download URL generated |
| `DOWNLOAD` | File downloaded via signed URL |
| `DELETE` | File deleted by its owner |
| `ADMIN_DELETE` | File forcibly removed by admin (with note) |
| `ADMIN_DELETE_USER` | User account deleted by admin |
| `LIMIT_CHANGE` | Storage quota modified by admin |
| `GLOBAL_LIMIT_CHANGE` | Global upload limit updated |
| `GLOBAL_SERVER_STORAGE_CHANGE` | Server storage capacity updated |
| `LOGS_CLEARED_ALL` | All audit logs purged by admin |

---

## 📐 Database Schema

```
       ┌───────────────────┐
       │       users       │
       ├───────────────────┤
       │ id (PK)           │
       │ name              │
       │ email             │
       │ password          │
       │ role (user/admin) │
       │ storage_limit     │
       │ global_max_upload_mb       │
       │ global_total_server_storage_mb  │
       └─────────┬─────────┘
                 │ 1 : N
                 ▼
       ┌───────────────────┐              ┌───────────────────┐
       │    vault_files    │◄─── 1 : N ───│    audit_logs     │
       ├───────────────────┤              ├───────────────────┤
       │ id (PK)           │              │ id (PK)           │
       │ user_id (FK)      │              │ vault_file_id(FK) │
       │ original_name     │              │ accessed_by (FK)  │
       │ stored_name (UUID)│              │ action            │
       │ mime_type         │              │ ip_address        │
       │ size              │              │ user_agent        │
       │ sha256_hash       │              │ created_at        │
       │ is_admin_deleted  │              └───────────────────┘
       │ admin_deletion_note│
       └───────────────────┘
```

---

## 🛠️ Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | Laravel 13 (PHP 8.2+) |
| **Database** | SQLite *(default)* — Seamlessly switchable to PostgreSQL / MySQL |
| **Authentication** | Custom lightweight auth engine (Breeze foundation) |
| **Frontend** | HTML5, Vanilla CSS (Grid, Flexbox, CSS Design Tokens), ES6+ JavaScript |
| **Architecture** | MVC + RBAC, Service Middleware, Event Listeners |
| **Security** | HMAC-SHA256, UUID V4, PHP `hash_file()`, Laravel Signed URLs |

---

## 📦 Installation

### Prerequisites
- **PHP** >= 8.2 with extensions: `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`
- **Composer** >= 2.x
- **SQLite3** (or PostgreSQL/MySQL for production)

---

### ⚡ Method 1: One-Liner (Fastest)

```bash
git clone https://github.com/r1lz/secure-vault.git && cd secure-vault && composer install && cp .env.example .env && php artisan key:generate && touch database/database.sqlite && php artisan migrate --seed && php artisan serve --port=8001
```

Open **`http://localhost:8001`** in your browser.

---

### 🔧 Method 2: Step-by-Step

#### 1. Clone the Repository
```bash
git clone https://github.com/r1lz/secure-vault.git
cd secure-vault
```

#### 2. Install Dependencies
```bash
composer install
```

#### 3. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

#### 4. Initialize Database
```bash
# SQLite (default — no additional setup needed)
touch database/database.sqlite
php artisan migrate --seed
```

#### 5. Run Development Server
```bash
php artisan serve --port=8001
```

> Access at: **`http://localhost:8001`**

---

### 🖥️ Method 3: Deploy to VPS (Production)

For persistent, always-online deployments on a VPS (DigitalOcean, Vultr, Contabo, etc.):

#### 1. Install Server Dependencies
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y php8.2 php8.2-fpm php8.2-sqlite3 php8.2-mbstring \
    php8.2-xml php8.2-curl php8.2-zip php8.2-tokenizer nginx git unzip

curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

#### 2. Deploy Application
```bash
cd /var/www
git clone https://github.com/r1lz/secure-vault.git
cd secure-vault

composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed --force

# Set correct permissions
sudo chown -R www-data:www-data /var/www/secure-vault
sudo chmod -R 775 storage bootstrap/cache
```

#### 3. Configure Nginx
```nginx
# /etc/nginx/sites-available/secure-vault
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/secure-vault/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht { deny all; }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/secure-vault /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl restart nginx
```

#### 4. Enable HTTPS (Free SSL via Let's Encrypt)
```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com
```

#### 5. (Optional) Increase File Upload Limits
Edit `/etc/php/8.2/fpm/php.ini`:
```ini
upload_max_filesize = 500M
post_max_size = 500M
```
Then restart PHP-FPM:
```bash
sudo systemctl restart php8.2-fpm
```

---

## 🔑 Default Credentials

> ⚠️ **Change these immediately after first login in production.**

| Role | Email | Password | Access |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@vault.com` | `admin12345` | Admin Panel, User Governance, File Moderation, Audit Logs |
| **Standard User** | `sxc@gmail.com` | `password123` | Private Vault, Upload, Link Generation, Profile |

---

## 🧪 Feature Verification

### 1. Test File Upload & Integrity
- Log in as `sxc@gmail.com` → Upload any file
- Observe the auto-computed **SHA-256 checksum** displayed on the file card

### 2. Test Cryptographic Link Expiry
- Click **🔗 Link** on any file → Select **5 Minutes**
- Open the copied URL in an Incognito window → File downloads securely ✅
- Modify any character in the `signature` parameter → System returns **HTTP 403 Forbidden** ✅

### 3. Test Admin Governance
- Log in as `admin@vault.com` → Navigate to **⚙ Admin**
- Increase a user's storage quota to `2048 MB`
- Delete a file and enter a mandatory deletion note
- Log back in as the user → Deletion record with admin note appears in the file log ✅

### 4. Test Upload Limit Enforcement
- In Admin Panel → Try setting **Max File Upload Size** beyond your server's `php.ini` limit
- The system will cap the input at the detected PHP maximum and display an advisory note ✅

---

## ⚙️ Configuration Notes

### Upload Size Limits
SecureVault dynamically reads and enforces `upload_max_filesize` and `post_max_size` from `php.ini`. The Admin Panel displays the detected maximum and prevents setting values beyond it.

To increase the limit, edit your `php.ini`:
```ini
; Common paths:
; Local:      /etc/php/8.2/cli/php.ini
; VPS (FPM):  /etc/php/8.2/fpm/php.ini
; Shared:     via cPanel → PHP Configuration

upload_max_filesize = 100M
post_max_size = 100M
```

### Server Storage Capacity (Admin Panel)
The detected maximum disk space reflects:
- **VPS / Dedicated Server:** Accurate — shows the actual disk partition size
- **Shared Hosting:** May reflect the entire server's disk, not your account quota. **Manually set this to match your purchased plan** to avoid overages.

---

## 📁 Project Structure

```
secure-vault/
├── app/
│   ├── Http/Controllers/
│   │   ├── AdminController.php       # Governance, quotas, audit log management
│   │   ├── VaultFileController.php   # Upload, download, signed URL generation
│   │   ├── ProfileController.php     # User profile management
│   │   └── AuthController.php        # Authentication
│   ├── Models/
│   │   ├── User.php
│   │   ├── VaultFile.php
│   │   └── AuditLog.php
│   └── Providers/
│       └── AppServiceProvider.php    # Rate limiter registration
├── database/
│   ├── migrations/                   # Schema definitions
│   └── seeders/DatabaseSeeder.php    # Default admin & user accounts
├── resources/views/
│   ├── vault/                        # User-facing vault UI
│   ├── admin/                        # Admin panel UI
│   └── auth/                         # Login / Register pages
└── routes/web.php                    # Application routes
```

---

## 📄 License

MIT License — Developed by **[r1lz](https://github.com/r1lz)**.

Built as a security-first cloud storage architecture demonstration. Source code adheres to PSR-12 coding standards with zero unnecessary third-party dependencies.

---

<br>
<hr>
<br>

<a id="-bahasa-indonesia"></a>
# 🇮🇩 BAHASA INDONESIA

## 📋 Tentang Proyek

**SecureVault** adalah platform penyimpanan berkas privat berbasis *self-hosted cloud* yang dibangun menggunakan **Laravel 13**. Sistem ini mengimplementasikan **Zero-Trust Access Architecture** dan **Cryptographic Time-Bound Delegation** untuk memastikan seluruh aset digital sensitif tersimpan dengan aman, terisolasi dari akses HTTP publik, dan dapat diaudit secara penuh sepanjang siklus hidupnya.

> Dibangun untuk menunjukkan kompetensi nyata dalam **Backend Engineering**, **Keamanan Aplikasi Web (Defensive Programming)**, **Arsitektur Database**, dan **System Administration**.

### Mengapa SecureVault?

| Permasalahan Umum | Solusi SecureVault |
| :--- | :--- |
| File bisa diakses langsung via URL | Semua file disimpan **di luar web root** — tidak bisa diakses via HTTP |
| Link unduhan permanen bisa bocor | **Signed URL berbasis HMAC-SHA256** dengan waktu kadaluwarsa yang bisa diatur |
| Tidak ada deteksi kerusakan file | **SHA-256 checksum** dikalkulasi otomatis di setiap unggahan |
| Pengguna bisa menghabiskan storage tanpa batas | **Kuota per-pengguna yang dinamis** dikelola oleh admin |
| Tidak ada visibilitas siapa mengakses apa | **Audit trail lengkap** pada setiap operasi sensitif |

---

## 🛡️ Arsitektur Keamanan

| Vektor Serangan | Mekanisme Mitigasi | Komponen |
| :--- | :--- | :--- |
| **Direct File Browsing / Hotlinking** | File disimpan di `storage/app/private/vault/` — di luar `public/` | `Storage::disk('local')` |
| **Link Hijacking / Akses Tidak Sah** | Signed route kriptografis via **HMAC-SHA256** terikat `APP_KEY` | `URL::temporarySignedRoute()` |
| **URL Parameter Tampering** | Perubahan sekecil apapun pada `expires`/`signature` → **HTTP 403** | `ValidateSignature` Middleware |
| **Arbitrary File Upload / RCE** | Validasi ganda: MIME fisik + whitelist ekstensi ketat | `VaultFileController@store` |
| **Path Traversal & Obfuskasi Nama File** | Nama fisik diubah ke **UUID V4** acak saat disimpan ke disk | `Str::uuid()` |
| **Insecure Direct Object Reference (IDOR)** | Kepemilikan divalidasi via `auth()->id()` di setiap endpoint | Eloquent User Scoping |
| **Resource Exhaustion / DoS** | Kuota storage per-user + rate limiting (10 req/mnt unduhan) | `throttle:vault-download` |
| **Aksi Admin pada Sesama Admin** | Policy backend mencegah admin menghapus akun admin lain | `AdminController@deleteUser` |

---

## 🚀 Fitur Utama

### 1. 📂 Vault Pengguna yang Aman
- Antarmuka **Cyber Dark Theme** modern dengan zona *drag-and-drop*
- Indikator pemakaian storage interaktif dengan visualisasi persentase
- Kategorisasi berkas otomatis (Dokumen, Gambar, Arsip, Lainnya)
- Pencarian dan pengurutan berkas secara real-time

### 2. ⏳ Link Unduhan Kriptografis & Bertenggat Waktu
- Generate link unduhan privat dengan TTL yang bisa dipilih: **5 mnt**, **10 mnt**, **30 mnt**, **1 jam**, **24 jam**
- Fitur salin satu klik dengan pratinjau tanda tangan kriptografis

### 3. ⚙️ Panel Admin & Tata Kelola Terpusat
- **Manajemen Pengguna:** Lihat pengguna, jumlah berkas, pemakaian storage, dan hapus akun (beserta semua berkasnya)
- **Alokasi Kuota Dinamis:** Atur batas storage per-pengguna dalam satuan **MB / GB**
- **Moderasi Berkas:** Admin dapat menghapus berkas melanggar aturan dengan catatan alasan wajib
- **Visualisasi Storage Ganda:** Progress bar terpisah untuk *penggunaan disk aktual* vs *kuota teralokasi*
- **Batas Upload Global:** Dikunci otomatis sesuai `php.ini` server (`upload_max_filesize`)
- **Kapasitas Server:** Terdeteksi dari disk host — dilengkapi panduan untuk *shared hosting*

### 4. 📋 Audit Log Tak Terhapuskan
Setiap operasi sensitif dicatat ke `audit_logs` beserta IP Address, User-Agent, timestamp, dan kode aksi:

| Kode Aksi | Keterangan |
| :--- | :--- |
| `UPLOAD` | Berkas diunggah ke vault |
| `GENERATE_LINK` | URL unduhan bertanda tangan dibuat |
| `DOWNLOAD` | Berkas diunduh via signed URL |
| `DELETE` | Berkas dihapus oleh pemiliknya |
| `ADMIN_DELETE` | Berkas dihapus paksa oleh admin (dengan catatan) |
| `ADMIN_DELETE_USER` | Akun pengguna dihapus oleh admin |
| `LIMIT_CHANGE` | Kuota storage pengguna diubah admin |
| `GLOBAL_LIMIT_CHANGE` | Batas upload global diperbarui |
| `GLOBAL_SERVER_STORAGE_CHANGE` | Kapasitas total server diperbarui |
| `LOGS_CLEARED_ALL` | Semua audit log dibersihkan oleh admin |

---

## 📐 Skema Database

```
       ┌───────────────────┐
       │       users       │
       ├───────────────────┤
       │ id (PK)           │
       │ name              │
       │ email             │
       │ password          │
       │ role (user/admin) │
       │ storage_limit     │
       │ global_max_upload_mb       │
       │ global_total_server_storage_mb  │
       └─────────┬─────────┘
                 │ 1 : N
                 ▼
       ┌───────────────────┐              ┌───────────────────┐
       │    vault_files    │◄─── 1 : N ───│    audit_logs     │
       ├───────────────────┤              ├───────────────────┤
       │ id (PK)           │              │ id (PK)           │
       │ user_id (FK)      │              │ vault_file_id(FK) │
       │ original_name     │              │ accessed_by (FK)  │
       │ stored_name (UUID)│              │ action            │
       │ mime_type         │              │ ip_address        │
       │ size              │              │ user_agent        │
       │ sha256_hash       │              │ created_at        │
       │ is_admin_deleted  │              └───────────────────┘
       │ admin_deletion_note│
       └───────────────────┘
```

---

## 🛠️ Spesifikasi Teknologi

| Layer | Teknologi |
| :--- | :--- |
| **Backend** | Laravel 13 (PHP 8.2+) |
| **Database** | SQLite *(default)* — Dapat beralih ke PostgreSQL / MySQL tanpa perubahan kode |
| **Autentikasi** | Custom lightweight auth engine (Breeze foundation) |
| **Frontend** | HTML5, Vanilla CSS (Grid, Flexbox, CSS Design Tokens), ES6+ JavaScript |
| **Arsitektur** | MVC + RBAC, Service Middleware, Event Listeners |
| **Keamanan** | HMAC-SHA256, UUID V4, PHP `hash_file()`, Laravel Signed URLs |

---

## 📦 Panduan Instalasi

### Persyaratan Sistem
- **PHP** >= 8.2 dengan ekstensi: `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`
- **Composer** >= 2.x
- **SQLite3** (atau PostgreSQL/MySQL untuk produksi)

---

### ⚡ Cara 1: Instalasi Cepat (One-Liner)

```bash
git clone https://github.com/r1lz/secure-vault.git && cd secure-vault && composer install && cp .env.example .env && php artisan key:generate && touch database/database.sqlite && php artisan migrate --seed && php artisan serve --port=8001
```

Buka **`http://localhost:8001`** di browser Anda.

---

### 🔧 Cara 2: Langkah demi Langkah

#### 1. Clone Repositori
```bash
git clone https://github.com/r1lz/secure-vault.git
cd secure-vault
```

#### 2. Install Dependensi
```bash
composer install
```

#### 3. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

#### 4. Inisialisasi Database
```bash
# SQLite (default — tidak perlu konfigurasi tambahan)
touch database/database.sqlite
php artisan migrate --seed
```

#### 5. Jalankan Server Lokal
```bash
php artisan serve --port=8001
```

> Buka di: **`http://localhost:8001`**

---

### 🖥️ Cara 3: Deploy ke VPS (Produksi)

Untuk deployment yang permanen dan selalu online di VPS (DigitalOcean, Vultr, Contabo, IDCloudHost, dll):

#### 1. Install Dependensi Server
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y php8.2 php8.2-fpm php8.2-sqlite3 php8.2-mbstring \
    php8.2-xml php8.2-curl php8.2-zip php8.2-tokenizer nginx git unzip

curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

#### 2. Deploy Aplikasi
```bash
cd /var/www
git clone https://github.com/r1lz/secure-vault.git
cd secure-vault

composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed --force

# Atur permission yang benar
sudo chown -R www-data:www-data /var/www/secure-vault
sudo chmod -R 775 storage bootstrap/cache
```

#### 3. Konfigurasi Nginx
```nginx
# /etc/nginx/sites-available/secure-vault
server {
    listen 80;
    server_name domainanda.com;
    root /var/www/secure-vault/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht { deny all; }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/secure-vault /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl restart nginx
```

#### 4. Aktifkan HTTPS (SSL Gratis via Let's Encrypt)
```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d domainanda.com
```

#### 5. (Opsional) Tingkatkan Batas Upload File
Edit `/etc/php/8.2/fpm/php.ini`:
```ini
upload_max_filesize = 500M
post_max_size = 500M
```
Restart PHP-FPM:
```bash
sudo systemctl restart php8.2-fpm
```

---

## 🔑 Akun Bawaan (Default Credentials)

> ⚠️ **Segera ubah password ini setelah login pertama di lingkungan produksi.**

| Role | Email | Password | Akses |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@vault.com` | `admin12345` | Panel Admin, Kelola User, Moderasi Berkas, Audit Log |
| **Pengguna Biasa** | `sxc@gmail.com` | `password123` | Vault Pribadi, Upload, Generate Link, Profil |

---

## 🧪 Verifikasi Fitur

### 1. Uji Unggahan Berkas & Integritas
- Login sebagai `sxc@gmail.com` → Unggah berkas apapun
- Perhatikan **SHA-256 checksum** yang dikalkulasi otomatis dan ditampilkan di kartu berkas

### 2. Uji Kadaluwarsa Link Kriptografis
- Klik **🔗 Link** pada berkas → Pilih **5 Menit**
- Buka URL yang disalin di Incognito → Berkas terunduh dengan aman ✅
- Ubah satu karakter pada parameter `signature` di URL → Sistem mengembalikan **HTTP 403 Forbidden** ✅

### 3. Uji Tata Kelola Admin
- Login sebagai `admin@vault.com` → Navigasi ke **⚙ Admin**
- Tingkatkan kuota storage user ke `2048 MB`
- Hapus satu berkas dan masukkan catatan alasan penghapusan wajib
- Login kembali sebagai user → Catatan penghapusan admin muncul di log berkas ✅

### 4. Uji Pembatasan Batas Upload
- Di Panel Admin → Coba set **Max File Upload Size** melebihi batas `php.ini` server
- Sistem akan membatasi input pada batas PHP yang terdeteksi dan menampilkan catatan advisory ✅

---

## ⚙️ Catatan Konfigurasi

### Batas Ukuran Upload
SecureVault secara dinamis membaca dan menegakkan `upload_max_filesize` dan `post_max_size` dari `php.ini`. Panel Admin menampilkan batas maksimum yang terdeteksi dan mencegah pengaturan nilai yang melebihinya.

Untuk meningkatkan batas, edit `php.ini` Anda:
```ini
; Path umum:
; Lokal:      /etc/php/8.2/cli/php.ini
; VPS (FPM):  /etc/php/8.2/fpm/php.ini
; cPanel:     via PHP Configuration Manager

upload_max_filesize = 100M
post_max_size = 100M
```

### Kapasitas Server (Panel Admin)
Nilai kapasitas disk yang terdeteksi mencerminkan:
- **VPS / Dedicated Server:** Akurat — menampilkan ukuran partisi disk aktual
- **Shared Hosting:** Mungkin mencerminkan seluruh disk server induk, bukan kuota akun Anda. **Atur secara manual sesuai paket hosting yang Anda beli** untuk mencegah overage.

---

## 📄 Lisensi

Lisensi MIT — Dikembangkan oleh **[r1lz](https://github.com/r1lz)**.

Dibangun sebagai demonstrasi arsitektur cloud storage yang mengutamakan keamanan. Kode sumber mengikuti standar coding PSR-12 tanpa dependensi pihak ketiga yang tidak diperlukan.

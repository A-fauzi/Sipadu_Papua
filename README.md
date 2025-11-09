```markdown
<div align="center">

# 🏛️ SIPADU PAPUA

### Sistem Informasi Pendataan Aset Barang Milik Daerah

[![Laravel](https://img.shields.io/badge/Laravel-10%2F11%2F12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-316192?style=for-the-badge&logo=postgresql&logoColor=white)](https://www.postgresql.org)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=black)](https://alpinejs.dev)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)

**Meningkatkan transparansi, akuntabilitas, dan efisiensi dalam pengelolaan aset pemerintah daerah Papua**

[Fitur](#-fitur-utama) • [Instalasi](#-instalasi-cepat) • [Dokumentasi](#-dokumentasi) • [Kontribusi](#-kontribusi)

</div>

---

## 📋 Tentang Proyek

**SIPADU PAPUA** adalah aplikasi berbasis web yang dirancang khusus untuk memudahkan pemerintah daerah dalam mengelola Barang Milik Daerah (BMD). Dengan sistem yang terintegrasi dan user-friendly, SIPADU PAPUA membantu:

- 📊 **Pencatatan Aset** yang terstruktur dan real-time
- 🔍 **Audit Trail** yang komprehensif untuk setiap perubahan data
- 👥 **Manajemen Multi-Role** dengan hierarki akses yang jelas
- 📈 **Pelaporan** yang cepat dan akurat

---

## ✨ Fitur Utama

### 🎯 Manajemen Aset Terintegrasi
- Pendataan lengkap aset dengan kategori dan lokasi
- Upload foto dan dokumen pendukung
- Tracking kondisi dan nilai aset
- Riwayat pemeliharaan dan mutasi

### 🔐 Sistem Role & Permission
| Role | Akses |
|------|-------|
| 👑 **Admin** | Full access ke semua fitur sistem |
| ✅ **Verifikator** | Verifikasi dan validasi data aset |
| ✍️ **Operator** | Input dan update data aset |
| 📊 **Pimpinan** | View dan export laporan |

### 📝 Audit Trail Otomatis
- Pencatatan setiap perubahan data
- Tracking user dan timestamp
- History lengkap untuk compliance

### 🎨 UI/UX Modern
- Design responsif untuk desktop & mobile
- Interface intuitif dengan Alpine.js
- Styling modern dengan Tailwind CSS

---

## 🛠️ Stack Teknologi

```mermaid
graph LR
    A[Frontend] --> B[Blade Templates]
    A --> C[Alpine.js]
    A --> D[Tailwind CSS]
    A --> E[Vite]
    
    F[Backend] --> G[Laravel 10/11/12]
    F --> H[PostgreSQL]
    F --> I[Spatie Permission]
    F --> J[Laravel Auditing]
    
    K[Infrastructure] --> L[UUID Primary Keys]
    K --> M[API REST]
    K --> N[Middleware Auth]
```

| Layer | Teknologi | Fungsi |
|-------|-----------|--------|
| **Backend** | Laravel 10+ | Framework PHP modern dengan ekosistem lengkap |
| **Database** | PostgreSQL | RDBMS powerful dengan integritas data tinggi |
| **Frontend** | Blade + Alpine.js | Server-side rendering dengan interaktivitas JavaScript |
| **Styling** | Tailwind CSS | Utility-first CSS framework |
| **Authorization** | Spatie Laravel Permission | Role-based access control |
| **Audit** | Laravel Auditing | Automatic change tracking |
| **Build Tool** | Vite | Fast development & optimized production builds |

---

## 🚀 Instalasi Cepat

### Prasyarat

Pastikan sistem Anda memiliki:

- ✅ **PHP** 8.1 atau lebih baru (dengan ekstensi `pdo_pgsql`)
- ✅ **Composer** (versi terbaru)
- ✅ **Node.js & NPM** (LTS terbaru)
- ✅ **PostgreSQL** 12+ (running)

### Langkah Instalasi

#### 1️⃣ Clone Repository

```bash
git clone https://github.com/your-org/sipadu-papua.git
cd sipadu-papua
```

#### 2️⃣ Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

#### 3️⃣ Konfigurasi Environment

```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### 4️⃣ Setup Database

Buat database PostgreSQL:

```sql
CREATE DATABASE sipadu_papua;
```

Edit file `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sipadu_papua
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

#### 5️⃣ Migrasi & Seeding

```bash
# Jalankan migrasi database
php artisan migrate

# Seed data awal (roles & admin user)
php artisan db:seed
```

#### 6️⃣ Build & Run

```bash
# Compile frontend assets
npm run build

# Start development server
php artisan serve
```

🎉 Aplikasi siap diakses di **http://localhost:8000**

---

## 🔑 Kredensial Default

Setelah seeding berhasil, gunakan kredensial berikut untuk login:

| Role | Email | Password |
|------|-------|----------|
| 👑 Admin | `admin@sipadu.com` | `sipadu2025` |

> ⚠️ **PENTING**: Segera ganti password default setelah login pertama!

---

## 📖 Dokumentasi

### Struktur Role

```
┌─────────────┐
│    Admin    │  ← Full system access
└──────┬──────┘
       │
   ┌───┴───┬───────────┬──────────┐
   │       │           │          │
┌──▼──┐ ┌──▼──────┐ ┌─▼──────┐ ┌─▼──────┐
│Oper-│ │Verifi-  │ │Pimpinan│ │ Guest  │
│ator │ │kator    │ │        │ │        │
└─────┘ └─────────┘ └────────┘ └────────┘
```

### Workflow Pendataan Aset

```mermaid
sequenceDiagram
    participant O as Operator
    participant S as Sistem
    participant V as Verifikator
    participant P as Pimpinan
    
    O->>S: Input Data Aset
    S->>S: Simpan sebagai Draft
    O->>S: Submit untuk Verifikasi
    S->>V: Notifikasi Verifikasi
    V->>S: Review & Approve/Reject
    alt Approved
        S->>O: Notifikasi Approved
        S->>P: Update Dashboard
    else Rejected
        S->>O: Notifikasi + Catatan
        O->>S: Perbaiki Data
    end
```

### API Endpoints (Coming Soon)

```
GET    /api/v1/assets          - List all assets
POST   /api/v1/assets          - Create new asset
GET    /api/v1/assets/{id}     - Get asset detail
PUT    /api/v1/assets/{id}     - Update asset
DELETE /api/v1/assets/{id}     - Delete asset
```

---

## 🧪 Development

### Running Tests

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage
```

### Development Mode

```bash
# Run with hot reload
npm run dev

# In another terminal
php artisan serve
```

### Code Style

```bash
# Format code dengan Laravel Pint
./vendor/bin/pint

# Analyze dengan PHPStan
./vendor/bin/phpstan analyse
```

---

## 📦 Deployment

### Production Build

```bash
# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Build production assets
npm run build

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Environment Variables Penting

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://sipadu.papua.go.id

# Database
DB_CONNECTION=pgsql

# Security
SESSION_DRIVER=database
QUEUE_CONNECTION=database
```

---

## 🤝 Kontribusi

Kami sangat menghargai kontribusi dari komunitas! 

### Cara Berkontribusi

1. 🍴 Fork repository ini
2. 🌿 Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. 💾 Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. 📤 Push ke branch (`git push origin feature/AmazingFeature`)
5. 🔃 Buat Pull Request

### Coding Standards

- Ikuti [PSR-12](https://www.php-fig.org/psr/psr-12/) untuk PHP
- Gunakan [Conventional Commits](https://www.conventionalcommits.org/) untuk commit message
- Tambahkan tests untuk fitur baru
- Update dokumentasi jika diperlukan

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

---

## 👥 Tim

Dikembangkan dengan ❤️ oleh Tim IT Pemerintah Daerah Papua

### Maintainers

- **Project Lead** - [@username](https://github.com/username)
- **Backend Dev** - [@username](https://github.com/username)
- **Frontend Dev** - [@username](https://github.com/username)

---

## 📞 Kontak & Support

- 📧 Email: support@sipadu.papua.go.id
- 🌐 Website: https://sipadu.papua.go.id
- 📱 WhatsApp: +62 XXX XXXX XXXX

### Pelaporan Bug

Temukan bug? Silakan buat [issue baru](https://github.com/your-org/sipadu-papua/issues) dengan label `bug`.

### Request Fitur

Punya ide fitur baru? Buat [issue](https://github.com/your-org/sipadu-papua/issues) dengan label `enhancement`.

---

## 🙏 Acknowledgments

- Laravel Community
- Spatie untuk package-package berkualitas
- Tailwind CSS team
- Alpine.js community
- Semua kontributor yang telah membantu proyek ini

---

<div align="center">

**⭐ Jika proyek ini bermanfaat, berikan star pada repository ini! ⭐**

Made with ❤️ for Papua

</div>
```
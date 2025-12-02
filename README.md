# 🏢 PWEB - Sistem Manajemen Booking Fasilitas

Aplikasi web untuk manajemen pemesanan dan pembayaran fasilitas dengan integrasi Midtrans payment gateway.

## 🚀 Fitur Utama

- ✅ **User Management** - Admin, Pelanggan dengan role-based access
- ✅ **Facility Management** - CRUD fasilitas dengan kategori
- ✅ **Booking System** - Pemesanan dengan validasi tanggal dan konflik
- ✅ **Payment Processing** - Integrasi Midtrans Snap dengan duplicate prevention
- ✅ **Admin Dashboard** - Manajemen booking dan approval
- ✅ **Responsive UI** - Tailwind CSS dengan design system yang konsisten

## 📋 Tech Stack

- **Backend:** Laravel 11
- **Frontend:** Blade Templates + Tailwind CSS
- **Database:** MySQL
- **Payment Gateway:** Midtrans Snap
- **Authentication:** Laravel Auth
- **ORM:** Eloquent

## 🛠️ Prerequisites

- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js 18+ (optional, untuk asset compilation)

## 📦 Installation

### 1. Clone Repository
```bash
git clone https://github.com/your-repo/pweb.git
cd pweb
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pweb-felix
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Configure Midtrans (Optional)
Edit `.env` file:
```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false  # true untuk production
```

### 6. Run Migrations
```bash
php artisan migrate
```

Database akan automatically create semua table yang dibutuhkan.

### 7. (Optional) Seed Demo Data
```bash
php artisan db:seed
```

### 8. Start Development Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 🔐 Default Credentials

Setelah migration, Anda bisa login dengan:

**Admin:**
- Email: `admin@example.com`
- Password: `password`

**Customer:**
- Email: `user@example.com`
- Password: `password`

*Note: Sesuaikan dengan data di seeder jika ada*

## 📁 Project Structure

```
pweb/
├── app/
│   ├── Http/Controllers/     # Request handlers
│   ├── Models/               # Database models
│   ├── Events/               # Event classes
│   ├── Listeners/            # Event listeners
│   └── Services/             # Business logic
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── resources/
│   ├── views/                # Blade templates
│   ├── css/                  # Stylesheets
│   └── js/                   # JavaScript files
├── routes/
│   ├── web.php               # Web routes
│   └── auth.php              # Auth routes
├── config/
│   ├── midtrans.php          # Midtrans configuration
│   └── ...
└── public/                   # Public assets
```

## 🔑 Key Endpoints

### Public Routes
- `GET /` - Homepage
- `GET /facilities` - Daftar fasilitas
- `GET /facilities/{id}` - Detail fasilitas
- `GET /about` - Halaman tentang
- `GET /contact` - Kontak

### Customer Routes (Require Login)
- `GET /customer/dashboard` - Dashboard pelanggan
- `GET /customer/bookings` - Daftar booking
- `POST /customer/bookings` - Buat booking
- `POST /customer/payment` - Proses pembayaran

### Admin Routes (Require Admin Role)
- `GET /admin/dashboard` - Dashboard admin
- `GET /admin/facilities` - Manajemen fasilitas
- `GET /admin/bookings` - Manajemen booking
- `POST /admin/bookings/{id}/approve` - Approve booking
- `POST /admin/bookings/{id}/reject` - Reject booking

## 💳 Payment Flow

```
1. Customer membuat booking → Status: Pending
2. Admin approve booking → Status: Approved
3. Customer bayar via Midtrans → Status: Settlement
4. Payment success → Booking approved + paid
```

### Payment Duplicate Prevention ✅
- Sistem mencegah pembayaran ganda
- Idempotency check pada callback Midtrans
- Authorization check pada setiap transaksi

## 🔧 Configuration Files

### `.env` - Environment Configuration
```env
APP_NAME=Laravel
APP_URL=http://localhost
DB_DATABASE=pweb-felix
MIDTRANS_SERVER_KEY=your_key
MIDTRANS_CLIENT_KEY=your_key
```

### `config/midtrans.php` - Midtrans Settings
Konfigurasi server key, client key, dan production mode

### `config/auth.php` - Authentication
Konfigurasi guards dan providers

## 📊 Database Schema

### Key Tables
- **users** - User accounts
- **roles** - User roles (admin, customer)
- **facilities** - Fasilitas yang bisa di-booking
- **facility_categories** - Kategori fasilitas
- **bookings** - Pemesanan dengan payment status
- **sessions** - User sessions

### Payment Status
- `unpaid` - Belum membayar
- `pending` - Sedang dalam proses pembayaran
- `settlement` - Pembayaran berhasil ✅
- `failed` - Pembayaran gagal
- `expired` - Sesi pembayaran expired

## 🚨 Troubleshooting

### Error: SQLSTATE[HY000] [1045]
```
Solusi: Cek DB_USERNAME dan DB_PASSWORD di .env
```

### Error: Midtrans Snap Token Error
```
Solusi: Pastikan MIDTRANS_SERVER_KEY dan CLIENT_KEY sudah benar di .env
```

### Error: Class not found
```bash
Solusi: 
composer dump-autoload
php artisan cache:clear
```

### Migration gagal
```bash
Solusi:
php artisan migrate:rollback
php artisan migrate
```

## 📚 API Documentation

### Create Booking
```
POST /customer/bookings
Content-Type: application/json

{
  "facility_id": 1,
  "tanggal_mulai": "2025-12-05",
  "tanggal_selesai": "2025-12-07",
  "tipe_penyewa": "Komunitas"
}
```

### Process Payment
```
POST /customer/payment
Content-Type: application/json

{
  "booking_id": 1
}
```

Response:
```json
{
  "snapToken": "transaction_token_here",
  "booking": { ... },
  "clientKey": "your_client_key"
}
```

## 🧪 Testing

### Run Tests
```bash
php artisan test
```

### Test Payment
```bash
php artisan tinker
$booking = App\Models\Booking::find(1);
echo $booking->isPaid();      // Check if paid
echo $booking->canBePaid();   // Check if can pay
```

## 🔒 Security Features

- ✅ CSRF Protection
- ✅ XSS Prevention (Blade escaping)
- ✅ SQL Injection Prevention (Eloquent)
- ✅ Authorization Checks
- ✅ Payment idempotency
- ✅ Secure password hashing

## 📝 Logging

Logs tersimpan di `storage/logs/laravel.log`

Contoh monitoring:
```bash
tail -f storage/logs/laravel.log | grep "Booking\|Payment"
```

## 🤝 Contributing

1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📄 License

MIT License - lihat file LICENSE untuk detail

## 📧 Support

Untuk pertanyaan atau issue, silakan buka GitHub issue atau hubungi admin.

---

**Last Updated:** December 2, 2025  
**Version:** 1.0.0  
**Status:** Production Ready ✅

# 🚀 SETUP GUIDE - PWEB

Panduan cepat untuk setup project PWEB setelah clone dari GitHub.

## ⚡ Quick Setup (5 menit)

### 1. Install Dependencies
```bash
composer install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure Database
Edit file `.env`:
```env
DB_DATABASE=pweb-felix
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan MySQL sudah running dan database `pweb-felix` sudah dibuat:
```bash
mysql -u root
mysql> CREATE DATABASE `pweb-felix`;
mysql> EXIT;
```

### 4. Run Migrations
```bash
php artisan migrate
```

**✅ Done!** Database sudah siap dengan semua table.

### 5. Start Development Server
```bash
php artisan serve
```

Akses di: **http://localhost:8000**

---

## 🔐 Login Credentials

Setelah migrate, ada 2 default user yang bisa digunakan:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password |
| Customer | user@example.com | password |

*Credentials ini dari seeder. Jika belum ada seeder, Anda perlu membuat user manual via tinker.*

---

## 💳 Setup Midtrans (Optional)

Untuk testing pembayaran, setup Midtrans:

### 1. Edit `.env`
```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
```

### 2. Get Keys dari Midtrans
1. Login ke https://dashboard.midtrans.com
2. Go to Settings → Access Keys
3. Copy Server Key dan Client Key
4. Paste ke `.env`

### 3. Test Midtrans
```bash
php artisan tinker
>>> response = Http::post('http://localhost:8000/test-midtrans');
>>> response->json();
```

---

## 📁 Project Structure

```
pweb/
├── README.md                 # Main documentation
├── SETUP.md                  # This file
├── .env.example              # Environment template
├── composer.json             # PHP dependencies
├── app/
│   ├── Http/Controllers/
│   │   └── PaymentController.php    # Payment logic
│   ├── Models/
│   │   ├── Booking.php             # Booking model
│   │   ├── Facility.php
│   │   └── User.php
│   └── Events/
│       └── PaymentSettled.php       # Payment event
├── database/
│   └── migrations/           # All migrations here
├── resources/views/
│   └── pelanggan/
│       └── payment.blade.php        # Payment view
├── routes/
│   └── web.php              # All routes
└── config/
    └── midtrans.php         # Midtrans config
```

---

## ✅ Database Tables

Setelah `php artisan migrate`, table yang dibuat:

1. **users** - User accounts (admin, customer)
2. **roles** - Role definitions
3. **sessions** - User sessions
4. **facilities** - Fasilitas booking
5. **facility_categories** - Kategori fasilitas
6. **bookings** - Pemesanan (dengan payment_status, paid_at)
7. **cache** - Cache table
8. **jobs** - Queue jobs

### Payment Status di Bookings
- `unpaid` - Belum membayar
- `pending` - Sedang proses pembayar
- `settlement` - ✅ Sudah dibayar
- `failed` - ❌ Pembayaran gagal
- `expired` - ⏰ Sesi expired

---

## 🧪 Testing Payment

### Manual Testing
```bash
php artisan tinker

# Check booking status
$b = App\Models\Booking::find(1);
$b->status              # pending, approved, cancelled, completed
$b->payment_status      # unpaid, pending, settlement, failed, expired
$b->paid_at             # null atau timestamp

# Test helper methods
$b->isPaid()            # true/false
$b->canBePaid()         # true/false
$b->isApproved()        # true/false
```

### Payment Flow Test
1. **Create Booking** sebagai customer
2. **Admin Approve** booking
3. **Customer Pay** - Akses `/customer/payment`
4. **Complete Payment** di Midtrans modal
5. **Verify** - Check booking status berubah ke `settlement`

---

## 🚨 Common Issues

### Error 1: "SQLSTATE[HY000] [1045]"
```
Problem: Tidak bisa connect ke MySQL
Solution:
- Pastikan MySQL running
- Cek DB_HOST, DB_USERNAME, DB_PASSWORD di .env
- Create database: CREATE DATABASE `pweb-felix`;
```

### Error 2: "Class PaymentController not found"
```
Solution:
composer dump-autoload
php artisan cache:clear
```

### Error 3: "Snap Token gagal"
```
Problem: Midtrans error
Solution:
- Pastikan MIDTRANS_SERVER_KEY dan CLIENT_KEY benar
- Cek di https://dashboard.midtrans.com/settings/config_info
- IS_PRODUCTION harus false untuk sandbox
```

### Error 4: "Migration gagal"
```
Solution:
php artisan migrate:rollback
php artisan migrate --fresh
```

### Error 5: "No matching routes found"
```
Solution:
php artisan route:list
php artisan cache:clear
```

---

## 🔍 Debugging

### View Logs
```bash
# Real-time logs
tail -f storage/logs/laravel.log

# Filter payment logs
tail -f storage/logs/laravel.log | grep -i payment

# Filter booking logs
tail -f storage/logs/laravel.log | grep -i booking
```

### Database Inspection
```bash
php artisan tinker

# List all bookings
>>> App\Models\Booking::all();

# Check payment status
>>> App\Models\Booking::where('payment_status', 'settlement')->count();

# Check unpaid bookings
>>> App\Models\Booking::where('payment_status', 'unpaid')->get();
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 📚 Key Files Explained

### `app/Http/Controllers/PaymentController.php`
- Method `pay()` - Generate snap token
- Method `callback()` - Handle Midtrans callback
- Method `handleNotification()` - Handle webhook
- Validasi & idempotency check untuk prevent duplicate payment

### `app/Models/Booking.php`
- Method `isPaid()` - Check if booking dibayar
- Method `canBePaid()` - Check if booking bisa dibayar
- Method `isApproved()` - Check if booking di-approve

### `resources/views/pelanggan/payment.blade.php`
- Alert box untuk status pembayaran
- Conditional button (enable/disable sesuai status)
- Snap JS integration untuk payment modal

### `database/migrations/2025_12_02_120000_add_paid_at_to_bookings_table.php`
- Add column `paid_at` untuk tracking waktu pembayaran

---

## 🎯 Deployment Checklist

Sebelum production:

- [ ] Database sudah setup dengan semua migrations
- [ ] `.env` sudah dikonfigurasi (database, Midtrans)
- [ ] `APP_DEBUG=false` di `.env` untuk production
- [ ] `MIDTRANS_IS_PRODUCTION=true` untuk production mode
- [ ] Session & cache sudah working
- [ ] Email configuration sudah setup (optional)
- [ ] Logs monitoring sudah di-setup
- [ ] Backup strategy sudah ready

---

## 📞 Need Help?

1. Check `README.md` untuk dokumentasi lengkap
2. Check logs: `storage/logs/laravel.log`
3. Run tests: `php artisan test`
4. Debug di tinker: `php artisan tinker`

---

**Version:** 1.0.0  
**Last Updated:** December 2, 2025  
**Status:** ✅ Production Ready

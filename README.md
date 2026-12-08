# Sistem Manajemen Koperasi Simpan Pinjam (`pbo-laravel-24-koperasi`)

Aplikasi web full-stack **Sistem Manajemen Koperasi Simpan Pinjam** berbasis **Laravel** dan **Blade + Tailwind CSS**, dibangun sebagai Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO) dengan arsitektur bersih (**Thin Controller, Fat Service & Domain Layer**, PSR-12, PHP 8.2+ strict typing).

---

## Fitur Utama

### Pengurus / Admin (`role:admin`)
- **Dashboard KPI:** Total anggota aktif, total kas simpanan, total pinjaman beredar, jumlah angsuran jatuh tempo, pengajuan pending terbaru, dan transaksi simpanan terakhir.
- **CRUD Anggota:** Pencarian (nama/kode/NIK), filter status (`active`/`inactive`), detail profil beserta rekap simpanan dan riwayat pinjaman.
- **CRUD Simpanan:** Pencatatan simpanan (`pokok`, `wajib`, `sukarela`), filter anggota/jenis/tanggal, validasi minimal simpanan pokok `Rp 100.000`.
- **Manajemen Pinjaman:** Persetujuan pinjaman dalam `DB::transaction()` yang otomatis menerbitkan jadwal angsuran (`installments`) dan audit trail (`loan_logs`), serta penolakan pinjaman dengan alasan wajib.
- **Pembayaran Angsuran & Kwitansi:** Kalkulasi otomatis hari keterlambatan dan denda (`0,2%` per hari), perubahan status pinjaman menjadi `paid_off` otomatis saat seluruh cicilan lunas, dan cetak kwitansi pembayaran.
- **Laporan & Cetak:** Laporan kas simpanan dan pinjaman berdasarkan periode tanggal dengan dukungan `@media print`.

### Anggota (`role:member`)
- **Dashboard Anggota:** Rincian simpanan (`pokok`, `wajib`, `sukarela`), plafon pinjaman maksimal (`3× total simpanan`), status pinjaman aktif, dan tagihan angsuran terdekat.
- **Simulasi Bunga Interaktif:** Perbandingan langsung sisi-ke-sisi antara **Pinjaman Produktif** (bunga efektif/menurun `1,0%/bulan`, admin `1,5%`, tenor `3–36` bulan) dan **Pinjaman Darurat** (bunga flat `0,5%/bulan`, bebas biaya admin `0%`, tenor `1–6` bulan) beserta jadwal cicilan bulanan lengkap.
- **Pengajuan Pinjaman Online:** Validasi aturan bisnis koperasi melalui `LoanService` & Custom Exceptions.
- **Riwayat Simpanan & Jadwal Angsuran:** Mutasi simpanan pribadi dan detail jadwal cicilan.

---

## Akun Demo (Seeder)

Semua akun demo menggunakan kata sandi: `password`

| Peran | Email | Keterangan |
| :--- | :--- | :--- |
| **Admin / Pengurus** | `admin@koperasi.test` | Akses penuh manajemen koperasi |
| **Anggota 1** | `budi@koperasi.test` | Memiliki simpanan & 1 pinjaman `approved` |
| **Anggota 2** | `siti@koperasi.test` | Memiliki simpanan & 1 pinjaman `pending` |
| **Anggota 3–5** | `andi@koperasi.test`, `dewi@koperasi.test`, `rudi@koperasi.test` | Anggota aktif dengan riwayat simpanan |

---

## Langkah Instalasi Lokal

1. **Install dependency PHP:**
   ```bash
   composer install
   ```
2. **Konfigurasi environment & database:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Secara default `.env` menggunakan SQLite di `database/database.sqlite`)*
3. **Jalankan migrasi dan seeder:**
   ```bash
   php artisan migrate:fresh --seed
   ```
4. **Jalankan automated tests:**
   ```bash
   php artisan test
   ```
5. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   *(Catatan Windows dengan XAMPP: jika `php` belum ada di `PATH`, gunakan `C:\xampp\php\php.exe artisan serve`)*

---

## Pemetaan 14 Materi PBO (OOP)

| No | Materi PBO | Implementasi Class / Interface / Trait | Path File |
| :-: | :--- | :--- | :--- |
| 1 | **Class & Object** | `Member`, `Saving`, `Loan`, `Installment`, `LoanLog`, `ProductiveLoan`, `EmergencyLoan` | `app/Models/` & `app/Domain/Loans/` |
| 2 | **Property & Method** | `LoanProduct`, `LoanCalculatorService`, `LoanService`, `SavingService`, `InstallmentService` | `app/Domain/Loans/LoanProduct.php`, `app/Services/` |
| 3 | **Encapsulation** | Properti `protected`/`private` (`$principal`, `$tenorMonths`, `$adminFeeRate`) dengan getter/setter bervalidasi | `app/Domain/Loans/LoanProduct.php` |
| 4 | **Constructor & Destructor** | `__construct()` (validasi argumen) & `__destruct()` (lifecycle debug logging) | `app/Domain/Loans/LoanProduct.php` |
| 5 | **Inheritance** | `ProductiveLoan extends LoanProduct`, `EmergencyLoan extends LoanProduct` | `app/Domain/Loans/ProductiveLoan.php`, `app/Domain/Loans/EmergencyLoan.php` |
| 6 | **Polymorphism** | Override `calculateTotalInterest()`, `calculateMonthlyInstallment()`, `generateSchedule()` dengan rumus berbeda | `app/Domain/Loans/ProductiveLoan.php`, `app/Domain/Loans/EmergencyLoan.php` |
| 7 | **Abstract Class** | `abstract class LoanProduct` dengan abstract method `calculateTotalInterest()` & `getMaxTenor()` | `app/Domain/Loans/LoanProduct.php` |
| 8 | **Interface** | `interface InstallmentCalculableInterface` | `app/Interfaces/InstallmentCalculableInterface.php` |
| 9 | **Trait** | `CurrencyFormatterTrait` (`formatRupiah`) & `HasLoanAuditTrait` (`recordLoanAudit`) | `app/Traits/CurrencyFormatterTrait.php`, `app/Traits/HasLoanAuditTrait.php` |
| 10 | **Static & Final** | `final class CooperativeRule` dengan konstanta & static method `calculateMaxLoanLimit()`, `calculateLateFine()` | `app/Domain/Rules/CooperativeRule.php` |
| 11 | **Custom Exception** | `LoanLimitExceededException`, `InvalidTenorException`, `UnpaidLoanExistsException` | `app/Exceptions/` |
| 12 | **Eloquent ORM & Relasi** | `User`, `Member`, `Saving`, `Loan`, `Installment`, `LoanLog` (`hasOne`, `hasMany`, `belongsTo`) | `app/Models/` |
| 13 | **Service Layer & Factory Pattern** | `LoanProductFactory::make()` & Application Services (`LoanCalculatorService`, `LoanService`, `SavingService`, `InstallmentService`) | `app/Domain/Loans/LoanProductFactory.php`, `app/Services/` |
| 14 | **Automated Testing** | Unit Tests (`LoanProductTest`, `CooperativeRuleTest`, `LoanServiceExceptionsTest`) & Feature Tests (`AuthAndRoleAccessTest`, `LoanWorkflowTest`) | `tests/Unit/`, `tests/Feature/` |

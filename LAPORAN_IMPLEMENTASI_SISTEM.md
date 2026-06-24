# BAB IV  
# IMPLEMENTASI SISTEM

## 4.1 Implementasi Dari Perancangan Sistem Desain

Uraian implementasi dari sistem Dashboard Manajemen POSM/Matpro Indosat yang telah dirancang pada bab sebelumnya. Implementasi dibagi ke dalam beberapa komponen utama, meliputi implementasi arsitektur sistem desain, struktur organisasi kode sumber, dan implementasi antarmuka pengguna.

Sistem Dashboard Manajemen POSM/Matpro Indosat dibangun menggunakan pola arsitektur MVC (Model-View-Controller) untuk memastikan separasi yang jelas antara lapisan data, presentasi, dan logika aplikasi. Arsitektur ini dipilih karena kemampuannya dalam menyediakan struktur yang terorganisir dan mudah dipelihara untuk aplikasi dengan kompleksitas tinggi.

**Model** berfungsi sebagai lapisan data yang mengelola seluruh entitas dalam sistem, termasuk pengelolaan data permintaan POSM, purchase order, vendor shipment, matpro receipts, dan manajemen pengguna dengan sistem role-based. Lapisan ini bertanggung jawab atas validasi data, relasi antar entitas, dan komunikasi dengan database PostgreSQL.

**View** berperan sebagai lapisan presentasi yang menampilkan informasi kepada pengguna melalui antarmuka yang interaktif dan responsif. Komponen ini mencakup formulir input permintaan POSM, dashboard approval designer, interface vendor untuk upload resi, panel admin untuk purchase order, serta berbagai laporan dan visualisasi data menggunakan Blade Template Engine.

**Controller** berfungsi sebagai orchestrator yang mengatur alur komunikasi antara Model dan View. Lapisan ini menangani logika bisnis aplikasi, memproses request dari pengguna, mengelola approval workflow, assignment vendor, tracking pengiriman, dan menentukan respons yang tepat berdasarkan aturan bisnis yang berlaku.

Secara umum, alur kerja implementasi sistem desain dimulai dari View di sisi pengguna. Ketika pengguna melakukan aksi terhadap aplikasi, seperti membuat permintaan POSM baru, menyetujui/menolak permintaan (designer), mengupload resi pengiriman (vendor), atau mengelola purchase order (admin), View akan mengirimkan request melalui routing ke fungsi yang sesuai di controller backend. 

Controller akan memproses request tersebut berdasarkan logika bisnis yang telah ditentukan, termasuk berinteraksi dengan Model untuk mengambil atau memanipulasi data. Model bertugas berkomunikasi dengan database PostgreSQL, mengambil data permintaan POSM, menyimpan data baru, memperbarui status approval, menyimpan informasi pengiriman, atau melakukan operasi lain sesuai kebutuhan. 

Hasil yang diperoleh dari Model akan dikembalikan ke Controller, yang kemudian akan mengarahkan data tersebut ke View yang sesuai. View menerima data tersebut dan menampilkannya kepada pengguna dalam bentuk antarmuka yang telah dirancang dengan Tailwind CSS. Pendekatan ini memudahkan pengembangan fitur tambahan di masa depan, seperti notifikasi real-time, ekspor data laporan, integrasi GPS tracking, serta memungkinkan integrasi lebih lanjut dengan sistem inventory atau ERP jika diperlukan.

Implementasi sistem menggunakan **Laravel Framework** sebagai backend yang mengikuti prinsip MVC pattern. Laravel dipilih karena menyediakan Eloquent ORM untuk manajemen database yang efisien, routing system yang powerful, middleware untuk autentikasi dan autorisasi berbasis role, serta ekosistem yang matang. Frontend dikembangkan menggunakan **Blade Template Engine** dengan integrasi **Tailwind CSS** untuk styling dan **JavaScript/AJAX** untuk interaksi dinamis tanpa reload halaman.

Pemilihan teknologi ini didasarkan pada kebutuhan pengembangan aplikasi web modern yang memerlukan performa tinggi, keamanan yang kuat, dan skalabilitas yang baik. Alur kerja implementasi dimulai ketika pengguna berinteraksi dengan View melalui browser. Setiap aksi pengguna, seperti registrasi permintaan POSM baru, approval designer, assignment vendor, upload resi pengiriman, atau upload bukti penerimaan matpro, akan memicu pengiriman HTTP request (GET/POST/PUT/DELETE) ke endpoint yang sesuai.

Controller menerima request tersebut dan melakukan validasi input menggunakan Laravel Validation Rules, otorisasi pengguna berdasarkan role (Markom Branch, Designer, Vendor, Admin, Sofie), serta menjalankan logika bisnis yang diperlukan seperti workflow approval, status tracking, dan foreign key relationship management. Proses ini melibatkan interaksi dengan Model untuk mengambil, memvalidasi, atau memanipulasi data sesuai dengan operasi yang diminta.

Model berkomunikasi dengan database PostgreSQL melalui Eloquent ORM untuk menjalankan operasi CRUD (Create, Read, Update, Delete), mengelola relasi one-to-many dan many-to-one antar tabel, serta mengembalikan hasil ke Controller. Controller kemudian memformat respons yang sesuai baik dalam bentuk JSON untuk AJAX request maupun redirect dengan session flash message untuk operasi form submission, dan mengirimkannya kembali ke View untuk ditampilkan kepada pengguna.

Pendekatan arsitektur ini memungkinkan pengembangan fitur tambahan secara modular, seperti:
- Integrasi dengan sistem notifikasi email atau WhatsApp
- Export data ke berbagai format (Excel, PDF, CSV)
- Implementasi dashboard analytics dengan grafik dan chart
- Integrasi GPS tracking untuk monitoring pengiriman real-time
- Integrasi dengan sistem inventory management
- Implementasi barcode/QR code scanning untuk tracking
- Audit trail dan logging system yang komprehensif

## 4.2 Struktur Kerangka Kode Sumber

Kode sumber aplikasi diorganisir mengikuti struktur standar Laravel Framework yang terstruktur dan modular untuk mendukung pengembangan aplikasi web yang scalable dan maintainable. Struktur ini memisahkan berbagai komponen aplikasi berdasarkan fungsinya, mulai dari routing, controllers, models, views, hingga konfigurasi dan assets.

### Struktur Direktori Aplikasi

```
dashboard_indosat3/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminPurchaseOrderController.php
│   │   │   ├── AuthController.php
│   │   │   ├── DesignerController.php
│   │   │   ├── POController.php
│   │   │   ├── POSMRequestController.php
│   │   │   ├── PurchaseOrderController.php
│   │   │   ├── SofiePurchaseOrderController.php
│   │   │   ├── UserController.php
│   │   │   ├── VendorController.php
│   │   │   └── VendorShipmentController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── MatproReceipt.php
│   │   ├── POItem.php
│   │   ├── POSMRequest.php
│   │   ├── PurchaseOrder.php
│   │   ├── User.php
│   │   └── VendorShipment.php
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/
│   ├── app.php
│   ├── providers.php
│   └── cache/
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   ├── filesystems.php
│   ├── logging.php
│   ├── mail.php
│   ├── queue.php
│   ├── services.php
│   └── session.php
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2025_10_27_041314_add_role_to_users_table.php
│   │   ├── 2025_10_27_044517_create_purchase_orders_and_po_items_tables.php
│   │   ├── 2025_10_31_072409_create_posm_requests_table.php
│   │   ├── 2025_10_31_083125_create_matpro_receipts_table.php
│   │   ├── 2025_11_03_000000_create_vendor_shipments_table.php
│   │   ├── 2025_11_10_103800_add_designer_fields_to_posm_requests_table.php
│   │   └── 2025_12_23_000001_add_posm_request_id_to_vendor_shipments_table.php
│   ├── seeders/
│   │   └── DatabaseSeeder.php
│   └── factories/
│       └── UserFactory.php
├── public/
│   ├── index.php
│   ├── css/
│   ├── js/
│   ├── images/
│   └── storage/
├── resources/
│   ├── views/
│   │   ├── login.blade.php
│   │   ├── register.blade.php
│   │   ├── posmindex.blade.php
│   │   ├── posmform.blade.php
│   │   ├── designer.blade.php
│   │   ├── vendor.blade.php
│   │   ├── admin_po.blade.php
│   │   ├── sofie_po.blade.php
│   │   └── upload_matpro.blade.php
│   ├── css/
│   │   ├── app.css
│   │   ├── responsive-global.css
│   │   └── [specific-page].css
│   └── js/
│       └── app.js
├── routes/
│   ├── web.php
│   └── console.php
├── storage/
│   ├── app/
│   │   ├── public/
│   │   │   ├── posm-attachments/
│   │   │   ├── resi-photos/
│   │   │   ├── gps-screenshots/
│   │   │   └── matpro-receipts/
│   ├── framework/
│   │   ├── cache/
│   │   ├── sessions/
│   │   └── views/
│   └── logs/
│       └── laravel.log
├── tests/
│   ├── Feature/
│   └── Unit/
├── vendor/
├── .env
├── .env.example
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── vite.config.js
└── README.md
```

### Penjelasan Struktur Direktori

#### **app/** - Direktori Inti Aplikasi
Berisi seluruh logika bisnis aplikasi yang diorganisir berdasarkan layer MVC.

**app/Http/Controllers/** - Controller Layer
Mengandung controller classes yang menangani HTTP request dan response:

- **AuthController.php**: Mengelola autentikasi pengguna (login, logout, register) dengan validasi dan session management.
- **POSMRequestController.php**: Menangani CRUD permintaan POSM dari Markom Branch, termasuk upload file attachments, validasi form, dan menampilkan resi pengiriman.
- **DesignerController.php**: Mengelola approval workflow, rejection dengan alasan, assignment vendor ke production task, dan update production status.
- **VendorController.php**: Menampilkan dashboard vendor dengan list production tasks yang di-assign dan tracking riwayat pengiriman.
- **VendorShipmentController.php**: Menangani upload resi pengiriman, foto bukti, GPS screenshot, dan linking dengan posm_request_id menggunakan foreign key.
- **AdminPurchaseOrderController.php**: Mengelola CRUD Purchase Order dan PO Items untuk role Admin.
- **SofiePurchaseOrderController.php**: Interface khusus untuk role Sofie melihat dan mengelola Purchase Order.
- **PurchaseOrderController.php**: API endpoint untuk mendapatkan data Purchase Order dengan pagination.
- **UserController.php**: Manajemen user accounts, roles, dan permissions.

**app/Models/** - Model Layer
Menyimpan Eloquent Model yang merepresentasikan tabel database:

- **User.php**: Model pengguna dengan role-based access control (Markom Branch, Designer, Vendor, Admin, Sofie), relasi ke POSMRequest, VendorShipment, dan MatproReceipt.
- **POSMRequest.php**: Model permintaan POSM dengan fields branch, purpose, posm_type, quantity, deadline, status approval, production_status, assigned_vendor_id, dan relasi ke User, VendorShipment.
- **VendorShipment.php**: Model pengiriman vendor dengan foreign key posm_request_id, fields resi_pengiriman, foto_resi, gps_screenshot, status, dan relasi belongsTo POSMRequest.
- **PurchaseOrder.php**: Model purchase order dengan fields nomor_po, judul_po, tanggal_po, rfs_date, jenis_item, dan relasi hasMany ke POItem.
- **POItem.php**: Model item purchase order dengan relasi belongsTo ke PurchaseOrder.
- **MatproReceipt.php**: Model bukti penerimaan matpro dengan upload foto dan tracking status.

**app/Providers/** - Service Providers
Mengandung service providers untuk bootstrapping aplikasi:
- **AppServiceProvider.php**: Provider utama untuk registrasi services dan binding dependencies.

#### **bootstrap/** - Bootstrap Files
Berisi file untuk bootstrapping framework Laravel:
- **app.php**: Bootstrap aplikasi dan load service providers.
- **providers.php**: Daftar service providers yang di-load.
- **cache/**: Cache untuk optimasi bootstrapping.

#### **config/** - Configuration Files
Menyimpan semua file konfigurasi aplikasi:
- **app.php**: Konfigurasi aplikasi (name, environment, timezone, locale).
- **auth.php**: Konfigurasi autentikasi (guards, providers, passwords).
- **database.php**: Konfigurasi koneksi database PostgreSQL dengan credentials.
- **filesystems.php**: Konfigurasi storage (disk local, public, S3).
- **logging.php**: Konfigurasi logging channels dan levels.
- **mail.php**: Konfigurasi email service (SMTP, mailgun, dll).
- **session.php**: Konfigurasi session driver dan lifetime.

#### **database/** - Database Management
Mengandung file-file untuk manajemen database:

**database/migrations/** - Schema Migrations
Migration files untuk version control database schema:
- Migration untuk tabel users dengan role enum
- Migration untuk tabel posm_requests dengan approval workflow fields
- Migration untuk tabel vendor_shipments dengan foreign key ke posm_requests
- Migration untuk tabel purchase_orders dan po_items
- Migration untuk tabel matpro_receipts
- Migration untuk menambahkan fields production_status dan assigned_vendor_id

**database/seeders/** - Data Seeders
Script untuk populate database dengan data initial:
- **DatabaseSeeder.php**: Seeder utama untuk users dan sample data.

**database/factories/** - Model Factories
Factory definitions untuk testing dan seeding:
- **UserFactory.php**: Factory untuk generate dummy user data.

#### **public/** - Public Assets
Direktori yang accessible dari web server:
- **index.php**: Entry point aplikasi.
- **css/**: Compiled CSS files (Tailwind CSS output, custom styles).
- **js/**: JavaScript files (AJAX handlers, form validation).
- **images/**: Static images (logos, icons).
- **storage/**: Symbolic link ke storage/app/public untuk uploaded files.

#### **resources/** - Frontend Resources
Mengandung file-file frontend sebelum compilation:

**resources/views/** - Blade Templates
Template files dengan Blade syntax untuk rendering HTML:
- **login.blade.php**: Halaman login dengan gradient background.
- **register.blade.php**: Halaman registrasi user baru.
- **posmindex.blade.php**: Dashboard Markom Branch dengan list permintaan dan PO.
- **posmform.blade.php**: Form create/edit permintaan POSM dengan upload multiple files.
- **designer.blade.php**: Dashboard Designer untuk approval, assignment vendor, dan production status.
- **vendor.blade.php**: Dashboard Vendor untuk upload resi dan tracking shipments.
- **admin_po.blade.php**: Dashboard Admin untuk CRUD Purchase Orders.
- **sofie_po.blade.php**: Dashboard Sofie untuk view Purchase Orders.
- **upload_matpro.blade.php**: Form upload bukti penerimaan matpro.

**resources/css/** - Stylesheets
CSS files untuk styling:
- Custom stylesheets untuk responsive design dan specific page styling.

**resources/js/** - JavaScript Files
JavaScript source files untuk interactivity:
- AJAX handlers untuk dynamic content loading.
- Form validation dan submission.

#### **routes/** - Application Routes
Mendefinisikan routing aplikasi:

**routes/web.php** - Web Routes
Semua HTTP routes untuk aplikasi web:
```php
// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// POSM Request Routes (Markom Branch)
Route::middleware(['auth'])->group(function () {
    Route::get('/posm-requests', [POSMRequestController::class, 'index']);
    Route::get('/posm-requests/create', [POSMRequestController::class, 'create']);
    Route::post('/posm-requests', [POSMRequestController::class, 'store']);
    Route::get('/posm-requests/{id}', [POSMRequestController::class, 'show']);
    Route::delete('/posm-requests/{id}', [POSMRequestController::class, 'destroy']);
});

// Designer Routes (Approval Workflow)
Route::middleware(['auth', 'role:designer'])->prefix('designer')->group(function () {
    Route::get('/dashboard', [DesignerController::class, 'index']);
    Route::get('/requests/{id}', [DesignerController::class, 'show']);
    Route::post('/requests/{id}/approval', [DesignerController::class, 'updateApproval']);
    Route::post('/requests/{id}/production-status', [DesignerController::class, 'updateProductionStatus']);
});

// Vendor Routes (Upload Resi)
Route::middleware(['auth', 'role:vendor'])->prefix('vendor')->group(function () {
    Route::get('/dashboard', [VendorController::class, 'index']);
    Route::get('/shipments', [VendorShipmentController::class, 'index']);
    Route::post('/shipments', [VendorShipmentController::class, 'store']);
});

// Admin Routes (Purchase Orders)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('purchase-orders', AdminPurchaseOrderController::class);
});

// Sofie Routes (View Purchase Orders)
Route::middleware(['auth', 'role:sofie'])->prefix('sofie')->group(function () {
    Route::get('/purchase-orders', [SofiePurchaseOrderController::class, 'index']);
});
```

#### **storage/** - Storage Directory
Penyimpanan file-file aplikasi yang di-generate atau diupload:

**storage/app/public/** - Public Storage
Symlinked ke public/storage untuk file uploads:
- **posm-attachments/**: File attachments dari permintaan POSM (Excel, PPT, gambar).
- **resi-photos/**: Foto bukti resi dari vendor.
- **gps-screenshots/**: Screenshot GPS lokasi pengiriman.
- **matpro-receipts/**: Foto bukti penerimaan matpro.

**storage/framework/** - Framework Generated Files
Cache dan temporary files:
- **cache/**: Application cache.
- **sessions/**: Session files.
- **views/**: Compiled Blade templates.

**storage/logs/** - Application Logs
Log files untuk debugging dan monitoring:
- **laravel.log**: Main application log dengan rotation daily.

#### **tests/** - Automated Tests
Unit tests dan feature tests:
- **Feature/**: Integration tests untuk HTTP endpoints.
- **Unit/**: Unit tests untuk individual components.

#### **vendor/** - Composer Dependencies
Third-party packages yang di-install via Composer:
- Laravel Framework core
- Laravel UI
- Guzzle HTTP client
- PHPUnit testing framework
- Dan dependencies lainnya

#### **Root Files** - Configuration & Entry Points
- **.env**: Environment configuration (database credentials, app key, mail config).
- **artisan**: CLI tool untuk Laravel commands (migrate, seed, serve, dll).
- **composer.json**: PHP dependencies dan autoload configuration.
- **package.json**: Node.js dependencies untuk frontend build tools.
- **vite.config.js**: Vite configuration untuk asset bundling.

### Keunggulan Struktur Ini

1. **Separation of Concerns**: Setiap layer (Model, View, Controller) terpisah dengan jelas.
2. **Scalability**: Mudah menambah fitur baru tanpa merusak struktur existing.
3. **Maintainability**: Kode terorganisir dengan baik, mudah di-maintain dan di-debug.
4. **Security**: File konfigurasi dan sensitive data di luar public directory.
5. **Testing**: Struktur yang jelas memudahkan penulisan automated tests.
6. **Reusability**: Components dan models dapat di-reuse di berbagai bagian aplikasi.

## 4.3 Implementasi Antarmuka Pengguna

Berikut adalah implementasi antarmuka pengguna sistem Dashboard Manajemen POSM/Matpro Indosat. Sistem dirancang untuk mengelola permintaan POSM/Matpro, approval workflow, vendor assignment, tracking pengiriman, dan purchase order management secara terintegrasi dengan role-based access control. Berikut implementasi antarmuka pengguna untuk setiap role:

---

### 4.3.1 Halaman Login

Halaman ini berfungsi untuk autentikasi pengguna agar dapat mengakses sistem Dashboard Indosat dengan aman. Sistem menggunakan role-based authentication yang akan mengarahkan user ke dashboard yang sesuai berdasarkan role mereka (Markom Branch, Designer, Vendor, Admin, atau Sofie).

**Fitur:**
- Form login dengan email dan password
- Validasi input di sisi frontend dan backend
- Session management untuk keamanan
- Remember me checkbox untuk kemudahan akses
- Link ke halaman registrasi
- Redirect otomatis ke dashboard sesuai role setelah login berhasil
- Error message untuk kredensial yang salah

**[Gambar 4.1 Halaman Login - Masukkan screenshot di sini]**

---

### 4.3.2 Halaman Registrasi

Halaman ini memuat form registrasi untuk pendaftaran user baru ke dalam sistem dengan pemilihan role yang sesuai.

**Fitur:**
- Form input nama lengkap, email, password, dan konfirmasi password
- Dropdown pemilihan role (Markom Branch, Designer, Vendor, Admin, Sofie)
- Validasi email unique dan password strength
- Password confirmation validation
- Link kembali ke halaman login
- Auto-redirect ke login setelah registrasi berhasil

**[Gambar 4.2 Halaman Registrasi - Masukkan screenshot di sini]**

---

## Role: Markom Branch

### 4.3.3 Dashboard Markom Branch (List Permintaan POSM)

Halaman ini menampilkan dashboard utama untuk role Markom Branch yang berisi daftar semua permintaan POSM yang telah dibuat beserta statistik dan data Purchase Order dari Admin.

**Fitur:**
- Statistik cards: Total Permintaan, Menunggu Persetujuan, Disetujui, Selesai
- Tabel permintaan POSM dengan pagination
- Kolom: NO, Waktu Request, Branch/Keperluan, Jenis POSM, QTY, Deadline, Status, Aksi
- Status badges dengan color coding (Pending: kuning, Approved: hijau, Rejected: merah, Completed: ungu)
- Button aksi: View Detail (icon mata), Delete (icon sampah - hanya untuk status pending)
- Tombol "Buat Permintaan Baru" untuk membuat request baru
- Tombol "Upload Bukti Penerimaan" untuk upload matpro receipt
- Tabel Purchase Order dari Admin dengan info: Nomor PO, Judul PO, Tanggal PO, RFS Date, Jenis Item
- Button "Lihat Bukti" untuk melihat detail PO
- Pagination untuk kedua tabel (POSM Requests & Purchase Orders)
- Responsive design dengan gradient navbar pink-purple

**[Gambar 4.3 Dashboard Markom Branch - Masukkan screenshot di sini]**

---

### 4.3.4 Form Buat Permintaan POSM Baru

Halaman ini menyediakan form input yang digunakan untuk memasukkan data permintaan POSM/Matpro baru ke sistem.

**Fitur:**
- Form input lengkap dengan sections:
  - **Informasi Branch**: Branch/Cabang, Nama Requester, Nomor Telepon, Lokasi Pemasangan
  - **Detail Permintaan**: Tujuan/Peruntukan POSM, Jenis POSM (Katalog), Quantity, Jenis Finishing, Elemen Wajib
  - **Informasi Pengiriman**: Alamat Pengiriman Lengkap, Deadline POSM Diterima
  - **Link & Attachment**: Link Spreadsheet/Excel, Link PPT/Desain, Upload File Attachments (multiple)
  - **Catatan Tambahan**: Textarea untuk catatan optional
- Validasi required fields dengan indicator (*) merah
- Upload multiple files dengan preview
- Date picker untuk deadline dengan format Indonesia
- Textarea auto-expand untuk alamat dan elemen wajib
- Button "Kirim Permintaan" dengan icon
- Button "Kembali" ke dashboard
- Responsive form layout dengan Tailwind CSS styling

**[Gambar 4.4 Form Buat Permintaan POSM - Masukkan screenshot di sini]**

---

### 4.3.5 Detail Permintaan POSM (Modal)

Halaman modal ini menampilkan detail lengkap dari permintaan POSM yang dipilih beserta informasi tracking resi pengiriman dari vendor.

**Fitur:**
- Modal popup dengan overlay background
- Detail informasi lengkap permintaan POSM dalam grid layout
- Section informasi resi pengiriman dari vendor:
  - Badge jumlah resi
  - List resi dengan nomor, nama vendor, tanggal pengiriman, dan status
  - Color coding: hijau untuk selesai, biru untuk dalam pengiriman
  - Icon dan styling yang informatif
- Tombol download untuk file attachments
- Link eksternal untuk spreadsheet dan design link
- Display rejection reason jika permintaan ditolak
- Button close (X) untuk menutup modal
- Auto-close saat klik di luar modal

**[Gambar 4.5 Detail Permintaan POSM - Masukkan screenshot di sini]**

---

### 4.3.6 Delete Permintaan POSM

Fitur ini memungkinkan Markom Branch untuk menghapus permintaan POSM yang masih berstatus pending (belum disetujui/ditolak).

**Fitur:**
- Icon trash button pada kolom aksi (hanya muncul untuk status pending)
- Confirmation dialog sebelum delete dengan pesan konfirmasi
- Soft delete atau hard delete dari database
- Success/error message setelah operasi
- Auto-refresh tabel setelah delete berhasil
- Restricted: hanya bisa delete permintaan sendiri dan status pending

**[Gambar 4.6 Delete Permintaan POSM - Masukkan screenshot di sini]**

---

### 4.3.7 Upload Bukti Penerimaan Matpro

Halaman ini berfungsi untuk mengupload bukti penerimaan matpro/POSM yang telah diterima oleh Markom Branch.

**Fitur:**
- Form upload dengan dropdown pilihan permintaan POSM yang sudah approved
- Upload foto bukti penerimaan (multiple images support)
- Input tanggal penerimaan dengan date picker
- Textarea untuk catatan penerimaan
- Preview gambar yang diupload sebelum submit
- Validasi ukuran dan tipe file (JPEG, PNG, max 5MB)
- Button "Upload Bukti" dan "Kembali"
- Success message dan redirect ke dashboard setelah upload berhasil

**[Gambar 4.7 Upload Bukti Penerimaan Matpro - Masukkan screenshot di sini]**

---

## Role: Designer

### 4.3.8 Dashboard Designer (Inbox Approval)

Halaman ini menampilkan dashboard untuk role Designer yang berisi permintaan POSM yang menunggu approval dan riwayat approval yang telah dilakukan.

**Fitur:**
- Statistik cards dengan gradient pink: Total Requests, Pending Approval, Urgent Requests, Approved SLA <24h, On Process
- Tab switching antara "Permintaan Masuk" dan "Riwayat Approval"
- **Tab Permintaan Masuk**:
  - Tabel permintaan pending dengan info lengkap
  - Kolom: Request Number, Waktu Request, Branch/Keperluan, Jenis POSM, QTY, Deadline, Days Left, Aksi
  - Days Left badge dengan color coding (merah: <3 hari, kuning: 3-7 hari, hijau: >7 hari)
  - Button aksi per row: Lihat Detail, ACC (approve), Reject
  - Pagination dengan navigation arrows
- **Tab Riwayat Approval**:
  - Tabel approved/rejected requests dengan production status
  - Kolom tambahan: Status Approval, Status Produksi, Vendor Assigned, Approved By, Approved At
  - Production status badge: solid green untuk "SELESAI", gradient pink untuk "START PRODUCE", grey untuk null
  - Button "Step" untuk manage production workflow (assign vendor, update status)
  - Button "Step" disabled dan hijau jika sudah selesai
  - Filter dan search functionality
  - Pagination dengan info halaman

**[Gambar 4.8 Dashboard Designer - Tab Permintaan Masuk - Masukkan screenshot di sini]**

**[Gambar 4.9 Dashboard Designer - Tab Riwayat Approval - Masukkan screenshot di sini]**

---

### 4.3.9 Detail Permintaan POSM Designer (Modal)

Modal ini menampilkan informasi detail lengkap permintaan POSM untuk designer review sebelum approval.

**Fitur:**
- Request Number dengan styling prominent (pink border dan large font)
- Grid layout 2 kolom untuk informasi detail
- Sections yang jelas: Branch Info, Requester Info, Deadline, Purpose, POSM Type, Quantity, Finishing Type
- Special highlighting untuk Tujuan/Peruntukan dan Jenis POSM (yellow background, border)
- Display Elemen Wajib dengan background khusus
- Alamat Pengiriman dengan text wrapping
- Link buttons untuk Spreadsheet/Excel dan PPT/Desain (external links dengan icon)
- Download buttons untuk file attachments (multiple files)
- Text truncation dengan "Klik untuk lihat lengkap" untuk long text
- Popup modal untuk full text display
- Button close untuk menutup modal

**[Gambar 4.10 Detail Permintaan Designer - Masukkan screenshot di sini]**

---

### 4.3.10 Approve Permintaan (ACC Button)

Fitur untuk menyetujui permintaan POSM dengan workflow approval.

**Fitur:**
- Button "ACC" dengan icon checkmark pada tabel
- Confirmation dialog: "Apakah Anda yakin ingin menyetujui permintaan ini?"
- AJAX request tanpa reload halaman
- Update status menjadi "approved" di database
- Set approved_by dan approved_at timestamp
- Production status diset null (tidak langsung completed)
- Success notification dengan auto-dismiss
- Auto-refresh tabel setelah approval
- Move request dari tab "Permintaan Masuk" ke "Riwayat Approval"
- Notifikasi ke Markom Branch (jika sistem notifikasi aktif)

**[Gambar 4.11 Approve Permintaan - Masukkan screenshot di sini]**

---

### 4.3.11 Reject Permintaan dengan Alasan

Fitur untuk menolak permintaan POSM dengan menyertakan alasan penolakan.

**Fitur:**
- Button "Reject" dengan icon X berwarna merah pada tabel
- Modal popup form rejection dengan textarea alasan penolakan
- Validasi required untuk rejection reason (min 10 karakter)
- Character counter pada textarea
- Button "Kirim Penolakan" dan "Batal"
- AJAX request untuk submit rejection
- Update status menjadi "rejected" di database dengan rejection_reason
- Set approved_by dan approved_at timestamp
- Success notification dan error handling
- Auto-refresh tabel setelah rejection
- Alasan penolakan dapat dilihat oleh Markom Branch di detail modal
- Notifikasi ke Markom Branch dengan alasan

**[Gambar 4.12 Reject Permintaan - Masukkan screenshot di sini]**

---

### 4.3.12 Manage Production Workflow (Step Button)

Modal untuk mengelola workflow produksi setelah permintaan disetujui, termasuk assign vendor dan update production status.

**Fitur:**
- Button "Step" dengan icon tasks pada tab Riwayat Approval
- Button berubah jadi hijau dan disabled jika production_status = "completed"
- Modal popup Production Workflow Manager dengan sections:
  - **Current Status Section**: Display current production status dengan badge color coded
  - **Assign Vendor Section**: Dropdown list vendor dengan nama dan email, button "Assign Vendor ke Task Ini"
  - **Update Production Status Section**: Radio buttons untuk status (Start Produce / Selesai), button "Update Status"
- Vendor list didapat dari tabel users dengan role = 'vendor'
- Assign vendor: AJAX request update assigned_vendor_id dan production_status = 'start_produce'
- Update status: AJAX request update production_status (start_produce/completed)
- Validation: tidak bisa complete jika vendor belum di-assign
- Success/error notifications
- Auto-refresh tabel setelah update
- Button close untuk menutup modal
- Tracking siapa dan kapan status diupdate

**[Gambar 4.13 Production Workflow Management - Masukkan screenshot di sini]**

---

## Role: Vendor

### 4.3.13 Dashboard Vendor (Production Tasks)

Halaman ini menampilkan dashboard untuk role Vendor yang berisi daftar tugas produksi yang di-assign dan riwayat pengiriman.

**Fitur:**
- Gradient navbar pink dengan logo Indosat
- Statistik cards dengan gradient pink: Total Tasks Assigned, Tasks In Progress, Completed Shipments
- Section "Tugas Produksi Saya":
  - Tabel production tasks yang di-assign ke vendor ini
  - Kolom: NO, Request Number, Branch, Jenis POSM, QTY, Deadline, Requester, Status, Aksi
  - Production status badge dengan color coding
  - Button aksi: "Lihat Detail" untuk view full request info
  - Pagination dengan navigation
- Section "Riwayat Pengiriman Saya":
  - Tabel vendor_shipments yang dibuat oleh vendor ini
  - Kolom: NO, Request Number, Branch, Resi Pengiriman, Tanggal Kirim, Status, Aksi
  - Display foto resi thumbnail (lightbox on click)
  - GPS screenshot thumbnail dengan preview
  - Button "Lihat Foto" dan "Lihat GPS" dengan modal popup
  - Status tracking: Dikirim, Dalam Perjalanan, Selesai
- Button "Upload Resi Pengiriman" yang mengarah ke form upload
- Responsive table dengan horizontal scroll untuk mobile

**[Gambar 4.14 Dashboard Vendor - Masukkan screenshot di sini]**

---

### 4.3.14 Form Upload Resi Pengiriman

Halaman ini menyediakan form untuk vendor mengupload bukti resi pengiriman beserta informasi pelacakan.

**Fitur:**
- Form dengan sections yang jelas dan gradient pink styling
- **Pilih Request yang Dikirim**:
  - Dropdown yang menampilkan list production tasks yang di-assign ke vendor ini
  - Format: "Branch - Jenis POSM (Requester) - Deadline: DD/MM/YYYY"
  - Hanya menampilkan request dengan status approved dan assigned ke vendor ini
- **Informasi Pengiriman**:
  - Input nomor resi pengiriman (required)
  - Input nama vendor (auto-fill dari user login, editable)
  - Input kontak vendor (phone number dengan validasi)
  - Dropdown jenis item yang dikirim (dari katalog POSM)
  - Input jumlah item yang dikirim (numeric)
  - Textarea alamat pengiriman (pre-fill dari request, editable)
  - Date picker tanggal pengiriman
  - Dropdown status pengiriman (Dikirim, Dalam Perjalanan, Selesai)
- **Upload Bukti**:
  - Upload foto resi (JPEG/PNG, max 5MB) dengan preview thumbnail
  - Upload screenshot GPS lokasi (JPEG/PNG, max 5MB) dengan preview
  - Multiple file upload support
- **Catatan Pengiriman**: Textarea untuk informasi tambahan
- Foreign key relationship: posm_request_id linked ke tabel posm_requests
- Validation frontend dan backend
- Button "Kirim Data Pengiriman" dengan loading state
- Button "Batal" kembali ke dashboard
- Success notification dan redirect setelah upload berhasil

**[Gambar 4.15 Form Upload Resi - Masukkan screenshot di sini]**

---

### 4.3.15 Detail Production Task (Modal Vendor)

Modal untuk melihat detail lengkap production task yang di-assign ke vendor.

**Fitur:**
- Request Number dengan styling prominent
- Grid layout 2 kolom untuk informasi
- Sections: Branch, Requester Info, Purpose, POSM Type, Quantity, Finishing Type, Deadline
- Alamat Pengiriman yang jelas dan lengkap untuk tujuan shipping
- Elemen Wajib yang harus ada dalam produksi
- Display link spreadsheet dan design untuk referensi produksi
- Download attachments untuk file pendukung
- Notes tambahan dari requester
- Production status current state
- Button close untuk tutup modal

**[Gambar 4.16 Detail Production Task Vendor - Masukkan screenshot di sini]**

---

## Role: Admin

### 4.3.16 Dashboard Admin Purchase Order

Halaman ini menampilkan dashboard untuk role Admin yang mengelola Purchase Order (PO) dan PO Items.

**Fitur:**
- Gradient navbar merah-pink dengan logo Indosat
- Statistik cards dengan gradient merah: Total PO, Active PO, PO This Month, Total Items
- Section header "Data Purchase Order" dengan border merah
- Tabel Purchase Orders dengan pagination
- Kolom: NO, Nomor PO, Judul PO, Tanggal PO, RFS Date, Jenis Item, Total Items, Aksi
- Jenis Item display sebagai comma-separated list (Baliho, Poster, Pamflet)
- Button aksi per row:
  - "Lihat Detail" (icon mata) - view PO detail dengan items
  - "Edit" (icon pensil) - edit PO dan items
  - "Hapus" (icon sampah) - delete PO dengan confirmation
- Button "Tambah Purchase Order Baru" di header dengan icon plus
- Search bar untuk filter PO berdasarkan nomor atau judul
- Date range filter untuk tanggal PO
- Export to Excel button untuk laporan
- Pagination dengan info "Showing X to Y of Z entries"
- Responsive table design dengan sticky header

**[Gambar 4.17 Dashboard Admin PO - Masukkan screenshot di sini]**

---

### 4.3.17 Form Create Purchase Order

Halaman ini menyediakan form untuk membuat Purchase Order baru beserta PO Items.

**Fitur:**
- Form dengan gradient merah styling sesuai branding Admin
- **Informasi Purchase Order**:
  - Input Nomor PO (unique, required)
  - Input Judul PO (required)
  - Date picker Tanggal PO
  - Date picker RFS Date (Ready for Service)
  - Checkbox group Jenis Item (Baliho, Poster, Pamflet, Lainnya)
  - Input "Jenis Item Lainnya" (muncul jika checkbox Lainnya dicentang)
- **Daftar Item PO** (Dynamic Form Repeater):
  - Button "Tambah Item" untuk add new item row
  - Setiap item row berisi:
    - Input Nama Item (required)
    - Textarea Deskripsi Item
    - Input Quantity (numeric, required)
    - Input Satuan (pcs, box, unit, dll)
    - Button "Hapus Item" (icon X) untuk remove row
  - Minimum 1 item required
  - Support multiple items dalam satu PO
- Validation:
  - Frontend validation dengan error message
  - Backend validation di controller
  - Unique nomor PO validation
  - Date validation (RFS Date harus >= Tanggal PO)
- Button "Simpan Purchase Order" dengan loading state
- Button "Batal" kembali ke dashboard
- Success notification dan redirect setelah berhasil

**[Gambar 4.18 Form Create Purchase Order - Masukkan screenshot di sini]**

---

### 4.3.18 Detail Purchase Order (Modal Admin)

Modal untuk menampilkan detail lengkap Purchase Order beserta daftar items.

**Fitur:**
- Modal popup dengan overlay
- Header dengan Nomor PO yang prominent
- Grid layout untuk informasi PO:
  - Nomor PO dengan styling bold
  - Judul PO
  - Tanggal PO (format Indonesia: DD Month YYYY)
  - RFS Date (format Indonesia)
  - Jenis Item (comma-separated list dengan label)
- Section "Item PO" dengan tabel:
  - Header: Item, Deskripsi, Quantity, Satuan
  - List semua items dalam PO
  - Alternating row colors untuk readability
  - Total items count di footer
- Button close (X) untuk tutup modal
- Auto-close saat klik di luar modal area
- Responsive design untuk mobile view

**[Gambar 4.19 Detail Purchase Order - Masukkan screenshot di sini]**

---

### 4.3.19 Edit Purchase Order

Halaman untuk mengedit Purchase Order yang sudah ada beserta items-nya.

**Fitur:**
- Form pre-filled dengan data PO existing
- Sama seperti form create namun dengan data loaded
- **Edit Informasi PO**: Semua fields dapat diubah kecuali Nomor PO (readonly)
- **Edit Items PO**:
  - Display existing items dengan data pre-filled
  - Button "Tambah Item" untuk add new items
  - Button "Hapus Item" untuk remove items (dengan confirmation)
  - Update quantity, deskripsi, satuan existing items
- Validation sama seperti create
- Track changes untuk audit trail
- Button "Update Purchase Order" dengan loading state
- Button "Batal" kembali tanpa save
- Confirmation dialog jika ada unsaved changes saat klik Batal
- Success notification dan redirect setelah update berhasil

**[Gambar 4.20 Edit Purchase Order - Masukkan screenshot di sini]**

---

### 4.3.20 Delete Purchase Order

Fitur untuk menghapus Purchase Order beserta semua items-nya (cascade delete).

**Fitur:**
- Icon trash button berwarna merah pada kolom aksi
- Confirmation dialog 2-step:
  - Step 1: "Apakah Anda yakin ingin menghapus PO ini?"
  - Step 2: "Data PO dan semua items akan terhapus permanen. Lanjutkan?"
- Display nomor PO dan jumlah items yang akan dihapus di confirmation
- Cascade delete: menghapus PO dan semua PO Items terkait
- AJAX request untuk delete operation
- Success message: "Purchase Order berhasil dihapus"
- Error handling jika delete gagal (foreign key constraint, dll)
- Auto-refresh tabel setelah delete berhasil
- Soft delete option untuk audit trail (optional)
- Log activity untuk tracking siapa dan kapan menghapus

**[Gambar 4.21 Delete Purchase Order - Masukkan screenshot di sini]**

---

### 4.3.21 Export Purchase Order to Excel

Halaman atau fitur untuk mengekspor data Purchase Order menjadi file Excel untuk keperluan pelaporan dan dokumentasi.

**Fitur:**
- Button "Export to Excel" dengan icon download di dashboard header
- Modal filter sebelum export:
  - Date range picker (Dari Tanggal - Sampai Tanggal)
  - Checkbox pilih jenis item yang mau diexport
  - Checkbox "Include Items" untuk export dengan detail items atau summary saja
  - Radio button format: Excel (.xlsx) atau CSV
- Export includes:
  - Sheet 1: Purchase Order Summary (NO, Nomor PO, Judul PO, Tanggal PO, RFS Date, Jenis Item, Total Items)
  - Sheet 2 (optional): PO Items Detail (Nomor PO, Nama Item, Deskripsi, Quantity, Satuan)
  - Auto-width columns
  - Header styling dengan background color dan bold text
  - Filter applied info di header
  - Generated date timestamp
- Download trigger setelah file ready
- Filename format: "PO_Export_YYYYMMDD_HHMMSS.xlsx"
- Loading indicator saat generate file
- Error handling jika export gagal
- Limit maksimal rows untuk performa (misal: 10,000 records)

**[Gambar 4.22 Export Purchase Order - Masukkan screenshot di sini]**

---

## Role: Sofie

### 4.3.22 Dashboard Sofie (View Purchase Orders)

Halaman dashboard untuk role Sofie yang dapat melihat data Purchase Order dalam mode read-only.

**Fitur:**
- Gradient navbar ungu-pink dengan logo Indosat (berbeda dari Admin untuk distinguishing)
- Statistik cards dengan gradient ungu: Total PO, Recent PO, Upcoming RFS, Total Items
- Section "Data Purchase Order" dengan header border ungu
- Tabel Purchase Orders dengan pagination (sama seperti Admin)
- Kolom: NO, Nomor PO, Judul PO, Tanggal PO, RFS Date, Jenis Item, Total Items, Aksi
- Button aksi per row: **hanya "Lihat Detail"** (no Edit, no Delete)
- Search bar dan filter date range untuk browse PO
- Export to Excel button (read-only export)
- Sorting columns by click header
- Pagination dengan navigation arrows dan page numbers
- Responsive table design
- No create/edit/delete permissions - pure view access

**[Gambar 4.23 Dashboard Sofie - Masukkan screenshot di sini]**

---

### 4.3.23 Detail Purchase Order Sofie (Read-Only)

Modal untuk Sofie melihat detail Purchase Order dalam mode read-only (sama seperti Admin detail modal namun tanpa edit button).

**Fitur:**
- Sama seperti modal detail Admin (Gambar 4.19)
- Informasi lengkap PO dan Items
- **Perbedaan**: Tidak ada button "Edit" atau "Hapus"
- Button "Close" untuk tutup modal
- Optional: Button "Print" untuk print detail PO
- Optional: Button "Export This PO" untuk export single PO to PDF

**[Gambar 4.24 Detail Purchase Order Sofie - Masukkan screenshot di sini]**

---

## Fitur Global / Shared Components

### 4.3.24 Navbar dengan Role-Based Menu

Navbar yang muncul di semua halaman dengan menu yang berbeda berdasarkan role user.

**Fitur:**
- Gradient background sesuai role (Pink: Markom/Designer, Pink: Vendor, Red: Admin, Purple: Sofie)
- Logo Indosat di kiri
- Judul: "Dashboard Indosat - [Nama Role]"
- User info di kanan: Nama, Email, Role Display Name
- Logout button dengan icon sign-out
- Responsive: Collapse to hamburger menu di mobile
- Active state untuk menu item yang sedang dibuka

### 4.3.25 Pagination Component

Component pagination yang reusable untuk semua tabel dengan navigasi halaman.

**Fitur:**
- Previous button (disabled di halaman 1)
- Page numbers (1, 2, 3, ...) dengan current page highlighted
- Next button (disabled di last page)
- Display "Showing X to Y of Z entries"
- Jump to page input (optional)
- Items per page dropdown (10, 25, 50, 100)

### 4.3.26 Toast Notification System

System notifikasi toast untuk feedback operasi (success, error, info, warning).

**Fitur:**
- Toast muncul di top-right corner
- Auto-dismiss setelah 5 detik
- Manual close button (X)
- Icon sesuai type (checkmark: success, X: error, info: info, warning: warning)
- Color coding: hijau (success), merah (error), biru (info), kuning (warning)
- Stacking untuk multiple notifications
- Smooth animation slide-in dan fade-out

### 4.3.27 Loading Spinner / Skeleton

Loading indicator saat fetch data atau submit form.

**Fitur:**
- Spinner icon dengan rotation animation
- Overlay background gelap untuk blocking interaction
- Text "Memuat data..." atau "Sedang memproses..."
- Skeleton loader untuk tabel (shimmer effect pada rows)
- Button loading state dengan spinner di dalam button

### 4.3.28 Confirmation Dialog Modal

Modal konfirmasi untuk operasi penting (delete, approve, reject).

**Fitur:**
- Overlay background semi-transparent
- Dialog box centered dengan shadow
- Icon sesuai action (trash: delete, check: approve, X: reject)
- Judul action
- Message body dengan detail operasi
- Button "Ya, Lanjutkan" dan "Batal"
- Keyboard shortcut: Enter (confirm), Esc (cancel)
- Focus trap di dalam modal

---

## Kesimpulan Implementasi Antarmuka

Implementasi antarmuka pengguna sistem Dashboard Manajemen POSM/Matpro Indosat telah dirancang dengan mempertimbangkan:

1. **User Experience (UX)**: Interface yang intuitif, workflow yang jelas, dan feedback yang informatif untuk setiap aksi user.

2. **Role-Based Access Control**: Setiap role memiliki interface dan fitur yang sesuai dengan tanggung jawab mereka tanpa akses ke fitur yang tidak relevan.

3. **Responsive Design**: Semua halaman responsive dan dapat diakses dari berbagai device (desktop, tablet, mobile) dengan layout yang adaptif.

4. **Consistency**: Design pattern yang konsisten di seluruh aplikasi dengan gradient color scheme yang sesuai role, typography yang jelas, dan spacing yang teratur.

5. **Performance**: Penggunaan AJAX untuk operasi tanpa reload, lazy loading untuk gambar, pagination untuk data besar, dan optimasi query database.

6. **Accessibility**: Semantic HTML, keyboard navigation support, screen reader friendly, dan color contrast yang memenuhi standar WCAG.

7. **Security**: CSRF protection, XSS prevention, SQL injection protection melalui Eloquent ORM, file upload validation, dan secure session management.

Implementasi ini menghasilkan sistem yang user-friendly, secure, scalable, dan maintainable untuk mengelola permintaan POSM/Matpro di lingkungan Indosat dengan workflow yang kompleks melibatkan multiple roles dan approval stages.

---

**[END OF CHAPTER]**

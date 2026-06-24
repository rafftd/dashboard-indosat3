IMPLEMENTASI SISTEM 
Implementasi Dari Perancangan Sistem Desain 
Uraian implementasi dari sistem manajemen surat masuk, agenda, dan disposisi surat yang telah dirancang pada bab sebelumnya. Implementasi dibagi ke dalam beberapa komponen utama, meliputi implementasi arsitektur sistem desain, struktur organisasi kode sumber, dan implementasi antarmuka pengguna. 




Sistem manajemen surat masuk, agenda, dan disposisi dibangun menggunakan pola arsitektur MVC (Model-View-Controller) untuk memastikan separasi yang jelas antara lapisan data, presentasi, dan logika aplikasi. Arsitektur ini dipilih karena kemampuannya dalam menyediakan struktur yang terorganisir dan mudah dipelihara untuk aplikasi dengan kompleksitas tinggi. 
Model berfungsi sebagai lapisan data yang mengelola seluruh entitas dalam sistem, termasuk pengelolaan data surat masuk, agenda kegiatan, disposisi surat, dan manajemen pengguna. Lapisan ini bertanggung jawab atas validasi data, relasi antar entitas, dan komunikasi dengan database. 
View berperan sebagai lapisan presentasi yang menampilkan informasi kepada pengguna melalui antarmuka yang interaktif dan responsif. Komponen ini mencakup formulir input surat masuk, dashboard agenda, interface disposisi surat, serta berbagai laporan dan visualisasi data. 
Controller berfungsi sebagai orchestrator yang mengatur alur komunikasi antara Model dan View. Lapisan ini menangani logika bisnis aplikasi, memproses request dari pengguna, dan menentukan respons yang tepat berdasarkan aturan bisnis yang berlaku. 
Secara umum, alur kerja implementasi sistem desain dimulai dari View di sisi pengguna. Ketika pengguna melakukan aksi terhadap aplikasi, seperti menambahkan data surat, memperbarui data surat, atau mengelola spare nomor surat, View akan mengirimkan request melalui routing ke fungsi yang sesuai di controller backend. Controller akan memproses request tersebut berdasarkan logika bisnis yang telah ditentukan, termasuk berinteraksi dengan Model untuk mengambil atau memanipulasi data. Model bertugas berkomunikasi dengan database, mengambil data surat, menyimpan data baru, atau melakukan operasi lain sesuai kebutuhan. Hasil yang diperoleh dari Model akan dikembalikan ke Controller, yang kemudian akan mengarahkan data tersebut ke View yang sesuai. View menerima data tersebut dan menampilkannya kepada pengguna dalam bentuk antarmuka yang telah dirancang. Pendekatan ini memudahkan pengembangan fitur tambahan di masa depan, seperti ekspor data serta memungkinkan integrasi lebih lanjut dengan sistem lain jika diperlukan. 
Implementasi sistem menggunakan Node.js dengan framework Express.js untuk pengembangan backend, sedangkan frontend dikembangkan menggunakan Next.js. Pemilihan teknologi ini didasarkan pada kebutuhan pengembangan aplikasi web modern yang memerlukan performa tinggi dan skalabilitas yang baik. Alur kerja implementasi dimulai ketika pengguna berinteraksi dengan View melalui browser. Setiap aksi pengguna, seperti registrasi surat masuk baru, penjadwalan agenda, atau pembuatan disposisi, akan memicu pengiriman HTTP request ke endpoint yang sesuai. 
Controller menerima request tersebut dan melakukan validasi input, otorisasi pengguna, serta menjalankan logika bisnis yang diperlukan. Proses ini melibatkan interaksi dengan Model untuk mengambil, memvalidasi, atau memanipulasi data sesuai dengan operasi yang diminta. Model berkomunikasi dengan database untuk menjalankan operasi CRUD (Create, Read, Update, Delete) dan mengembalikan hasil ke Controller. Controller kemudian memformat respons yang sesuai dan mengirimkannya kembali ke View untuk ditampilkan kepada pengguna. 
Pendekatan arsitektur ini memungkinkan pengembangan fitur tambahan secara modular, seperti integrasi dengan sistem notifikasi, ekspor data ke berbagai format, dan integrasi dengan sistem manajemen dokumen eksternal. 
Struktur Kerangka Kode Sumber 
Kode sumber aplikasi diorganisir dalam dua bagian utama yaitu aplikasi frontend dan aplikasi backend, masing-masing dengan struktur direktori yang terpisah namun terintegrasi. Semuanya dirancang modular untuk mendukung pengembangan skalabel dengan Next.js.  
 
Gambar 5. 1 Struktur Kerangka Kode 
Struktur direktori frontend dirancang untuk mendukung pengembangan aplikasi web modern berbasis Next.js dengan pendekatan modular dan scalable. Setiap folder memiliki peran spesifik dalam mengatur tampilan, logika bisnis, serta interaksi dengan backend. Dengan pembagian ini, tim pengembang dapat dengan mudah melakukan pemeliharaan, pengujian, dan pengembangan fitur baru secara terstruktur dan efisien. Berikut penjelasan direktori frontrend pada src: 
app: Mengandung seluruh halaman aplikasi yang mengikuti konvensi file-based routing Next.js. Struktur direktori ini secara langsung mempengaruhi URL routing aplikasi. 
components: Menyimpan komponen UI yang dapat digunakan kembali (reusable components). Setiap komponen dirancang secara modular untuk memudahkan maintenance dan konsistensi tampilan. 
config: Berisi konfigurasi aplikasi seperti pengaturan navigasi, konstanta aplikasi, dan konfigurasi environment. 
hooks: Mengandung custom React hooks yang mengelola state dan logika bisnis di sisi frontend, termasuk hooks untuk manajemen surat masuk, agenda, dan disposisi. 
scripts: Menyimpan script utilitas untuk development dan debugging. 
services: Berisi fungsi-fungsi untuk komunikasi dengan backend API, termasuk service untuk operasi CRUD surat masuk, manajemen agenda, dan pemrosesan disposisi. 
styles: Mengandung definisi tema, variabel CSS, dan konfigurasi styling global aplikasi. 
types: Menyimpan definisi TypeScript interfaces dan types yang digunakan di seluruh aplikasi untuk memastikan type safety. 
utils: Berisi fungsi-fungsi utilitas yang sering digunakan, seperti formatter tanggal, validasi input, dan helper functions. 
Pada struktur direktori backend disusun untuk memfasilitasi pengembangan layanan API berbasis Node.js dan Express secara terorganisir dan maintainable. Setiap bagian memiliki tanggung jawab tersendiri mulai dari konfigurasi, pengelolaan database, middleware, hingga routing dan logika bisnis. Pembagian ini bertujuan untuk memastikan skalabilitas sistem, keamanan aplikasi, serta kemudahan kolaborasi tim dalam pengembangan sistem backend yang robust. Berikut penjelasan direktori backend: 
server.js: File entry point aplikasi backend yang mengkonfigurasi Express server, middleware, dan routing utama. 
config: Mengandung konfigurasi aplikasi, koneksi database, konfigurasi JWT, dan pengaturan environment. 
controllers: Menyimpan controller classes yang menangani logic bisnis untuk setiap entitas (surat masuk, agenda, disposisi, dan pengguna). 
data: Berisi data seed dan fixtures yang digunakan untuk inisialisasi database. 
middlewares: Mengandung middleware functions untuk authentication, authorization, validation, error handling, dan logging. 
models: Menyimpan definisi model database menggunakan ORM, termasuk schema, relasi, dan business rules untuk setiap entitas. 
routes: Berisi definisi endpoint API dengan HTTP methods yang sesuai, serta mapping ke controller dan middleware yang diperlukan. 
seeders: Mengandung script untuk populate database dengan data initial yang diperlukan. 
uploads: Direktori penyimpanan file attachment surat yang diupload oleh pengguna. 
utils: Menyimpan utility functions, file handlers, date formatters, encryption utilities, dan helper lainnya. 
Implementasi Antarmuka Pengguna 
Berikut adalah implementasi antarmuka pengguna sistem. Sistem dirancang untuk mengelola dokumen surat masuk, agenda kegiatan, dan disposisi secara terintegrasi. Berikut implementasi sistem informasi managemen surat. 
Login Sinorat 
Halaman ini berfungsi untuk autentikasi pengguna agar dapat mengakses sistem Sinorat dengan aman. 
 
Create Surat Masuk 
Halaman ini memuat form input yang digunakan untuk memasukkan data surat masuk baru ke sistem. 
 
Read List Surat Masuk  
Halaman ini menampilkan daftar semua surat masuk yang telah tersimpan dalam database secara terorganisir. 
 
Read Surat Masuk 
Halaman ini menampilkan detail lengkap dari surat masuk yang dipilih beserta informasi terkait. 
 
Update Surat Masuk 
Halaman ini menyediakan form untuk melakukan pembaruan atau perubahan data pada surat masuk yang sudah ada. 
Delete Surat Masuk 
Fitur ini memungkinkan pengguna untuk menghapus data surat masuk yang tidak diperlukan lagi sistem. 
 
Ekspor Surat Masuk 
Halaman ini berfungsi untuk mengekspor data surat masuk menjadi file Excel untuk keperluan pelaporan dan dokumentasi. 
 
Create Agenda 
Halaman ini menyediakan form untuk membuat agenda kegiatan baru yang terkait dengan surat masuk. 
 
Read List Agenda 
Halaman ini menampilkan daftar semua agenda kegiatan yang telah dibuat dalam sistem. 
Read Detail Agenda 
Halaman ini menampilkan informasi detail dari agenda kegiatan yang dipilih secara lengkap. 
 
Delete Agenda 
Fitur ini memungkinkan pengguna untuk menghapus agenda kegiatan yang sudah tidak relevan atau dibatalkan. 
Create Disposisi 
Halaman ini menyediakan form untuk membuat disposisi atau instruksi tindak lanjut terhadap surat masuk. 
 
Ekspor Disposisi 
Halaman ini berfungsi untuk mengekspor data disposisi menjadi file Excel untuk keperluan dokumentasi dan pelaporan. 
 

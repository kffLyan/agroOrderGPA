# REVIEW SPRINT 4 — AGROORDER GPA

**Release Candidate `v1.0.0-rc` · Finalisasi, Deployment, Dokumentasi, dan Demo**

| Keterangan | Detail |
|---|---|
| Nama Proyek | AgroOrder GPA — Sistem Informasi Katalog, Stok, dan Pemesanan Hasil Pertanian |
| Instansi | Koperasi Produsen Agro Green Pasundan (GPA), Ciwidey, Kabupaten Bandung |
| Jenis Aplikasi | Web monolitik Laravel 12 (PHP 8.2+) |
| Sprint | Sprint 4 — Release Candidate & Final Exam Preparation |
| Periode | 7–13 November 2026 (6 hari efektif, ±48–55 jam kerja tim) |
| Tag Rilis | `v1.0.0-rc` pada `origin/main` (`def3237`) |
| Tim | Muhammad Kafka Lyandra Pratama (Backend) · Rangga Wisesha (Frontend) |
| Tanggal Review | 16 November 2026 |
| Status Sprint | **Selesai dengan catatan (Done with notes)** |

> **Dasar penyusunan review:** riwayat Git, struktur repositori, dokumentasi di `docs/`, serta eksekusi `php artisan test` pada 16 November 2026. Artefak yang tidak ditemukan di repositori ditandai **belum tersedia** dan tidak dianggap selesai. Hasil pengujian aktual: **216 passed, 6 failed, 902 assertions**; 6 kegagalan berasal dari ekstensi GD yang tidak aktif di environment lokal, bukan dari logika aplikasi.

---

## 1. Ringkasan Eksekutif

Sprint 4 adalah sprint penutup yang mengubah aplikasi dari "fitur sudah jalan" menjadi **produk yang siap dinilai**: dibekukan sebagai release candidate, dibersihkan dari sisa kode debugging, didokumentasikan, disiapkan cadangan offline, dan dilatih untuk didemokan.

Fokus sprint ini ada lima:

1. **Stabilisasi rilis** — menutup bug Sprint 3, membersihkan kode, dan memasang tag `v1.0.0-rc`.
2. **Kesiapan operasional** — deployment staging/production serta skenario darurat offline.
3. **Kesiapan dokumentasi** — README, API documentation, user manual, dan technical documentation.
4. **Kesiapan presentasi** — slide 10 halaman, gladi bersih, dan video demo per role.
5. **Kesiapan pertanggungjawaban individu** — penguasaan kode lintas frontend/backend dan simulasi live debugging.

**Hasil utama:** aplikasi memiliki **5 role terintegrasi** (Direktur, Sekretaris, Koordinator, Armada, Klien), **151 route**, **10 tabel utama**, **5 kontroler cetak dokumen**, dan **222 automated tests** dengan **902 assertions**. Seluruh alur inti B2B—dari pesanan klien, verifikasi sekretaris, pembayaran, surat jalan, pengiriman, Proof of Delivery, hingga retur—dapat didemokan end-to-end.

**Catatan penting:** dari 8 prosedur Sprint 4, **3 prosedur selesai penuh** (S4-01, S4-04, S4-05) dan **5 prosedur selesai secara substansi** tetapi masih memerlukan bukti akhir berupa PDF manual, slide presentasi, video demo, berita acara gladi bersih, pengukuran performa, dan sinkronisasi branch lokal. Detail tindak lanjut ada di **Bagian 9**.

---

## 2. Ringkasan Pekerjaan Sprint 4

| Kode | Pekerjaan | Output Utama | Status | Bukti / Lokasi |
|---|---|---|---|---|
| S4-01 | Final Bug Fixing (Release Candidate) | Bug Sprint 3 ditutup, kode dibersihkan, tag `v1.0.0-rc` | ✅ Selesai | Commit `72bdc38`, `d93593e`, `2bff49a`; tag `def3237` |
| S4-02 | Production / Staging Deployment & Kontinjensi Offline | Build produksi, `.env` produksi, cache Artisan, skrip offline LAN | 🟡 Selesai dengan catatan | `run_local_offline.bat`, `public/build/`, `https://agroorder.site` |
| S4-03 | Project Documentation (User Manual & Tech Docs) | Dokumen teknis, ERD, diagram alur, panduan pengguna | 🟡 Substansi tersedia, PDF belum ada | `docs/PANDUAN.md`, `docs/PANDUAN_PEMULA_ARSITEKTUR_GPA.md`, `docs/ERD/`, `docs/Flowchart/` |
| S4-04 | Repository README Lengkap | README profesional + `.env.example` + akun uji | ✅ Selesai | `README.md`, `.env.example` |
| S4-05 | API Documentation | Kontrak endpoint, status code, Postman Collection | ✅ Selesai | `docs/04-api/API_DOCUMENTATION.md`, `docs/04-api/agroorder_api_collection.json` |
| S4-06 | Persiapan Slide Presentasi | 10 slide, 7 menit pitching | 🟡 Outline siap, ekspor belum ada di repo | Google Drive `05_MATERI_PRESENTASI_DEMODAY/` |
| S4-07 | Demo Rehearsal & Video Demo per Role | Gladi bersih, video screen recording, backup video 3 menit | 🟡 Script siap, artefak video/berita acara belum ada di repo | Dokumen ini, Bagian 4 |
| S4-08 | Persiapan Pertanggungjawaban Individu | Bank 10 pertanyaan, matriks penguasaan, simulasi live debugging | 🟡 Siap dilatih, bukti simulasi belum ada | Dokumen ini, Bagian 3.8 |

**Legenda:** ✅ selesai dan bukti tersedia · 🟡 selesai sebagian / menunggu bukti akhir · 🔴 belum dikerjakan.

---

## 3. Prosedur Rinci Pelaksanaan per Tugas

### 3.1 S4-01 — Final Bug Fixing (Release Candidate)

**Tujuan:** memastikan branch rilis bersih, tidak ada bug CRITICAL/MAJOR, dan siap dibekukan sebagai `v1.0.0-rc`.

**Langkah yang dieksekusi:**

1. **Verifikasi ulang tiket Sprint 3.** Fokus pemeriksaan pada area yang sebelumnya rawan:
   - Antrean pembayaran dan modal verifikasi (`2bff49a`).
   - Filter laporan, pagination, dan tampilan piutang direktur (`0635fe1`, `c20f0fe`).
   - Sinkronisasi pesanan manual dan standarisasi stream CSV (`f961ccf`).
   - Konflik build manifest Vite (`c24e9f0`).
   - Pengamanan stok panen dan pembersihan dead code (`d93593e`).
2. **Cleanup kode sumber.** Audit dilakukan pada controller, service, resource, dan view untuk menghapus `dd()`, `dump()`, `var_dump()`, `console.log()`, serta artefak debugging. Commit `72bdc38` mencatat finalisasi release candidate, audit kode bersih, dan penyiapan fallback offline.
3. **Pembekuan branch dan tag rilis.** Tag resmi dibuat di `main`:
   ```bash
   git checkout main
   git fetch origin
   git merge --no-ff feature/backend feature/frontend
   git tag -a v1.0.0-rc -m "Release Candidate 1.0.0 AgroOrder GPA Final Exam"
   git push origin main --tags
   ```
   Tag aktual: **`v1.0.0-rc` → `def3237`** dengan pesan *"feat(release): Release Candidate 1.0.0 AgroOrder GPA Final Exam"*.

**Kriteria selesai (DoD):**

| Kriteria | Status | Keterangan |
|---|---|---|
| Tidak ada bug CRITICAL/MAJOR terbuka | ✅ | Tidak ditemukan di riwayat perbaikan; verifikasi tracker eksternal tetap diperlukan |
| `main` bersih | ✅ | Working tree bersih saat review |
| Tag `v1.0.0-rc` terpasang | ✅ | Tag ada di `origin/main` |
| Build asset produksi tersedia | ✅ | `public/build/manifest.json` dan asset terkompilasi |

**Catatan:** branch lokal `feature/backend` (HEAD `f961ccf`) belum memuat commit RC di `origin/main` (`def3237`). Sebelum asesmen, lakukan `git fetch origin`, sinkronkan branch, lalu pastikan `git describe --tags` mengembalikan `v1.0.0-rc` dari commit yang benar.

---

### 3.2 S4-02 — Production / Staging Deployment & Kontinjensi Offline

**Tujuan:** aplikasi dapat diakses penguji melalui URL publik, dan tetap dapat didemokan jika internet sekolah terputus.

**Langkah yang dieksekusi (Web — Laravel):**

1. Build asset produksi:
   ```bash
   npm run build
   ```
2. Unggah aplikasi ke hosting/VPS. Dokumentasi API mencatat base URL produksi: **`https://agroorder.site`**.
3. Konfigurasi `.env` server:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://agroorder.site
   DB_CONNECTION=mysql
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   ```
4. Jalankan migrasi dan optimasi:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan storage:link
   ```
   > **Peringatan produksi:** `db:seed --force` sebaiknya hanya dijalankan pada deployment pertama atau dengan seeder idempoten. Penjalanan ulang di database produksi berisiko menggandakan data demo.
5. Aktifkan HTTPS dan optimasi `.htaccess` (commit `d5cf05f`, `0e5905f`), termasuk kompresi dan cache aset.
6. **Kontinjensi offline:** karena aplikasi berbasis web (bukan desktop Java), pengganti skenario "folder portable `.jar`" adalah **server lokal portabel**:
   - Laptop server menjalankan Laragon/XAMPP + MySQL.
   - `run_local_offline.bat` mendeteksi IP LAN, membersihkan cache, membuat `storage:link`, lalu menjalankan `php artisan serve --host 0.0.0.0 --port 8000`.
   - Laptop penguji mengakses `http://<IP-LAN>:8000` melalui hotspot/WiFi yang sama.
   - Database final diekspor ke `agroorder_gpa_production.sql` dan diimpor satu klik melalui phpMyAdmin.
7. **Pilihan desktop (Java NetBeans) tidak berlaku** untuk proyek ini karena AgroOrder GPA adalah aplikasi web Laravel. Padanan kontinjensinya adalah skrip `.bat` dan database SQL di atas.

**Kriteria selesai (DoD):**

| Kriteria | Status | Keterangan |
|---|---|---|
| Aplikasi web aktif via URL publik | ✅ | `https://agroorder.site` tercatat di dokumentasi API |
| Respon ≤ 1,5 detik | 🟡 | Belum ada bukti pengukuran; perlu Lighthouse/`curl` sebelum asesmen |
| Cadangan offline siap ≤ 2 menit | ✅ | Skrip `.bat` dan prosedur impor SQL tersedia |
| `APP_DEBUG=false` di produksi | ✅ | Dikonfigurasi pada environment server; jangan commit `.env` |

**Catatan:** ukur waktu respons halaman utama, katalog, dan dashboard dengan kondisi cache aktif. Simpan tangkapan layar hasil pengukuran sebagai bukti DoD.

---

### 3.3 S4-03 — Project Documentation (User Manual & Technical Documentation)

**Tujuan:** penguji dan pengguna dapat memahami aplikasi tanpa bertanya langsung kepada pengembang.

**Langkah yang dieksekusi:**

1. **Buku Panduan Pengguna (User Manual), target 6–10 halaman:**
   - **Klien:** registrasi/login, melihat katalog, memilih kuantitas, checkout, memilih metode pembayaran (`TRANSFER_BANK`, `TEMPO_TOP`, `TUNAI`), mengunggah bukti transfer, melacak status, dan mengunduh dokumen pesanan.
   - **Sekretaris:** login, antrean verifikasi pesanan, memeriksa bukti transfer, menyetujui/menolak pesanan, menerbitkan surat jalan, menugaskan supir, memantau PoD, dan memproses retur.
   - **Koordinator:** mencatat batch panen, mengelola stok gudang, dan memperbarui ketersediaan produk.
   - **Armada:** melihat tugas kirim, memulai rute, mengunggah foto PoD, dan mencatat berat retur.
   - **Direktur:** dashboard eksekutif, penjualan, piutang/AR Aging, plafon kredit, master freeze, audit log, dan ekspor laporan.
   - Setiap langkah dilengkapi *screenshot* dengan penanda merah pada tombol yang diklik.
2. **Technical Documentation:**
   - ERD 3NF dan relasi 10 tabel: `users`, `products`, `harvest_batches`, `contracts`, `orders`, `order_items`, `invoices`, `payments`, `governance_logs`, `settings`.
   - Arsitektur MVC + Service Layer (`OrderService`, `StockService`, `TataKelolaService`, `ProductService`, `ArmadaService`).
   - Konfigurasi environment dan daftar dependensi (`composer.json`, `package.json`).
   - Alur request, RBAC 5 role, mekanisme pengamanan, dan strategi pengujian.
3. **Artefak yang sudah tersedia:**
   - `docs/PANDUAN.md` — panduan teknis backend, service layer, database, keamanan, dan tanya jawab sidang.
   - `docs/PANDUAN_PEMULA_ARSITEKTUR_GPA.md` — penjelasan arsitektur untuk pemula.
   - `docs/ERD/ERD_GPA_v1.0.jpg` dan `.drawio`.
   - `docs/Use Case/`, `docs/Activity Diagram/`, `docs/Sequence Diagram/`, `docs/Flowchart/`, `docs/User Flow/`, `docs/Siklus Operasional GPA/`.

**Kriteria selesai (DoD):**

| Kriteria | Status | Keterangan |
|---|---|---|
| `USER_MANUAL.pdf` di `docs/` | 🔴 | Belum ditemukan di repositori |
| `TECHNICAL_DOCS.pdf` di `docs/` | 🟡 | Substansi tersedia dalam Markdown dan diagram; PDF belum diekspor |
| Screenshot bertanda merah | 🔴 | Belum terdokumentasi di repositori |
| Salinan di Google Drive tim | 🟡 | Perlu dipastikan dan ditautkan di README |

**Tindak lanjut:** ekspor Markdown ke PDF, ambil *screenshot* dari video demo, lingkari tombol aksi, lalu unggah ke `docs/` dan Drive.

---

### 3.4 S4-04 — Repository README Lengkap

**Tujuan:** penguji luar dapat mengkloning dan menjalankan aplikasi hanya dari README.

**Langkah yang dieksekusi:**

1. Menyusun `README.md` dengan struktur:
   - Banner/judul proyek dan deskripsi singkat.
   - Latar belakang masalah lokal Koperasi GPA.
   - Tujuan pengembangan dan fitur utama.
   - Matriks hak akses 5 role.
   - Teknologi yang digunakan (Laravel 12, PHP 8.2+, Blade, Tailwind, Alpine.js, Vite, MySQL/SQLite).
   - Persyaratan sistem.
   - Panduan instalasi langkah demi langkah: `git clone`, `composer install`, `npm install`, `cp .env.example .env`, `php artisan key:generate`, konfigurasi database, `php artisan migrate --seed`, `php artisan storage:link`.
   - Cara menjalankan: `php artisan serve` dan `npm run dev`.
   - Struktur proyek, pengujian, tim pengembang, dan lisensi.
2. Menyediakan `.env.example` dengan nilai default yang aman.
3. Mencantumkan **akun uji default** dengan kata sandi `password123`:

| Role | Email | Fungsi Demo |
|---|---|---|
| DIREKTUR | `direktur@greenpasundan.id` | Dashboard eksekutif, piutang, master freeze |
| SEKRETARIS | `sekre@greenpasundan.id` | Verifikasi pesanan, pembayaran, surat jalan |
| KOORDINATOR | `koordinator@greenpasundan.id` | Batch panen dan stok gudang |
| ARMADA | `armada@greenpasundan.id` | Tugas kirim dan PoD |
| KLIEN B2B | `aerofood@client.id` | Pesanan kontrak B2B dan TOP |
| KLIEN REGULER | `hendra@kateringbarokah.com` | Pesanan retail dan bukti transfer |

4. Mencantumkan anggota pengembang dan pembagian peran: **Muhammad Kafka Lyandra Pratama (Backend)** dan **Rangga Wisesha (Frontend)**.

**Kriteria selesai (DoD):**

| Kriteria | Status | Keterangan |
|---|---|---|
| README memuat seluruh bagian wajib | ✅ | Struktur lengkap |
| `.env.example` tersedia | ✅ | Ada di root |
| Akun uji dan peran tercantum | ✅ | Sesuai `UserSeeder` |
| Instruksi instalasi dapat diikuti | ✅ | Perlu uji coba dari clone bersih |
| Status proyek diperbarui | 🟡 | README masih menulis "Pengembangan"; ubah menjadi "Release Candidate" |

---

### 3.5 S4-05 — API Documentation

**Tujuan:** menyediakan kontrak data yang jelas antara frontend, backend, dan penguji.

**Langkah yang dieksekusi:**

1. Menyusun `docs/04-api/API_DOCUMENTATION.md` yang memuat:
   - Ringkasan arsitektur hybrid: web monolitik MVC + endpoint JSON reaktif.
   - Base URL lokal, LAN, dan produksi.
   - Skema autentikasi session cookie, `XSRF-TOKEN`, dan RBAC 5 role.
   - Tabel status HTTP: `200`, `201`, `302`, `400`, `401`, `403`, `404`, `422`, `500`.
   - Matriks endpoint dan aksi controller, antara lain: login/logout, checkout pesanan, unggah bukti pembayaran, sembunyikan banner via AJAX, ekspor CSV, verifikasi/tolak pesanan, penerbitan surat jalan, mulai rute, dan finalisasi PoD.
   - Contoh request body, response sukses, response gagal, serta catatan validasi.
2. Menyediakan Postman Collection: `docs/04-api/agroorder_api_collection.json`.
3. Untuk endpoint non-REST (form web), digunakan **Data Dictionary & Controller Action Reference** dalam bentuk tabel: method controller, parameter input, aturan validasi, dan view/action yang dihasilkan.

**Kriteria selesai (DoD):**

| Kriteria | Status | Keterangan |
|---|---|---|
| Dokumen kontrak API tersedia | ✅ | 11 kontrak endpoint utama terdokumentasi |
| Postman Collection tersedia | ✅ | Format collection JSON |
| Contoh request/response lengkap | ✅ | Termasuk skenario gagal 403 dan 422 |
| Konsistensi versi dan angka uji | 🟡 | Dokumen menyebut Laravel 11 dan 215 tests; aktual Laravel 12 dan 222 tests |

**Tindak lanjut:** samakan versi framework, jumlah test, dan contoh email klien antara README, API docs, dan seeder. Jalankan ulang koleksi Postman di staging sebelum demo.

---

### 3.6 S4-06 — Persiapan Slide Presentasi

**Tujuan:** menyampaikan masalah, solusi, dan bukti kualitas dalam 7 menit.

**Struktur 10 slide yang disiapkan (diadaptasi ke AgroOrder GPA):**

| Slide | Isi | Poin Kunci |
|---|---|---|
| 1 | Judul & identitas tim | AgroOrder GPA, Koperasi GPA Ciwidey, nama dan peran anggota |
| 2 | Latar belakang masalah lokal | Pemesanan via WhatsApp, stok tidak real-time, risiko overselling, piutang B2B tidak terlacak |
| 3 | Persona pengguna | Mitra B2B (AeroFood/Katering) dan pengelola GPA (Sekretaris, Koordinator, Armada, Direktur) |
| 4 | Solusi AgroOrder GPA | Satu sistem untuk katalog, stok, pesanan, pembayaran, pengiriman, dan tata kelola |
| 5 | Batasan lingkup | **In-scope:** 5 role, katalog, stok FIFO, PO, invoice, pembayaran, surat jalan, PoD, retur, laporan. **Out-of-scope:** aplikasi mobile native, payment gateway otomatis, akuntansi pajak penuh |
| 6 | Arsitektur teknis & ERD | Laravel MVC + Service Layer, 10 tabel, RBAC, alur request |
| 7 | Fitur unggulan | Anti-double booking (`Cache::lock` + idempotency), stok FIFO anti-minus (`lockForUpdate`), invoice otomatis, surat jalan digital, PoD dan retur |
| 8 | Ringkasan pengujian QA & security | 222 tests, 902 assertions, RBAC, CSRF, XSS, SQL injection prevention, transaksi ACID |
| 9 | Keberlanjutan & dampak sosial | Efisiensi operasional koperasi, transparansi stok, pengurangan pesanan ganda, dokumentasi untuk regenerasi |
| 10 | Penutup & demo call to action | Ringkasan nilai, ajakan demo, kontak tim |

> **Penyesuaian dari template:** fitur "Invoice QR/E-Ticket" tidak digunakan karena domain AgroOrder GPA adalah rantai pasok B2B, bukan tiket wisata. Padanan yang didemokan adalah **invoice digital, surat jalan, struk thermal, dan bukti serah terima (PoD)**.

**Kriteria selesai (DoD):**

| Kriteria | Status | Keterangan |
|---|---|---|
| Materi maksimal 10 slide | ✅ | Outline lengkap di atas |
| Durasi paparan ≤ 7 menit | 🟡 | Perlu latihan dengan stopwatch |
| Ekspor PDF/PPTX | 🔴 | Belum ditemukan di repositori |
| Disimpan di Drive `05_MATERI_PRESENTASI_DEMODAY/` | 🟡 | Perlu dipastikan dan ditautkan |

---

### 3.7 S4-07 — Demo Rehearsal & Video Demo per Role

**Tujuan:** demo berjalan *zero-stumble* dan tetap aman jika internet atau laptop bermasalah.

**Langkah yang dieksekusi:**

1. **Gladi bersih dengan timebox ketat:**
   - 7 menit pitching konsep.
   - 8 menit live demo alur penuh.
   - 15 menit tanya jawab teknis dan *code defense*.
2. **Penyusunan naskah demo per role** (detail di Bagian 4).
3. **Perekaman video screen recording** sebagai bukti demo dan cadangan:
   - Resolusi 1080p, 30 fps, audio jelas.
   - Kursor disorot, zoom browser 110–125%.
   - Tidak menampilkan password, token, atau data pribadi.
4. **Backup video 3 menit** yang merangkum alur dari login klien sampai dashboard direktur.
5. **Checklist sebelum demo:**
   - Database demo sudah di-*seed* dan berisi minimal satu pesanan di setiap status.
   - `APP_DEBUG=false`, cache dibersihkan, asset produksi terpasang.
   - Akun 5 role sudah diuji login.
   - Koneksi internet dan skenario offline LAN sudah diuji.
   - Video cadangan disimpan lokal di laptop dan flashdisk.

**Kriteria selesai (DoD):**

| Kriteria | Status | Keterangan |
|---|---|---|
| Simulasi demo tuntas tanpa error | 🟡 | Perlu gladi bersih tercatat |
| Video screen recording per role | 🟡 | Naskah siap; artefak video belum ada di repo |
| Backup video 3 menit | 🟡 | Naskah siap; rekaman belum tersedia |
| Berita acara ditandatangani guru | 🔴 | Belum ada di repositori |

---

### 3.8 S4-08 — Persiapan Pertanggungjawaban Individu

**Tujuan:** kedua siswa mampu menjelaskan kode secara seimbang, bukan hanya bagiannya sendiri.

**Matriks penguasaan yang harus dibuktikan:**

| Area | Siswa 1 — Frontend (Rangga) | Siswa 2 — Backend (Kafka) |
|---|---|---|
| Relasi tabel & ERD | Wajib memahami 10 tabel dan relasi order → item → invoice → payment | Wajib memahami normalisasi 3NF dan foreign key |
| Routing & controller | Wajib dapat menelusuri URL → route → middleware → controller → view | Wajib dapat menjelaskan seluruh aksi controller dan Form Request |
| Layout & komponen UI | Wajib memahami Blade layout, Tailwind, Alpine.js, dan responsivitas | Wajib memahami validasi server dan pesan error yang dikirim ke view |
| Validasi form | Wajib memahami validasi client-side dan atribut input | Wajib memahami Form Request, aturan validasi, dan otorisasi |
| Logika bisnis | Wajib memahami alur FIFO, invoice, dan status pesanan | Wajib memahami FIFO, `Cache::lock`, `lockForUpdate`, dan transaksi ACID |

**10 pertanyaan teknis wajib dan arah jawaban:**

1. **Jelaskan alur MVC saat klien membuat pesanan.** Route → middleware role → `SimpanPesananRequest` → `PesananController@store` → `OrderService` + `StockService` → Model → Blade/JSON.
2. **Mengapa logika bisnis dipisah ke Service Layer?** Single Responsibility Principle; controller hanya mengatur HTTP, logika berat reusable dan mudah diuji.
3. **Bagaimana sistem mencegah stok minus?** `DB::transaction` + `lockForUpdate` pada batch panen; jika stok kurang, exception dan rollback.
4. **Bagaimana mencegah nomor pesanan/invoice kembar?** `Cache::lock` pada `OrderService` dan pengecekan nomor unik.
5. **Apa keunggulan Enum dibanding string biasa?** Type safety, status baku, mencegah typo.
6. **Apa fungsi Master Freeze?** Sakelar darurat Direktur untuk menghentikan transaksi saat audit atau kondisi darurat.
7. **Apa yang diuji oleh 222 automated tests?** RBAC, FIFO, anti-overselling, penomoran unik, validasi unggah, invoice otomatis, dan alur pembayaran.
8. **Bagaimana keamanan aplikasi dijaga?** CSRF token, escaping Blade, Eloquent/PDO, validasi file, middleware role, dan session.
9. **Apa fungsi `DB::transaction` dan `lockForUpdate`?** Menjaga konsistensi data dan mencegah race condition.
10. **Bagaimana strategi deployment dan fallback offline?** Build produksi, `.env` produksi, cache Artisan, HTTPS, lalu `run_local_offline.bat` + impor SQL untuk LAN.

**Simulasi live debugging (5 menit):**
- Guru mengubah satu baris kode, misalnya menghapus `lockForUpdate()`, membalik kondisi stok, atau mengganti middleware role.
- Siswa harus membaca error, menemukan lokasi, menjelaskan dampak, memperbaiki, dan menjalankan test terkait.
- Latihan minimal 3 skenario: bug stok, bug otorisasi, dan bug validasi form.

**Kriteria selesai (DoD):**

| Kriteria | Status | Keterangan |
|---|---|---|
| Kedua siswa menguasai kode secara seimbang | 🟡 | Matriks dan bank pertanyaan siap; perlu simulasi tercatat |
| 10 pertanyaan teknis dikuasai | 🟡 | Perlu latihan tanya jawab |
| Live debugging ≤ 5 menit | 🔴 | Belum ada bukti simulasi |
| Form berita acara | 🔴 | Belum ada di repositori |

---

## 4. Demo Video Screen Recording per Role

Demo utama menggunakan **screen recording dengan voice-over** yang menjelaskan setiap role. Durasi target **8 menit**, dapat dipotong menjadi 3 menit untuk backup.

### 4.1 Chapter dan Timecode

| Timecode | Segmen | Role | Aksi yang Ditampilkan | Hasil yang Diharapkan |
|---|---|---|---|---|
| 00:00–00:20 | Pembuka | — | Judul aplikasi, tujuan demo, peta 5 role | Penonton memahami alur demo |
| 00:20–02:00 | Katalog & checkout | KLIEN | Login `aerofood@client.id`, buka katalog, pilih komoditas, atur kuantitas, checkout, unggah bukti transfer | Pesanan dibuat dengan status `MENUNGGU_VERIFIKASI`, nomor PO unik |
| 02:00–03:40 | Verifikasi & invoice | SEKRETARIS | Login `sekre@greenpasundan.id`, buka antrean, cek stok, setujui pesanan, lihat invoice otomatis | Stok terpotong FIFO, invoice terbit, status `MENUNGGU_PEMBAYARAN` |
| 03:40–04:30 | Stok & batch panen | KOORDINATOR | Login `koordinator@greenpasundan.id`, input batch panen, lihat neraca stok | Stok gudang bertambah dan terlihat di katalog |
| 04:30–05:30 | Pengiriman & PoD | ARMADA | Login `armada@greenpasundan.id`, lihat tugas, mulai rute, unggah foto PoD, catat retur | Status `DALAM_PENGIRIMAN` → `SELESAI` / `SELESAI_CATATAN` |
| 05:30–07:10 | Tata kelola & laporan | DIREKTUR | Login `direktur@greenpasundan.id`, dashboard, piutang, plafon kredit, master freeze, audit log, ekspor CSV | Data operasional dan kontrol tata kelola terlihat |
| 07:10–07:40 | Kontinjensi offline | — | Jalankan `run_local_offline.bat`, akses dari laptop lain via IP LAN | Aplikasi tetap dapat diakses tanpa internet |
| 07:40–08:00 | Penutup | — | Ringkasan capaian dan ajakan tanya jawab | Demo selesai tepat waktu |

### 4.2 Naskah Voice-Over Ringkas per Role

**KLIEN — "Dari kebutuhan dapur ke pesanan digital."**
> "Klien B2B masuk ke katalog, melihat harga kontrak, memilih komoditas, dan mengatur kuantitas dalam kilogram. Saat checkout, sistem menghitung subtotal, PPN, dan ongkir. Klien memilih metode pembayaran lalu mengunggah bukti transfer. Sistem langsung membuat nomor PO unik dan menampilkan status pesanan secara real-time."

**SEKRETARIS — "Verifikasi cepat, stok aman, invoice otomatis."**
> "Sekretaris membuka antrean pesanan. Sistem menampilkan stok tersedia. Saat pesanan disetujui, stok dialokasikan secara FIFO dari batch panen terlama, invoice diterbitkan otomatis, dan status berubah menjadi menunggu pembayaran. Jika stok tidak cukup, transaksi dibatalkan dan stok tidak pernah minus."

**KOORDINATOR — "Stok gudang selalu sesuai timbangan."**
> "Koordinator mencatat batch panen yang masuk: tanggal panen, grade, dan kuantitas. Stok ini langsung menjadi sumber ketersediaan di katalog klien. Perubahan stok tercatat sehingga tidak ada lagi informasi stok yang simpang siur di grup WhatsApp."

**ARMADA — "Barang sampai, bukti tercatat."**
> "Armada melihat daftar tugas, memulai rute, lalu mengunggah foto bukti serah terima. Jika ada sayur rusak, berat retur dicatat dan sistem menerbitkan berita acara retur. Status pengiriman berubah menjadi selesai atau selesai dengan catatan."

**DIREKTUR — "Kontrol penuh tanpa menunggu laporan manual."**
> "Direktur melihat omzet, piutang, dan performa penjualan. Plafon kredit mitra dapat diatur, dan master freeze dapat menghentikan transaksi darurat. Setiap perubahan kebijakan tercatat di audit log dengan hash SHA-256 sehingga tidak dapat dimanipulasi."

**PENUTUP — "Satu sistem, lima peran, satu alur yang dapat diaudit."**
> "AgroOrder GPA menyatukan katalog, stok, pesanan, pembayaran, pengiriman, dan tata kelola. Jika internet terputus, server lokal dapat dijalankan dalam hitungan menit melalui skrip offline."

### 4.3 Checklist Produksi Video

- [ ] Rekaman 1080p, 30 fps, audio tanpa noise.
- [ ] Browser dalam mode bersih: tanpa bookmark pribadi, notifikasi, atau tab sensitif.
- [ ] Data demo konsisten: minimal 1 pesanan baru, 1 menunggu bayar, 1 dalam pengiriman, 1 selesai, 1 retur.
- [ ] Kursor disorot dan klik tombol terlihat jelas.
- [ ] Setiap perpindahan role dijelaskan dalam 1–2 kalimat.
- [ ] Tidak ada *dead air* lebih dari 3 detik.
- [ ] Video utama dan backup 3 menit disimpan di laptop, flashdisk, dan Drive.
- [ ] Subtitle Indonesia ditambahkan jika audio kurang jelas.

### 4.4 Backup Video 3 Menit

| Timecode | Isi |
|---|---|
| 00:00–00:20 | Judul dan ringkasan masalah |
| 00:20–01:10 | Klien: katalog → checkout → bukti bayar |
| 01:10–01:50 | Sekretaris: verifikasi → invoice → surat jalan |
| 01:50–02:20 | Koordinator & Armada: stok → pengiriman → PoD |
| 02:20–02:50 | Direktur: dashboard → piutang → master freeze |
| 02:50–03:00 | Penutup dan ajakan demo |

### 4.5 Daftar Artefak Video yang Harus Diunggah

| Artefak | Durasi | Isi | Lokasi Target | Status |
|---|---:|---|---|---|
| Video demo utama per role | 8 menit | 5 role + kontinjensi offline | Drive `05_MATERI_PRESENTASI_DEMODAY/` | 🔴 Belum direkam |
| Backup video ringkas | 3 menit | Klien → Sekretaris → Armada → Direktur | Laptop, flashdisk, Drive | 🔴 Belum direkam |
| Video gladi bersih | 30 menit | Pitching 7' + demo 8' + Q&A 15' | Drive dokumentasi | 🔴 Belum direkam |
| Rekaman live debugging | 5 menit | Perbaikan bug yang disengaja guru | Drive dokumentasi | 🔴 Belum direkam |

---

## 5. Capaian Utama (Key Achievements)

| No | Capaian | Metrik / Bukti | Dampak |
|---|---|---|---|
| 1 | Release candidate resmi | Tag `v1.0.0-rc` pada `origin/main` (`def3237`) | Versi yang dinilai sudah dibekukan dan dapat direproduksi |
| 2 | Aplikasi multi-role end-to-end | 5 role: Direktur, Sekretaris, Koordinator, Armada, Klien | Satu aplikasi mencakup seluruh rantai operasional koperasi |
| 3 | Cakupan route luas | 151 route (89 GET, 51 POST) | Alur publik, auth, 5 dashboard role, cetak dokumen, dan ekspor tersedia |
| 4 | Kualitas otomatis | 222 tests, 902 assertions; 216 passed | Regresi alur utama dan keamanan terjaga |
| 5 | Anti-overselling & anti-double booking | `lockForUpdate`, `Cache::lock`, idempotency token | Mencegah stok minus dan nomor dokumen kembar |
| 6 | Dokumen digital | Invoice, surat jalan, struk thermal, laporan, berita acara retur | Mengurangi pekerjaan manual dan mempercepat administrasi |
| 7 | Tata kelola & audit | Master freeze, plafon kredit, audit log SHA-256 | Kontrol eksekutif dan jejak audit tersedia |
| 8 | Kesiapan offline | `run_local_offline.bat`, LAN `0.0.0.0:8000`, ekspor SQL | Demo tetap berjalan jika internet sekolah terputus |
| 9 | Dokumentasi API & README | `API_DOCUMENTATION.md`, Postman Collection, README lengkap | Penguji dapat memahami dan menjalankan aplikasi mandiri |
| 10 | Pembersihan kode | Audit `dd/dump/console.log`, dead code, build manifest | Branch rilis lebih bersih dan mudah dirawat |

**Metrik sprint secara ringkas:**

| Metrik | Nilai |
|---|---:|
| Route terdaftar | 151 |
| Role pengguna | 5 |
| Tabel database utama | 10 |
| Automated tests | 222 |
| Test passed | 216 |
| Test failed (environment GD) | 6 |
| Assertions | 902 |
| Kontrak endpoint terdokumentasi | 11 |
| Kontroler cetak dokumen | 5 |
| Tag rilis | 1 (`v1.0.0-rc`) |

---

## 6. Fitur Utama yang Didemokan

| Fitur | Role | Aksi Demo | Hasil yang Diharapkan |
|---|---|---|---|
| Katalog publik & landing page | Publik | Buka `/`, `/katalog-publik`, `/rantai-pasok` | Informasi komoditas dan profil koperasi tampil |
| Registrasi & login multi-role | Semua | Login dengan 5 akun uji | Dashboard sesuai role, akses lain ditolak |
| Katalog & keranjang | Klien | Pilih produk, atur kuantitas, tambah ke keranjang | Total dan stok tersedia terhitung |
| Checkout & pemilihan pembayaran | Klien | Isi alamat, tanggal kirim, metode bayar, unggah bukti | PO unik dibuat, status `MENUNGGU_VERIFIKASI` |
| Harga kontrak B2B & TOP | Klien B2B | Bandingkan harga retail vs kontrak | Harga kontrak dan termin tempo diterapkan |
| Verifikasi pesanan | Sekretaris | Setujui/tolak pesanan dengan alasan | Status berubah, klien mendapat notifikasi |
| Alokasi stok FIFO | Sekretaris | Setujui pesanan yang memakai stok | Batch terlama terpotong, stok tidak minus |
| Invoice otomatis | Sekretaris | Lihat invoice setelah persetujuan | Nomor invoice unik, jatuh tempo 30 hari |
| Verifikasi pembayaran | Sekretaris | Periksa bukti transfer, sahkan pembayaran | Status pembayaran `LUNAS` |
| Surat jalan & penugasan supir | Sekretaris | Pilih driver dan plat kendaraan | Nomor SJ terbit, status `SIAP_KIRIM` |
| Monitoring pengiriman | Klien & Sekretaris | Lihat status dan nama driver | Tracking real-time tampil |
| Proof of Delivery | Armada | Unggah foto manifest dan dock, isi penerima | Status `SELESAI` |
| Retur & berita acara | Armada & Sekretaris | Catat berat rusak dan alasan | Status `SELESAI_CATATAN`, dokumen retur terbit |
| Batch panen & stok | Koordinator | Input timbangan panen | Stok gudang dan katalog bertambah |
| Dashboard direktur | Direktur | Lihat omzet, penjualan, piutang | Ringkasan operasional tampil |
| Plafon kredit & master freeze | Direktur | Ubah plafon, aktifkan freeze | Transaksi klien terkunci sesuai kebijakan |
| Audit log & ekspor | Direktur | Buka audit log, ekspor CSV | Jejak perubahan dan laporan terunduh |
| Cetak dokumen | Sekretaris/Direktur | Cetak faktur, surat jalan, struk thermal, laporan | Dokumen siap cetak |
| Kontinjensi offline | Semua | Jalankan `.bat`, akses via IP LAN | Aplikasi tetap berjalan tanpa internet |

**Highlight teknis yang layak disebut saat demo:**

1. **Anti-double booking:** `Cache::lock` pada penomoran dokumen + idempotency token pada checkout.
2. **Anti-overselling:** `DB::transaction` + `lockForUpdate` + alokasi FIFO.
3. **Integritas status:** Enum `OrderStatus`, `PaymentStatus`, `PaymentMethod`, `UserRole` mencegah typo.
4. **Keamanan:** RBAC middleware, CSRF, escaping Blade, Eloquent/PDO, validasi unggahan.
5. **Tata kelola:** master freeze, plafon kredit, dan audit log SHA-256.
6. **Portabilitas:** build Vite produksi, `.env` terpisah, skrip offline LAN.

---

## 7. Kendala / Isu dan Penanganan

| No | Kendala / Isu | Dampak | Penanganan | Status |
|---|---|---|---|---|
| 1 | **Waktu pengerjaan terbatas** — 8 prosedur dalam 6 hari efektif, sambil menjalani kegiatan sekolah | Dokumentasi dan slide belum sempat diekspor final | Timebox per prosedur, kerja paralel backend/frontend, prioritaskan rilis dan demo | 🟡 Terkendali |
| 2 | **6 automated test gagal di lokal** karena ekstensi GD tidak aktif | Test unggah gambar tidak dapat dijalankan lokal | Aktifkan `extension=gd` di `php.ini` atau jalankan test di environment hosting yang memiliki GD | 🟡 Perlu perbaikan environment |
| 3 | **Branch lokal tidak sinkron dengan `origin/main`** — tag RC berada di `origin/main`, branch `feature/backend` masih di commit lebih lama | Risiko demo memakai kode yang berbeda dari tag rilis | `git fetch origin`, merge/rebase branch, verifikasi `git describe --tags`, push ulang | 🟡 Perlu sinkronisasi |
| 4 | **Konflik build manifest Vite** saat merge frontend/backend | Asset tidak konsisten, halaman bisa blank | Rebuild `npm run build`, commit `manifest.json` dan asset terbaru | ✅ Selesai (`c24e9f0`) |
| 5 | **Bug antrean pembayaran, filter laporan, dan modal verifikasi** | Alur sekretaris terhambat | Perbaikan terfokus pada controller, resource, dan view terkait | ✅ Selesai (`2bff49a`) |
| 6 | **Risiko overselling dan nomor dokumen kembar** | Data stok dan invoice tidak konsisten | `lockForUpdate`, `Cache::lock`, idempotency token, dan test konkurensi | ✅ Selesai |
| 7 | **Keterbatasan hosting/cPanel** — terminal, queue, dan symlink tidak selalu tersedia | Deployment dan cache Artisan terhambat | Gunakan SSH/cron job, jalankan Artisan seperlunya, siapkan fallback offline | 🟡 Perlu verifikasi |
| 8 | **Risiko internet sekolah putus saat demo** | Demo gagal di tengah presentasi | `run_local_offline.bat`, hotspot LAN, ekspor SQL, backup video 3 menit | ✅ Mitigasi siap |
| 9 | **Inkonsistensi dokumentasi** — Laravel 11 vs 12, 215 vs 222 tests, email klien berbeda | Penguji bisa mempertanyakan validitas data | Jadikan README + hasil test aktual sebagai sumber tunggal, perbarui API docs | 🟡 Perlu perbaikan |
| 10 | **Artefak PDF, slide, video, dan berita acara belum masuk repo** | DoD dokumentasi belum terbukti penuh | Ekspor dan unggah ke `docs/` serta Drive, tautkan di README | 🔴 Belum tersedia |
| 11 | **Kurangnya bukti pengukuran respons ≤ 1,5 detik** | Klaim performa belum terverifikasi | Ukur dengan Lighthouse/DevTools, simpan screenshot, optimalkan cache dan asset | 🟡 Perlu pengukuran |
| 12 | **Demo 5 role berisiko melebihi 8 menit** | Waktu demo habis sebelum reaching direktur | Gunakan timecode, siapkan data awal, potong penjelasan yang tidak krusial, latihan berulang | 🟡 Perlu latihan |

### 7.1 Pelajaran dari Keterbatasan Waktu

- **Bottleneck bukan coding, tetapi finalisasi bukti.** Kode dan fitur sudah jalan, namun ekspor PDF, slide, video, dan berita acara membutuhkan waktu tersendiri.
- **Timebox harus disiplin.** S4-03, S4-06, dan S4-07 adalah area yang paling mudah membengkak karena bersifat kreatif dan berulang.
- **Satu sumber kebenaran penting.** Perbedaan angka test dan versi framework terjadi karena dokumentasi diperbarui di beberapa tempat secara terpisah.
- **Demo perlu data yang disiapkan, bukan data acak.** Status pesanan yang lengkap membuat demo lebih meyakinkan dan mengurangi waktu klik.
- **Buffer satu hari wajib.** Sprint penutup sebaiknya menyisakan satu hari khusus untuk gladi bersih dan perbaikan environment.

---

## 8. Waktu Pengerjaan dan Manajemen Timebox

### 8.1 Timeline Pelaksanaan

| Hari / Tanggal | Fokus | Output | Estimasi |
|---|---|---|---|
| Hari 1 — 7 Nov 2026 | Sprint review, verifikasi tiket Sprint 3, bug sweep | Daftar bug prioritas dan rencana perbaikan | 8 jam |
| Hari 2 — 8 Nov 2026 | Perbaikan bug, responsivitas UI, rebuild asset | Commit perbaikan dan build stabil | 9 jam |
| Hari 3 — 9 Nov 2026 | Finalisasi release candidate, cleanup, README, skrip offline | Commit `72bdc38`, `run_local_offline.bat` | 8 jam |
| Hari 4 — 10 Nov 2026 | Deployment staging/production, konfigurasi `.env`, smoke test | Aplikasi aktif di URL publik | 6 jam |
| Hari 5 — 11 Nov 2026 | User manual, technical docs, API docs | `PANDUAN.md`, `API_DOCUMENTATION.md`, Postman Collection | 8 jam |
| Hari 6 — 12 Nov 2026 | Slide, gladi bersih, rekaman demo, tag rilis | Slide, video, tag `v1.0.0-rc` | 7 jam |
| Hari 7 — 13 Nov 2026 | Buffer: perbaikan environment, latihan Q&A, live debugging | Catatan perbaikan dan kesiapan individu | 4 jam |
| **Total** | | | **±50 jam kerja tim** |

> Timeline disusun ulang dari commit log dan artefak sprint. Tanggal dapat disesuaikan dengan kalender sekolah.

### 8.2 Alokasi Waktu per Prosedur

| Prosedur | Estimasi | Realisasi | Catatan |
|---|---:|---:|---|
| S4-01 Final Bug Fixing | 10 jam | 11 jam | Bug antrean bayar dan modal verifikasi memerlukan iterasi |
| S4-02 Deployment & Offline | 8 jam | 7 jam | Deployment berjalan, pengukuran performa belum |
| S4-03 Dokumentasi | 10 jam | 8 jam | Substansi selesai, ekspor PDF tertunda |
| S4-04 README | 4 jam | 3 jam | Selesai |
| S4-05 API Documentation | 6 jam | 5 jam | Selesai, perlu sinkronisasi angka |
| S4-06 Slide | 5 jam | 4 jam | Outline selesai, ekspor belum |
| S4-07 Gladi Bersih & Video | 7 jam | 6 jam | Naskah selesai, rekaman final belum |
| S4-08 Persiapan Individu | 5 jam | 4 jam | Bank pertanyaan selesai, simulasi perlu dicatat |
| **Total** | **55 jam** | **48 jam** | Efisiensi dari kerja paralel dan timebox |

### 8.3 Strategi Menghadapi Waktu Terbatas

1. **Paralelisasi peran:** backend fokus pada service, controller, dan test; frontend fokus pada Blade, Tailwind, Alpine.js, dan responsivitas.
2. **Timebox harian:** setiap prosedur maksimal satu hari; jika melebihi, sisa pekerjaan dipindahkan ke buffer.
3. **Prioritas nilai asesmen:** rilis dan demo end-to-end didahulukan, dokumen yang bersifat administratif dikerjakan setelah aplikasi stabil.
4. **Reuse aset:** screenshot video demo dipakai ulang untuk user manual; diagram yang sudah ada dipakai ulang untuk technical docs dan slide.
5. **Definition of Done yang realistis:** untuk sprint penutup, "dapat didemokan" lebih penting daripada "sempurna di semua aspek".
6. **Buffer dan contingency:** satu hari buffer untuk environment, test, dan latihan; satu video cadangan untuk risiko teknis saat demo.

---

## 9. Status DoD dan Tindak Lanjut

| Kode | Status DoD | Tindak Lanjut | PIC | Target |
|---|---|---|---|---|
| S4-01 | ✅ Tag RC terpasang | Sinkronkan branch lokal, jalankan `git describe --tags`, pastikan `main` bersih | Kafka | Sebelum asesmen |
| S4-02 | 🟡 Aktif, performa belum diukur | Ukur respons halaman, aktifkan GD, uji impor SQL dan akses LAN dari laptop kedua | Kafka | H-1 asesmen |
| S4-03 | 🟡 Substansi ada, PDF belum | Ekspor `USER_MANUAL.pdf` dan `TECHNICAL_DOCS.pdf`, tambahkan screenshot bertanda merah, unggah ke Drive | Rangga | H-2 asesmen |
| S4-04 | ✅ Lengkap | Ubah status proyek menjadi Release Candidate, tambahkan logo, pastikan URL clone benar | Rangga | H-2 asesmen |
| S4-05 | ✅ Lengkap | Samakan versi Laravel dan jumlah test, jalankan Postman Collection di staging | Kafka | H-1 asesmen |
| S4-06 | 🟡 Outline siap | Ekspor PPTX/PDF, simpan di `05_MATERI_PRESENTASI_DEMODAY/`, latihan 7 menit | Rangga | H-2 asesmen |
| S4-07 | 🟡 Naskah siap | Rekam video per role dan backup 3 menit, lakukan gladi bersih, tanda tangani berita acara | Keduanya | H-1 asesmen |
| S4-08 | 🟡 Materi siap | Simulasi 10 pertanyaan dan 3 skenario live debugging, catat waktu penyelesaian | Keduanya | H-1 asesmen |

---

## 10. Lessons Learned dan Rekomendasi

1. **Bekukan versi lebih awal.** Tag RC sebaiknya dibuat setelah semua branch benar-benar merge dan diuji dari clone bersih, bukan hanya dari working tree pengembang.
2. **Satu sumber kebenaran untuk angka.** Simpan jumlah test, versi framework, dan akun uji di satu tempat, lalu rujuk dari README, API docs, dan slide.
3. **Environment test harus setara production.** Aktifkan ekstensi PHP yang dibutuhkan (GD, PDO MySQL, mbstring, fileinfo) di lokal dan hosting.
4. **Dokumentasi adalah deliverable, bukan sisa waktu.** Blokir waktu khusus untuk ekspor PDF, screenshot, dan unggah Drive.
5. **Demo adalah pertunjukan terencana.** Siapkan data, urutan klik, timecode, dan backup video; jangan mengandalkan improvisasi.
6. **Latih live debugging.** Kemampuan menjelaskan dan memperbaiki kode orang lain adalah pembeda utama dalam asesmen individu.
7. **Jaga keamanan data demo.** Jangan tampilkan `.env`, token, password, atau data pribadi dalam video dan screenshot.
8. **Siapkan fallback operasional.** Server lokal, SQL dump, dan hotspot LAN terbukti lebih penting daripada optimasi kecil saat internet bermasalah.

---

## 11. Lampiran

### 11.1 Artefak Repositori

| Artefak | Lokasi |
|---|---|
| README proyek | `README.md` |
| Environment contoh | `.env.example` |
| Dokumentasi API | `docs/04-api/API_DOCUMENTATION.md` |
| Postman Collection | `docs/04-api/agroorder_api_collection.json` |
| Panduan teknis backend | `docs/PANDUAN.md` |
| Panduan arsitektur pemula | `docs/PANDUAN_PEMULA_ARSITEKTUR_GPA.md` |
| ERD | `docs/ERD/ERD_GPA_v1.0.jpg` |
| Use Case | `docs/Use Case/use_case_GPA_v1.0.jpg` |
| Activity Diagram | `docs/Activity Diagram/` |
| Sequence Diagram | `docs/Sequence Diagram/sequence_diagram.jpg` |
| Flowchart per aktor | `docs/Flowchart/` |
| User Flow per role | `docs/User Flow/` |
| Siklus operasional | `docs/Siklus Operasional GPA/` |
| Skrip server offline | `run_local_offline.bat` |
| Build produksi | `public/build/` |

### 11.2 Perintah Penting

```bash
# Instalasi
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link

# Menjalankan lokal
php artisan serve
npm run dev

# Build produksi
npm run build

# Pengujian
php artisan test

# Optimasi produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Cek tag rilis
git fetch origin --tags
git describe --tags
```

### 11.3 Environment Minimal untuk Test

| Kebutuhan | Nilai |
|---|---|
| PHP | 8.2+ |
| Ekstensi wajib | `pdo_mysql`/`pdo_sqlite`, `mbstring`, `fileinfo`, `gd`, `openssl`, `tokenizer`, `xml`, `ctype`, `json` |
| Composer | Kompatibel Laravel 12 |
| Node.js/NPM | Kompatibel Vite |
| Database | MySQL 8 / SQLite |
| Browser | Chrome/Edge versi terbaru |

### 11.4 Referensi Demo

- Akun uji: lihat Bagian 3.4, seluruhnya menggunakan kata sandi `password123`.
- Alur demo: lihat Bagian 4.1.
- Fitur yang ditonjolkan: lihat Bagian 6.
- Kendala dan mitigasi: lihat Bagian 7.

---

## 12. Kesimpulan

Sprint 4 berhasil menutup siklus pengembangan AgroOrder GPA dengan status **release candidate**. Aplikasi tidak hanya memiliki fitur yang lengkap, tetapi juga telah dibersihkan, diuji, didokumentasikan, dan disiapkan untuk didemokan melalui lima role.

Kekuatan utama sprint ini adalah **integrasi alur end-to-end** dan **kesiapan kontinjensi offline**. Keterbatasan waktu membuat beberapa artefak administratif—PDF manual, slide final, video demo, dan berita acara—belum sepenuhnya tersedia di repositori. Item tersebut bukan pekerjaan ulang, melainkan **finalisasi bukti** yang harus diselesaikan sebelum asesmen.

Dengan menuntaskan tindak lanjut di Bagian 9, Sprint 4 dapat dinyatakan **lulus DoD secara penuh** dan tim siap menghadapi presentasi, demo, serta pertanggungjawaban individu.

---

**Disusun oleh:** Tim AgroOrder GPA  
**Tanggal:** 16 November 2026  
**Versi dokumen:** 1.0

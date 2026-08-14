# Analisis Proyek Notaris App

Analisis ini dibuat pada 14 Agustus 2026 dari knowledge graph proyek dan
verifikasi source/runtime lokal. Graph memetakan 77 file, 176 node kode, 231
relasi, dan 9 komunitas utama. Proyek adalah aplikasi monolit Laravel 12 dengan
PHP 8.2+, Blade, Eloquent, MySQL/SQLite, serta Vite 7 dan Tailwind 4.

## Arsitektur dan alur utama

| Area | Implementasi |
| --- | --- |
| Autentikasi | Login/logout dan reset password kustom di `AuthController` |
| Data klien | CRUD identitas, KTP, KK, NPWP, sertifikat, dan PBB |
| Pajak | Mesin aturan `ForwardChainingTaxService`, transaksi, dan kuitansi |
| Tracking | Kode publik, timeline status, serta pembaruan oleh pengguna login |
| Dokumen | Kuitansi dan serah-terima berbasis Blade/print browser |
| Portal publik | Pelacakan dan unggah kelengkapan dokumen tanpa login |
| GIS | GeoJSON dari transaksi tanah dan tampilan Leaflet/OpenStreetMap |
| Persistensi | Eloquent dengan 12 migration dan session/cache database |
| Frontend | Mayoritas Bootstrap/CDN; Vite/Tailwind hanya dipakai terbatas |

Alur data utama berjalan dari route web ke controller, model Eloquent, lalu
Blade. Perhitungan pajak menggunakan satu service rule-based. Tidak ada API
terpisah, worker wajib, scheduler aplikasi, atau layanan eksternal server-side.
Karena itu aplikasi dapat berjalan di Hostinger Business shared hosting selama
PHP 8.2+, MySQL, mod_rewrite, SSH, dan symlink tersedia.

## Temuan prioritas sebelum produksi

### Kritis

1. **Reset password memungkinkan pengambilalihan akun.** Endpoint publik hanya
   meminta alamat email, langsung mengganti password, lalu mengembalikan password
   sementara pada respons. Tidak ada token, verifikasi kepemilikan email,
   kedaluwarsa, ataupun rate limit.
2. **Dokumen identitas disimpan dan disajikan dari disk `public`.** KTP, KK,
   NPWP, sertifikat, dan PBB dapat dibuka melalui URL storage oleh siapa pun yang
   memperoleh kode tracking. Untuk data kenotariatan, berkas seharusnya private
   dan diunduh melalui controller berotorisasi/signed URL yang singkat.

### Tinggi

1. Seeder membuat akun `admin@notarismarcellino.id` dengan password literal
   `password` dan data identitas demo. Seeder tidak boleh dijalankan di produksi.
2. Login, reset password, pencarian tracking, dan upload publik tidak memiliki
   middleware throttle. Ini meningkatkan risiko brute force dan penyalahgunaan
   resource shared hosting.
3. Semua pengguna login mendapat akses yang sama ke perubahan/hapus data.
   Belum ada policy, gate, atau role untuk membatasi tindakan administratif.

### Fungsional dan kualitas

1. `ForwardChainingTaxService::getJenisAktaList()` selalu menghasilkan array
   kosong karena `jenis_akta` berada di dalam `conditions`, bukan pada level rule
   yang dibaca `array_column`.
2. `TaxCalculatorController::calculate()` mengabaikan pilihan jenis akta dan
   selalu memakai `Pengalihan Hak Atas Tanah dan/atau Bangunan`; hasil rule lain
   praktis tidak dapat dipilih dari alur tersebut.
3. Pesan reset password memasukkan tag HTML ke flash message, tetapi Blade
   meng-escape pesan itu. Pengguna akan melihat teks `<strong>`/`<br>` mentah.
4. Dua test yang ada hanya test skeleton. Tidak ada coverage untuk autentikasi,
   perhitungan pajak, CRUD, upload, authorization, migration, atau tracking.
5. `DatabaseSeeder` tidak idempotent untuk klien/transaksi sehingga pemanggilan
   berulang akan menggandakan data demo.
6. Halaman GIS mengambil seluruh marker sekaligus tanpa pagination/bounding box;
   ini akan membesar seiring jumlah transaksi.
7. Bootstrap, Bootstrap Icons, Leaflet, Google Fonts, dan tile peta bergantung
   pada CDN eksternal. Sebagian asset tidak memakai Subresource Integrity.

## Kesiapan deployment

Yang sudah tersedia:

- build Vite berhasil;
- seluruh file PHP lolos pemeriksaan sintaks;
- workflow YAML dan skrip Bash valid;
- test skeleton lolos dengan environment CI;
- `composer audit --locked` tidak menemukan vulnerability;
- `npm audit --omit=dev` melaporkan 0 vulnerability;
- deployment menjaga `.env`, upload, log, session, dan cache runtime;
- target `rsync --delete` dibatasi ke pola path Hostinger `public_html`;
- maintenance mode dipulihkan saat upload atau migration gagal.

Yang masih memblokir status production-ready:

- perbaikan reset password;
- pemindahan berkas sensitif ke private storage;
- rate limiting serta authorization;
- test untuk alur kritis dan backup database/files sebelum deployment pertama.

Panduan operasional deployment terdapat di
[`DEPLOYMENT_HOSTINGER.md`](DEPLOYMENT_HOSTINGER.md).

# Deployment Otomatis ke Hostinger Business Hosting

Proyek ini memakai GitHub Actions untuk menguji, membangun, lalu mengunggah
Laravel ke Hostinger melalui SSH/rsync setiap ada push ke branch `main`.
Dependency PHP produksi dan aset Vite ikut dibangun di GitHub, sedangkan `.env`,
log, session, cache runtime, dan berkas unggahan tetap disimpan di Hostinger.

## 1. Siapkan Hostinger

1. Tambahkan domain di hPanel dan aktifkan SSL.
2. Pilih PHP 8.2 atau lebih baru untuk website dan CLI hosting. PHP 8.3
   direkomendasikan untuk konfigurasi ini.
3. Buat database MySQL dan pengguna database di hPanel.
4. Aktifkan SSH melalui **Websites → Dashboard → Advanced → SSH Access**.
5. Catat host, port, username, dan path absolut domain. Path umumnya:
   `/home/u123456789/domains/example.com`.

## 2. Buat `.env` produksi di server

File `.env` sengaja tidak pernah diunggah dari GitHub. Masuk ke Hostinger lewat
SSH, lalu buat `.env` pada release aplikasi pertama berdasarkan
`.env.hostinger.example`. Ganti domain dan seluruh kredensial database.

Buat `APP_KEY` unik di komputer lokal tanpa menyimpan perubahan `.env`:

```bash
php artisan key:generate --show
```

Salin hasilnya ke `APP_KEY` pada `.env` server. Pastikan `APP_DEBUG=false`.

## 3. Buat kunci SSH deployment

Di komputer lokal, buat pasangan kunci khusus deployment:

```bash
ssh-keygen -t ed25519 -N "" -C "github-actions-hostinger" -f hostinger_deploy_key
```

Tambahkan isi `hostinger_deploy_key.pub` sebagai SSH key di hPanel. Simpan isi
kunci privat `hostinger_deploy_key` sebagai GitHub Actions secret; jangan pernah
commit kedua file tersebut.

Ambil host key menggunakan host dan port dari hPanel:

```bash
ssh-keyscan -p 65002 example.hostinger.com
```

Verifikasi fingerprint yang dihasilkan saat koneksi SSH pertama, lalu simpan
baris `known_hosts` itu sebagai secret. Langkah ini mencegah runner menerima
server SSH yang tidak dikenal.

## 4. Konfigurasi GitHub

Di repository GitHub, buka **Settings → Secrets and variables → Actions**.

Tambahkan repository secrets berikut:

| Secret | Isi |
| --- | --- |
| `HOSTINGER_SSH_HOST` | Host SSH dari hPanel, tanpa `https://` |
| `HOSTINGER_SSH_PORT` | Port SSH, sering kali `65002` |
| `HOSTINGER_SSH_USER` | Username hosting, misalnya `u123456789` |
| `HOSTINGER_SSH_PRIVATE_KEY` | Seluruh isi private key deployment |
| `HOSTINGER_KNOWN_HOSTS` | Output `ssh-keyscan` yang sudah diverifikasi |

Tambahkan repository variables berikut:

| Variable | Isi |
| --- | --- |
| `HOSTINGER_DEPLOY_ENABLED` | `true` setelah seluruh konfigurasi Hostinger siap |
| `HOSTINGER_DEPLOY_PATH` | Path absolut domain, tanpa `/public_html` |
| `HOSTINGER_PHP_BIN` | `php` atau binary PHP 8.2+, misalnya `/opt/alt/php83/usr/bin/php` |

Opsional tetapi disarankan: buat GitHub Environment bernama `production`, lalu
aktifkan approval atau branch protection sesuai kebutuhan tim.

Selama `HOSTINGER_DEPLOY_ENABLED` belum bernilai `true`, job build dan test tetap
berjalan, sedangkan upload ke Hostinger dilewati. Ini membuat repository dapat
diverifikasi di GitHub sebelum kredensial server tersedia.

## 5. Push dan deployment pertama

Folder hasil ekstrak ini belum memiliki `.git`. Inisialisasi dan push ke
repository GitHub yang baru:

```bash
git init
git add .
git commit -m "Prepare Hostinger deployment"
git branch -M main
git remote add origin git@github.com:OWNER/REPOSITORY.git
git push -u origin main
```

Workflow **Test and deploy to Hostinger** akan:

1. memvalidasi Composer;
2. menolak dependency PHP dengan advisory keamanan yang diketahui;
3. menginstal dependency dan membangun aset Vite;
4. menjalankan test Laravel;
5. membuat paket produksi tanpa dependency development;
6. membuat release baru pada direktori `releases`;
7. mempertahankan `.env`, storage, upload, log, session, dan cache bersama;
8. menjalankan migration serta cache Laravel;
9. mengaktifkan release melalui symlink `application`;
10. mengaktifkan kembali aplikasi meskipun salah satu langkah gagal.

Deployment dapat dijalankan ulang secara manual dari tab **Actions**. Jangan
menjalankan `php artisan db:seed` di produksi: seeder proyek berisi akun dan data
demo.

Dependency PHP telah diperbarui dan audit 14 Agustus 2026 tidak menemukan
advisory. Jika audit pipeline gagal pada masa mendatang, lakukan pembaruan di
branch terpisah, periksa perubahan lock file, lalu jalankan:

```bash
composer update --with-all-dependencies
composer audit --locked
php artisan test
```

Jangan melewati audit hanya agar deployment menjadi hijau.

## 6. Pemeriksaan setelah deployment

- Buka `https://domain-anda/up`; respons HTTP 200 menandakan Laravel aktif.
- Buka halaman login dan portal pelacakan publik.
- Uji satu unggahan kecil dan pastikan `public/storage` dapat diakses.
- Periksa `storage/logs/laravel.log` jika muncul HTTP 500.
- Pastikan cron tidak diperlukan saat `QUEUE_CONNECTION=sync`. Jika nanti
  scheduler dipakai, tambahkan cron hPanel untuk `php artisan schedule:run`.

## Integrasi Git bawaan hPanel

Hostinger juga menyediakan **Advanced → Git → Continue with GitHub** dan dapat
auto-deploy branch. Untuk proyek Laravel ini, workflow Actions di atas lebih
terkendali karena memakai `composer.lock`, menjalankan test, membangun Vite, dan
menjaga file runtime. Jangan mengaktifkan kedua mekanisme ke direktori yang sama
karena keduanya dapat saling menimpa deployment.

# Rencana Kerja & Tahapan Commit – SiKlinik

Dokumen ini membagi pengerjaan SiKlinik menjadi commit-commit kecil yang dikerjakan **bergantian oleh setiap anggota** selama 2 minggu, supaya riwayat Git menunjukkan kontribusi individu (rubrik: minimal satu commit per anggota per minggu). Seluruh kode akhir sudah ada di folder proyek; setiap anggota memasukkannya ke repositori **per tahap** sesuai tabel di bawah, sambil memahami, menjalankan, dan menguji bagiannya masing-masing.

> Penting: setiap anggota **hanya meng-commit bagiannya sendiri dari komputernya sendiri** dengan identitas Git miliknya. Jangan men-commit atas nama anggota lain. Pastikan kamu bisa menjelaskan query di bagianmu saat demo (10% nilai presentasi).

## 1. Aturan main

- Satu commit = satu perubahan logis (satu model, satu halaman, satu dokumen). Jangan menumpuk semuanya dalam satu commit besar.
- Format pesan: `jenis(lingkup): deskripsi singkat`, dengan jenis `feat`, `fix`, `docs`, `chore`. Contoh: `feat(dokter): model dokter (Soal 4a, 4e, 4i)`.
- Kerja di branch fitur, jangan push langsung ke `main` (kecuali commit fondasi milik Ketua yang ditandai `main`). Gabungkan lewat Pull Request, minta satu anggota lain me-review, lalu pilih **Create a merge commit** agar tercatat "Merge pull request ...".
- Sebelum mulai kerja: `git checkout main && git pull`. Sebelum commit: jalankan aplikasi dan buka halaman yang kamu ubah.
- Jangan pernah meng-commit password, berkas `.env`, atau kredensial database (`.gitignore` sudah mengecualikan `.env`).
- Minimal 3 commit per anggota per minggu menurut rencana ini; boleh lebih, tidak boleh kurang dari 1.

## 2. Pembagian peran

| Anggota | Tanggung jawab | Commit | Mgg 1 | Mgg 2 |
|---|---|---|---|---|
| Anggota A (Ketua) | Fondasi proyek: repo, skema & data awal, konfigurasi, koneksi DB, front controller; modul **Pasien** (Soal 4b, 4d, 4j per pasien); README. | 11 | 8 | 3 |
| Anggota B | Helper (format/CSRF/paginasi); modul **Dokter** (Soal 4a, 4e, 4i); modul **Kunjungan** (registrasi, bukti, koreksi + log, transaksi); tabel tambahan SQL; dokumen daftar query. | 8 | 5 | 3 |
| Anggota C | Layout & aset UI; **Dasbor** + Chart.js (Soal 4c, 4f, 4g, 4i); **Laporan** (Soal 4h, 4j); lembar pengujian; tautan video & laporan PDF. | 8 | 4 | 4 |

**Jika kelompok 4 orang:** Anggota D mengambil dari C: C3, C5 (model+halaman Laporan), C6 (lembar pengujian), dan C8; C tetap memegang layout dan Dasbor. Ganti `C` dengan `D` pada commit tersebut. Jika kelompok hanya 3 orang, pakai tabel apa adanya.

## 3. Persiapan (sekali saja, tiap anggota)

```bash
git config --global user.name  "Nama Lengkap Kamu"
git config --global user.email "email-github-kamu@contoh.com"   # sama dengan email akun GitHub
git clone https://github.com/<akun-ketua>/siklinik.git
cd siklinik
```

Ketua membuat repositori kosong di GitHub, lalu mengundang anggota lain (Settings → Collaborators). Aktifkan juga *Branch protection* pada `main` bila ingin PR wajib di-review.

## 4. Alur kerja untuk setiap commit

```bash
git checkout main && git pull                 # selalu mulai dari main terbaru
git checkout -b nama-branch                   # hanya pada commit PERTAMA di branch itu
# salin berkas yang tercantum pada tahap commit ke folder proyek, jalankan & uji
git add <berkas-di-tahap-itu>
git commit -m "pesan commit pada tabel"
git push -u origin nama-branch                # commit berikutnya cukup: git push
```

Pada commit terakhir sebuah branch: buka **Pull Request** ke `main` di GitHub → minta review satu anggota lain → **Create a merge commit** → semua anggota `git checkout main && git pull`.

## 5. Jadwal ringkas (14 hari)

| Hari | Commit | Anggota | Branch | Isi |
|---|---|---|---|---|
| 1 | A1 | A | `main` | inisialisasi repositori dan .gitignore |
| 1 | A2 | A | `main` | rencana kerja dan tahapan commit kelompok |
| 1 | A3 | A | `main` | skema dan data awal db_klinik |
| 2 | A4 | A | `main` | konfigurasi koneksi, tanggal acuan, dan konstanta aturan bisnis |
| 2 | A5 | A | `main` | koneksi PDO dan helper query prepared statement |
| 2 | B1 | B | `fitur-lib` | format Rupiah/tanggal Indonesia, flash, CSRF, paginasi, ID otomatis |
| 3 | A6 | A | `main` | front controller (routing halaman, CSRF, penanganan galat) |
| 3 | C1 | C | `fitur-layout` | layout navbar-sidebar, notifikasi, dan modal konfirmasi hapus |
| 4 | A7 | A | `fitur-pasien` | model pasien (Soal 4b, 4d, 4j) |
| 4 | B2 | B | `fitur-dokter-kunjungan` | model dokter (Soal 4a, 4e, 4i) |
| 4 | C2 | C | `fitur-dashboard` | model dasbor (Soal 4c, 4f, 4g, 4i) |
| 5 | A8 | A | `fitur-pasien` | halaman daftar, CRUD, filter lansia, dan detail riwayat kunjungan |
| 5 | B3 | B | `fitur-dokter-kunjungan` | halaman dokter (CRUD, filter spesialis, > 2 pasien, pencarian, paginasi) |
| 5 | C3 | C | `fitur-dashboard` | model laporan (Soal 4h, 4j) |
| 6 | B4 | B | `fitur-kunjungan` | tabel tambahan kunjungan_log |
| 6 | C4 | C | `fitur-dashboard` | halaman dasbor dengan kartu, tabel kinerja, dan grafik Chart.js |
| 7 | B5 | B | `fitur-kunjungan` | model kunjungan (registrasi, koreksi + log dalam satu transaksi) |
| 8 | B6 | B | `fitur-kunjungan` | halaman registrasi, bukti cetak, koreksi, dan riwayat koreksi |
| 8 | C5 | C | `fitur-laporan` | halaman laporan (rata-rata biaya per spesialis, pasien rutin) |
| 10 | A9 | A | `main` | README (instalasi, pemetaan soal, struktur proyek) |
| 11 | B7 | B | `docs-query` | daftar query SQL per soal |
| 11 | C6 | C | `docs-pengujian` | lembar pengujian Soal 4a-4j (Lampiran A) |
| 12 | A10 | A | `docs-screenshot-pasien` | tangkapan layar dashboard dan halaman pasien |
| 12 | B8 | B | `docs-screenshot-kunjungan` | tangkapan layar dokter dan kunjungan |
| 13 | C7 | C | `docs-screenshot-dashboard` | tangkapan layar dasbor dan laporan |
| 13 | C8 | C | `docs-laporan` | tautan video demo dan laporan PDF |
| 14 | A11 | A | `main` | lengkapi identitas kelompok dan tandai rilis v1.0 |

Minggu 1 (hari 1–7): fondasi, model, dan halaman utama. Minggu 2 (hari 8–14): kunjungan, laporan, dokumentasi, dan bukti.

## 6. Rincian per commit

### A1 · Anggota A (Ketua) · Hari 1 · Minggu 1

Repo dibuat Ketua di GitHub, anggota lain di-invite sebagai collaborator lalu `git clone`.

```bash
git checkout main && git pull
git add .gitignore
git commit -m "chore: inisialisasi repositori dan .gitignore"
git push
```

### A2 · Anggota A (Ketua) · Hari 1 · Minggu 1

Dokumen ini sendiri. Semua anggota membacanya sebelum mulai.

```bash
git checkout main && git pull
git add docs/RENCANA_COMMIT.md
git commit -m "docs: rencana kerja dan tahapan commit kelompok"
git push
```

### A3 · Anggota A (Ketua) · Hari 1 · Minggu 1

Skrip dari dokumen latihan. Struktur tabel inti tidak boleh diubah.

```bash
git checkout main && git pull
git add database/01_schema_dan_data.sql
git commit -m "feat(db): skema dan data awal db_klinik"
git push
```

### A4 · Anggota A (Ketua) · Hari 2 · Minggu 1

Kredensial dari environment variable. Aplikasi tanpa login: langsung membuka Dashboard.

```bash
git checkout main && git pull
git add config/config.php
git commit -m "feat(config): konfigurasi koneksi, tanggal acuan, dan konstanta aturan bisnis"
git push
```

### A5 · Anggota A (Ketua) · Hari 2 · Minggu 1

Fungsi `q()`, `all()`, `one()`, `acuan()`.

```bash
git checkout main && git pull
git add app/lib/db.php
git commit -m "feat(lib): koneksi PDO dan helper query prepared statement"
git push
```

### B1 · Anggota B · Hari 2 · Minggu 1

Mulai setelah A5 di-pull.

```bash
git checkout main && git pull && git checkout -b fitur-lib
git add app/lib/format.php app/lib/helpers.php
git commit -m "feat(lib): format Rupiah/tanggal Indonesia, flash, CSRF, paginasi, ID otomatis"
git push -u origin fitur-lib
```

**Setelah push:** buka Pull Request `fitur-lib` → `main` (PR #1), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### C1 · Anggota C · Hari 3 · Minggu 1

```bash
git checkout main && git pull && git checkout -b fitur-layout
git add app/views/layout.php public/css/app.css public/js/app.js
git commit -m "feat(ui): layout navbar-sidebar, notifikasi, dan modal konfirmasi hapus"
git push -u origin fitur-layout
```

**Setelah push:** buka Pull Request `fitur-layout` → `main` (PR #2), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### A6 · Anggota A (Ketua) · Hari 3 · Minggu 1

Setelah PR #1 dan #2 di-merge. Sejak commit ini aplikasi sudah bisa dijalankan (halaman belum ada akan menampilkan "Modul belum tersedia").

```bash
git checkout main && git pull
git add public/index.php
git commit -m "feat: front controller (routing halaman, CSRF, penanganan galat)"
git push
```

**Cek:** `php -S localhost:8000 -t public` → halaman terbuka; halaman yang belum ada menampilkan "Modul belum tersedia".

### A7 · Anggota A (Ketua) · Hari 4 · Minggu 1

```bash
git checkout main && git pull && git checkout -b fitur-pasien
git add app/models/pasien.php
git commit -m "feat(pasien): model pasien (Soal 4b, 4d, 4j)"
git push -u origin fitur-pasien
```

### B2 · Anggota B · Hari 4 · Minggu 1

```bash
git checkout main && git pull && git checkout -b fitur-dokter-kunjungan
git add app/models/dokter.php
git commit -m "feat(dokter): model dokter (Soal 4a, 4e, 4i)"
git push -u origin fitur-dokter-kunjungan
```

### C2 · Anggota C · Hari 4 · Minggu 1

```bash
git checkout main && git pull && git checkout -b fitur-dashboard
git add app/models/dashboard.php
git commit -m "feat(dashboard): model dasbor (Soal 4c, 4f, 4g, 4i)"
git push -u origin fitur-dashboard
```

### A8 · Anggota A (Ketua) · Hari 5 · Minggu 1

```bash
git add app/pages/pasien.php
git commit -m "feat(pasien): halaman daftar, CRUD, filter lansia, dan detail riwayat kunjungan"
git push
```

**Setelah push:** buka Pull Request `fitur-pasien` → `main` (PR #3), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### B3 · Anggota B · Hari 5 · Minggu 1

```bash
git add app/pages/dokter.php
git commit -m "feat(dokter): halaman dokter (CRUD, filter spesialis, > 2 pasien, pencarian, paginasi)"
git push
```

**Setelah push:** buka Pull Request `fitur-dokter-kunjungan` → `main` (PR #4), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### C3 · Anggota C · Hari 5 · Minggu 1

```bash
git add app/models/laporan.php
git commit -m "feat(laporan): model laporan (Soal 4h, 4j)"
git push
```

### C4 · Anggota C · Hari 6 · Minggu 1

```bash
git add app/pages/dashboard.php
git commit -m "feat(dashboard): halaman dasbor dengan kartu, tabel kinerja, dan grafik Chart.js"
git push
```

**Setelah push:** buka Pull Request `fitur-dashboard` → `main` (PR #5), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### B4 · Anggota B · Hari 6 · Minggu 1

Branch baru dari main terbaru. Jalankan ulang impor SQL setelah pull.

```bash
git checkout main && git pull && git checkout -b fitur-kunjungan
git add database/02_tambahan.sql
git commit -m "feat(db): tabel tambahan kunjungan_log"
git push -u origin fitur-kunjungan
```

### B5 · Anggota B · Hari 7 · Minggu 1

```bash
git add app/models/kunjungan.php
git commit -m "feat(kunjungan): model kunjungan (registrasi, koreksi + log dalam satu transaksi)"
git push
```

### B6 · Anggota B · Hari 8 · Minggu 2

```bash
git add app/pages/kunjungan.php
git commit -m "feat(kunjungan): halaman registrasi, bukti cetak, koreksi, dan riwayat koreksi"
git push
```

**Setelah push:** buka Pull Request `fitur-kunjungan` → `main` (PR #6), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### C5 · Anggota C · Hari 8 · Minggu 2

```bash
git checkout main && git pull && git checkout -b fitur-laporan
git add app/pages/laporan.php
git commit -m "feat(laporan): halaman laporan (rata-rata biaya per spesialis, pasien rutin)"
git push -u origin fitur-laporan
```

**Setelah push:** buka Pull Request `fitur-laporan` → `main` (PR #7), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### A9 · Anggota A (Ketua) · Hari 10 · Minggu 2

```bash
git checkout main && git pull
git add README.md
git commit -m "docs: README (instalasi, pemetaan soal, struktur proyek)"
git push
```

### B7 · Anggota B · Hari 11 · Minggu 2

Cocokkan isi dokumen dengan `app/models/`.

```bash
git checkout main && git pull && git checkout -b docs-query
git add docs/DAFTAR_QUERY.md
git commit -m "docs: daftar query SQL per soal"
git push -u origin docs-query
```

**Setelah push:** buka Pull Request `docs-query` → `main` (PR #8), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### C6 · Anggota C · Hari 11 · Minggu 2

Jalankan tiap baris pengujian di aplikasi, centang kolom "Sesuai?", isi kolom Bukti.

```bash
git checkout main && git pull && git checkout -b docs-pengujian
git add docs/LEMBAR_PENGUJIAN.md
git commit -m "docs: lembar pengujian Soal 4a-4j (Lampiran A)"
git push -u origin docs-pengujian
```

**Setelah push:** buka Pull Request `docs-pengujian` → `main` (PR #9), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### A10 · Anggota A (Ketua) · Hari 12 · Minggu 2

Ambil tangkapan layar sendiri dari aplikasi yang berjalan.

```bash
git checkout main && git pull && git checkout -b docs-screenshot-pasien
git add docs/screenshot/01-dashboard-awal.png docs/screenshot/02-pasien-daftar.png docs/screenshot/03-pasien-detail-4b.png
git commit -m "docs: tangkapan layar dashboard dan halaman pasien"
git push -u origin docs-screenshot-pasien
```

**Setelah push:** buka Pull Request `docs-screenshot-pasien` → `main` (PR #10), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### B8 · Anggota B · Hari 12 · Minggu 2

```bash
git checkout main && git pull && git checkout -b docs-screenshot-kunjungan
git add docs/screenshot/04-dokter.png docs/screenshot/05-kunjungan-registrasi.png docs/screenshot/06-kunjungan-bukti-log.png
git commit -m "docs: tangkapan layar dokter dan kunjungan"
git push -u origin docs-screenshot-kunjungan
```

**Setelah push:** buka Pull Request `docs-screenshot-kunjungan` → `main` (PR #11), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### C7 · Anggota C · Hari 13 · Minggu 2

```bash
git checkout main && git pull && git checkout -b docs-screenshot-dashboard
git add docs/screenshot/07-dashboard.png docs/screenshot/08-laporan.png
git commit -m "docs: tangkapan layar dasbor dan laporan"
git push -u origin docs-screenshot-dashboard
```

**Setelah push:** buka Pull Request `docs-screenshot-dashboard` → `main` (PR #12), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### C8 · Anggota C · Hari 13 · Minggu 2

Edit baris **Video demo** pada README (tautan Drive/YouTube).

```bash
git checkout main && git pull && git checkout -b docs-laporan
git add README.md
git commit -m "docs: tautan video demo dan laporan PDF"
git push -u origin docs-laporan
```

**Setelah push:** buka Pull Request `docs-laporan` → `main` (PR #13), review oleh anggota lain, merge, lalu semua `git pull` di `main`.

### A11 · Anggota A (Ketua) · Hari 14 · Minggu 2

Isi nama/NIM/branch anggota pada README, lalu `git tag v1.0 && git push --tags`.

```bash
git checkout main && git pull
git add README.md
git commit -m "docs: lengkapi identitas kelompok dan tandai rilis v1.0"
git push
```

## 7. Cek sebelum setiap push

- `php -l <berkas.php>` tidak melaporkan galat sintaks.
- Aplikasi berjalan (`php -S localhost:8000 -t public`) dan halaman yang diubah terbuka tanpa galat.
- Untuk halaman bertanda soal: bandingkan hasilnya dengan tabel di `docs/LEMBAR_PENGUJIAN.md`.
- `git status` bersih dari berkas yang tidak sengaja (mis. `.env`, berkas editor).

## 8. Bukti kontribusi untuk laporan

- Tangkapan layar halaman **Commits** GitHub yang memperlihatkan commit dari semua anggota dan "Merge pull request" (seperti Gambar 8 pada laporan kelompok lain).
- Tangkapan layar tab **Insights → Contributors** (opsional).
- Tabel pembagian modul & commit (Bagian 2 dokumen ini) disalin ke Identitas Anggota pada laporan PDF.

## 9. Jika ada masalah

- **Konflik saat merge:** hampir tidak terjadi karena tiap anggota memegang berkas berbeda. Satu-satunya berkas bersama adalah `README.md` (A9, C8, A11): selalu `git pull` dulu, lalu edit.
- **Terlambat satu hari:** geser commit itu, tetapi pertahankan minimal satu commit per anggota per minggu.
- **Salah commit:** `git commit --amend` (belum di-push) atau commit `fix:` baru. Jangan `push --force` ke `main`.


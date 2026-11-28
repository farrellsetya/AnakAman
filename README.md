# AnakAman (versi PHP + MySQL)

Semua halaman HTML sudah diubah ke PHP dan terhubung ke database `anakanaman_db`
(data tidak lagi disimpan di `localStorage`).

## Cara menjalankan (XAMPP)

1. Salin folder ini ke `C:\xampp\htdocs\AnakAman` lalu nyalakan **Apache** dan **MySQL**.
2. Buka phpMyAdmin → buat/pilih database `anakanaman_db` → **Import** berurutan:
   1. `database/anakanaman_db.sql` (struktur tabel)
   2. `database/seed.sql` (isi materi, soal kuis, soal penilaian, item checklist, + kolom `pembahasan`)
3. Cek `config/database.php` (default: host `127.0.0.1`, user `root`, password kosong).
4. Buka `http://localhost/AnakAman/`.

## Membuat akun admin

Daftar dulu lewat halaman **Daftar**, lalu jalankan di phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'emailkamu@example.com';
```

Setelah login, admin otomatis diarahkan ke `admin.php`.

## Struktur

| File | Tabel yang dipakai |
|------|--------------------|
| `register.php`, `login.php`, `logout.php`, `profil.php` | `users` |
| `penilaian.php` | `soal_penilaian`, `hasil_penilaian`, `jawaban_penilaian` |
| `materi.php` + `api/materi_selesai.php` | `materi`, `progres_materi` |
| `checklist.php` + `api/checklist_simpan.php` | `kategori_checklist`, `item_checklist`, `progres_checklist` |
| `kuis.php` + `api/kuis_simpan.php` | `soal_kuis`, `riwayat_kuis`, `jawaban_kuis` |
| `dashboard.php` | gabungan semua tabel di atas |
| `admin.php` | statistik semua pengguna (khusus role `admin`) |

Keamanan: password di-hash (`password_hash`), query memakai prepared statement (PDO),
form/API dilindungi token CSRF, dan skor kuis dihitung ulang di server.

# Dokumentasi Aplikasi LOGIN APP (UKK RPL 2026)

## 1. Modul Input-Proses-Output (IPO)

| Modul | Input | Proses | Output |
|-------|-------|--------|--------|
| **Login** | Username, Password | Verifikasi MD5 & Role Session | Akses Dashboard |
| **Kelola Alat** | Nama Alat, Kategori, Stok | CRUD ke tabel `alat` | Daftar alat terupdate |
| **Peminjaman** | ID Alat, Tgl Pinjam, Tgl Kembali | Insert ke tabel `peminjaman` status `pending` | Pengajuan pinjaman |
| **Persetujuan** | ID Peminjaman | Update status `disetujui`, Trigger potong stok | Stok alat berkurang |
| **Pengembalian** | ID Peminjaman, Tgl Kembali | Hitung denda (function), Trigger tambah stok | Alat kembali & record denda |

## 2. Test Case

1. **Login User**:
   - Berhasil: Input `admin` / `admin123` -> Masuk dashboard.
   - Gagal: Input `admin` / `salah123` -> Pesan error tampil.
2. **Tambah Data Alat**:
   - Admin menambah alat baru -> Alat muncul di daftar peminjam dengan status `Tersedia`.
3. **Proses Peminjaman**:
   - Peminjam ajukan pinjam -> Status `Pending`. Petugas setujui -> Status `Disetujui`, stok alat berkurang otomatis.
4. **Pengembalian + Denda**:
   - Alat dikembalikan lewat dari jatuh tempo -> Sistem otomatis menghitung denda Rp 5.000/hari.
5. **Pengujian Hak Akses**:
   - Peminjam mencoba akses `?page=user` -> Akses ditolak (Alert).
   - Admin mencoba akses `?page=laporan` -> Tidak muncul di menu/akses dibatasi.

## 3. Alur Sistem (Flowchart)

### A. Alur Peminjaman
`Peminjam Pilih Alat` -> `Isi Tgl Pinjam/Kembali` -> `Simpan (Pending)` -> `Petugas Cek` -> `Setujui / Tolak`.

### B. Alur Pengembalian
`Petugas Pilih Data Peminjaman Aktif` -> `Input Tgl Kembali` -> `Hitung Denda Otomatis` -> `Selesai (Stok Kembali)`.

## 4. Struktur Database (ERD Singkat)
- `user` (1) ---- (N) `peminjaman`
- `kategori` (1) ---- (N) `alat`
- `alat` (1) ---- (N) `peminjaman`
- `peminjaman` (1) ---- (1) `pengembalian`
- `user` (1) ---- (N) `log_aktivitas`

---
*Dibuat oleh: Restu - UKK RPL 2026*

# NOS Inventory

Aplikasi inventori barang berbasis CodeIgniter 4, dipisahkan dari Andon Button.
Desain AdminLTE/Bootstrap dan seluruh fitur pendataan, master barang, kebutuhan per area,
transaksi, saldo, serta laporan tetap dipertahankan.

## Status repository

Salinan kode sudah ada di branch `pendataan-barang` pada repository
`rofiq9328/andon_button`. Repository terpisah `rofiq9328/nos_inventory`
**belum dibuat**. Buat repository kosong di GitHub (jangan tambahkan README,
.gitignore atau License), kemudian ikuti petunjuk di bawah.

## Membuat repository khusus NOS Inventory

Dari PowerShell di folder induk (misalnya `C:\xampp\htdocs`):

```powershell
git clone --branch pendataan-barang --single-branch https://github.com/rofiq9328/andon_button.git nos_inventory
cd nos_inventory
git checkout --orphan main
git add -A
git commit -m "Initial NOS Inventory"
git remote set-url origin https://github.com/rofiq9328/nos_inventory.git
git push -u origin main
```

`git checkout --orphan main` membuat riwayat commit baru tanpa membawa
riwayat Andon ke repository NOS Inventory. Perintah di atas hanya dijalankan
dari **salinan folder nos_inventory**, bukan folder Andon.

## Konfigurasi XAMPP

1. Jalankan `composer install` pada folder baru.
2. Siapkan `.env` secara lokal dan pastikan tidak di-push.
3. Sesuaikan `app.baseURL`, misalnya
   `http://localhost/nos_inventory/public/`. Gunakan URL server sungguhan
   bila diakses dari PC lain.
4. Buat database inventori terpisah (misalnya `db_nos_inventory`).
5. **Backup database gabungan terlebih dahulu.** Impor tabel users,
   user_roles, factory, area, kategori_barang, satuan, barang,
   aturan_stok_area, standar_barang_area, user_area, transaksi_barang,
   detail_transaksi_barang, dan saldo_barang_area beserta referensi
   pengguna. Pertahankan ID user agar foreign key histori tetap valid.
6. Jangan menjalankan `migrate` atau `rollback` pada database produksi
   gabungan. Uji login, hak akses, transaksi, saldo, kebutuhan, serta export.

Session cookie khusus NOS Inventory: `ci_session_pendataan`.
Andon menggunakan sesi lain, sehingga login kedua aplikasi tidak saling
menggantikan.

## Cara kerja Git harian

```powershell
git status
git pull --ff-only origin main
git switch -c fitur/nama-perubahan
# Edit dan uji aplikasi
git add app/Views/...
git commit -m "feat: deskripsi perubahan"
git push -u origin fitur/nama-perubahan
```

Buka Pull Request di GitHub dari branch fitur ke `main`, lalu review dan merge.
Update server memakai `git pull --ff-only origin main` setelah ada backup
dan pengujian. Jangan gunakan `git push --force` ke `main`.

Cadangan kode gabungan ada pada branch `backup-gabungan-2026-12-09`
di repository `andon_button`. Pemisahan kode belum memindahkan database produksi.

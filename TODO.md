# TODO - Perbaikan Admin Kelola Produk & User Interface

## Task 1: Halaman Admin Kelola Produk ✅ (Selesai)

## Task 2: Perbaiki Tombol Tambah Keranjang & Beli Langsung

### Masalah
- Tombol "Tambah Ke Keranjang" hanya muncul saat di-hover (tidak bisa diakses via mobile/tap)
- Tidak ada tombol "Beli Langsung" yang langsung ke checkout
- Tombol flash sale "Beli Sekarang" hanya menambah ke keranjang tanpa navigasi

### Steps
- [x] 1. Analisis kode CustomerShop.tsx
- [x] 2. Dapatkan persetujuan plan
- [x] 3. **Buat tombol selalu terlihat** - Hapus `group-hover:opacity-100` & `translate-y-4 group-hover:translate-y-0`
- [x] 4. **Tambah "Beli Langsung"** - Tombol yang addToCart + setTab('checkout')
- [x] 5. **Perbaiki flash sale** - Tambah opsi "Tambah ke Keranjang" & "Beli Langsung"

## Task 3: Upload Bukti Pembayaran Bebas Format

### Masalah
- Upload bukti transfer hanya menerima `accept="image/*"` (hanya gambar)
- User ingin upload dokumen apapun (PDF, JPG, PNG, DOC, dll)

### Steps
- [x] 1. Analisis kode CustomerShop.tsx
- [x] 2. Dapatkan persetujuan plan
- [x] 3. **Hapus `accept="image/*"`** pada input file bukti pembayaran
- [x] 4. Verifikasi hasil


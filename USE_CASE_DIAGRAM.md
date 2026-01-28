# Use Case Diagram - Sistem Apotek Online

## Aktor Utama

### 1. User (Pelanggan)
- Orang yang membeli obat secara online
- Dapat mendaftar, login, melihat katalog obat, memesan obat, dll.

### 2. Admin
- Administrator sistem yang mengelola data obat, kategori, pesanan, dll.
- Memiliki akses penuh ke sistem manajemen.

## Use Case Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                    SISTEM APOTEK ONLINE                         │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  ┌─────────────┐    ┌─────────────────┐    ┌─────────────┐     │
│  │   PELANGGAN │    │     SISTEM      │    │    ADMIN    │     │
│  └──────┬──────┘    └─────────┬───────┘    └──────┬──────┘     │
│         │                     │                    │            │
│         │ ◇─── Login ─────────┼───────── Login ──◇ │            │
│         │                     │                    │            │
│         │ ◇─── Register ──────┼─────────────────────┘            │
│         │                     │                                 │
│         │ ◇─── Lihat Katalog ─┼───────── Kelola Obat ─────────◇ │
│         │    Obat             │                                 │
│         │                     │ ◇─── Kelola Kategori ──────────◇ │
│         │ ◇─── Tambah ke ─────┼───────── Kelola Pesanan ───────◇ │
│         │    Keranjang        │                                 │
│         │                     │ ◇─── Kelola Transaksi ─────────◇ │
│         │ ◇─── Lihat Keranjang┼───────── Kelola Resep ─────────◇ │
│         │                     │                                 │
│         │ ◇─── Checkout ──────┼───────── Generate Laporan ─────◇ │
│         │                     │                                 │
│         │ ◇─── Bayar Pesanan ─┼─────────────────────────────────┘ │
│         │                     │                                 │
│         │ ◇─── Lihat Riwayat ─┼─────────────────────────────────┘ │
│         │    Pesanan          │                                 │
│         │                     │                                 │
│         │ ◇─── Buat Resep ────┼─────────────────────────────────┘ │
│         │                     │                                 │
│         │ ◇─── Chat dengan ───┼─────────────────────────────────┘ │
│         │    Bot              │                                 │
│         └─────────────────────┼─────────────────────────────────┘ │
│                               │                                 │
│  ┌────────────────────────────┼─────────────────────────────────┐ │
│  │         INCLUDE            │         EXTEND                 │ │
│  │                            │                                │ │
│  │ ◇─── Validasi Input ──────┼─────────────────────────────────┘ │
│  │                            │                                │
│  │ ◇─── Autentikasi ─────────┼─────────────────────────────────┘ │
│  │                            │                                │
│  │ ◇─── Otorisasi ───────────┼─────────────────────────────────┘ │
│  │                            │                                │
│  └────────────────────────────┼─────────────────────────────────┘ │
│                               │                                 │
└───────────────────────────────┼─────────────────────────────────┘
                                │
                       ┌────────▼────────┐
                       │   DATABASE      │
                       │   MANAGEMENT    │
                       └─────────────────┘
```

## Detail Use Case

### Use Case untuk Pelanggan

1. **Login**
   - Actor: Pelanggan
   - Precondition: User belum login
   - Postcondition: User berhasil login dan dapat mengakses fitur pelanggan

2. **Register**
   - Actor: Pelanggan
   - Precondition: User belum memiliki akun
   - Postcondition: Akun user berhasil dibuat

3. **Lihat Katalog Obat**
   - Actor: Pelanggan
   - Precondition: User sudah login
   - Postcondition: User dapat melihat daftar obat yang tersedia

4. **Tambah ke Keranjang**
   - Actor: Pelanggan
   - Precondition: User sudah login, ada obat di katalog
   - Postcondition: Obat ditambahkan ke keranjang belanja

5. **Lihat Keranjang**
   - Actor: Pelanggan
   - Precondition: User sudah login
   - Postcondition: User dapat melihat isi keranjang

6. **Checkout**
   - Actor: Pelanggan
   - Precondition: Ada item di keranjang
   - Postcondition: Pesanan dibuat dan menunggu konfirmasi

7. **Bayar Pesanan**
   - Actor: Pelanggan
   - Precondition: Pesanan sudah dikonfirmasi admin
   - Postcondition: Pembayaran berhasil diproses

8. **Lihat Riwayat Pesanan**
   - Actor: Pelanggan
   - Precondition: User sudah login
   - Postcondition: User dapat melihat semua pesanan yang pernah dibuat

9. **Buat Resep**
   - Actor: Pelanggan
   - Precondition: User sudah login
   - Postcondition: Resep berhasil dibuat dan menunggu approval

10. **Chat dengan Bot**
    - Actor: Pelanggan
    - Precondition: User sudah login
    - Postcondition: User dapat berkonsultasi dengan chatbot

### Use Case untuk Admin

1. **Login**
   - Actor: Admin
   - Precondition: Admin belum login
   - Postcondition: Admin berhasil login dan dapat mengakses dashboard admin

2. **Kelola Obat**
   - Actor: Admin
   - Precondition: Admin sudah login
   - Postcondition: CRUD operations untuk data obat

3. **Kelola Kategori**
   - Actor: Admin
   - Precondition: Admin sudah login
   - Postcondition: CRUD operations untuk kategori obat

4. **Kelola Pesanan**
   - Actor: Admin
   - Precondition: Admin sudah login
   - Postcondition: Admin dapat melihat, mengubah status pesanan

5. **Kelola Transaksi**
   - Actor: Admin
   - Precondition: Admin sudah login
   - Postcondition: Admin dapat melihat semua transaksi

6. **Kelola Resep**
   - Actor: Admin
   - Precondition: Admin sudah login
   - Postcondition: Admin dapat menyetujui atau menolak resep

7. **Generate Laporan**
   - Actor: Admin
   - Precondition: Admin sudah login
   - Postcondition: Laporan transaksi, kategori, resep dapat dihasilkan

## Relationship Matrix

| Use Case | Include | Extend | Generalization |
|----------|---------|--------|----------------|
| Login | Autentikasi | - | - |
| Register | Validasi Input | - | - |
| Lihat Katalog | - | - | - |
| Tambah ke Keranjang | Validasi Input | - | - |
| Checkout | Validasi Input | - | - |
| Bayar Pesanan | Validasi Input | - | - |
| Kelola Obat | Otorisasi | - | - |
| Generate Laporan | Otorisasi | - | - |

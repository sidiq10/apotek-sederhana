# 📊 PANDUAN QUICK START - Laporan Admin

## ✅ Semua File Sudah Dibuat & Dikonfigurasi

### 🔗 Akses Laporan

Admin dapat mengakses 3 halaman laporan dari sidebar:

```
Sidebar → LAPORAN
├── Laporan Transaksi Penjualan
├── Laporan Kategori Obat
└── Laporan Resep
```

---

## 1️⃣ LAPORAN TRANSAKSI PENJUALAN
**URL**: `http://localhost/pharmacy/admin/reports/transaksi`

### Fitur:
- ✅ Filter by Date Range (Dari - Sampai)
- ✅ Filter by Payment Method (Transfer, Kartu Kredit, E-Wallet, COD)
- ✅ Statistics: Total Transaksi, Total Penjualan, Rata-rata
- ✅ Breakdown Penjualan per Metode Pembayaran
- ✅ Tabel Detail Transaksi (ID, Pengguna, Total, Metode, Tanggal)
- ✅ Export ke CSV
- ✅ Link ke Order Details

### Data Ditampilkan:
```
📊 Statistics Cards:
   - Total Transaksi: [n] transaksi
   - Total Penjualan: Rp [amount]
   - Rata-rata: Rp [amount]
   
📈 Penjualan by Metode:
   - Transfer: [count] transaksi, Rp [total], [percentage]%
   - Kartu Kredit: [count] transaksi, Rp [total], [percentage]%
   - E-Wallet: [count] transaksi, Rp [total], [percentage]%
   - COD: [count] transaksi, Rp [total], [percentage]%
   
📋 Detail Table:
   ID | Pengguna | Total Bayar | Metode | Tanggal | Aksi
```

---

## 2️⃣ LAPORAN KATEGORI OBAT
**URL**: `http://localhost/pharmacy/admin/reports/kategori`

### Fitur:
- ✅ Total Kategori Count
- ✅ Total Obat di semua Kategori
- ✅ Total Penjualan Keseluruhan
- ✅ Tabel Rincian Kategori dengan:
  - Nama Kategori
  - Jumlah Obat per Kategori
  - Total Penjualan per Kategori
  - Link ke Lihat & Edit
- ✅ Progress Bar Distribusi Penjualan

### Data Ditampilkan:
```
📊 Statistics Cards:
   - Total Kategori: [n]
   - Total Obat: [n]
   - Total Penjualan: Rp [amount]
   
📋 Detail Table:
   No | Kategori | Jumlah Obat | Total Penjualan | Aksi
   
📊 Visual Chart:
   Progress bars untuk setiap kategori
   menunjukkan proporsi penjualan
```

---

## 3️⃣ LAPORAN RESEP
**URL**: `http://localhost/pharmacy/admin/reports/resep`

### Fitur:
- ✅ Filter by Date Range (Dari - Sampai)
- ✅ Filter by Status (Menunggu, Diterima, Ditolak)
- ✅ Statistics: 
  - Total Resep
  - Jumlah Menunggu
  - Jumlah Diterima
  - Jumlah Ditolak
  - Tingkat Penerimaan (%)
- ✅ Distribusi Status Visual
- ✅ Tabel Detail Resep:
  - ID, Pengguna, Gambar Resep, Status, Tanggal, Catatan
- ✅ Link ke Detail Resep

### Data Ditampilkan:
```
📊 Statistics Cards:
   - Total Resep: [n]
   - Menunggu: [n]
   - Diterima: [n]
   - Ditolak: [n]
   - Tingkat Penerimaan: [percentage]%
   
📊 Status Distribution:
   Visual breakdown showing percentages
   
📋 Detail Table:
   ID | Pengguna | Gambar | Status | Tanggal | Catatan | Aksi
```

---

## 🛠️ Files Created/Modified

### New Files:
```
app/Http/Controllers/ReportController.php
resources/views/admin/reports/transaksi.blade.php
resources/views/admin/reports/kategori.blade.php
resources/views/admin/reports/resep.blade.php
LAPORAN_DOCUMENTATION.md (ini)
```

### Modified Files:
```
routes/web.php (added report routes)
app/Models/KategoriObat.php (added relationships)
app/Models/Resep.php (added relationships)
resources/views/layouts/sidebar.blade.php (added navigation)
```

---

## 🚀 Cara Test

1. **Setup Database**
   ```bash
   php artisan migrate
   php artisan db:seed  # (jika ada seeder)
   ```

2. **Login as Admin**
   - Buka `/login`
   - Login dengan akun admin

3. **Akses Laporan**
   - Lihat sidebar → LAPORAN
   - Klik salah satu laporan

4. **Test Filter**
   - Gunakan date picker untuk filter by date
   - Gunakan dropdown untuk filter by status/method

5. **Export CSV (Transaksi Only)**
   - Klik "Export CSV" button di Laporan Transaksi

---

## 📝 Database Requirements

Pastikan schema sesuai:

### transaksis table:
```
id, order_id, total_bayar, metode_pembayaran, tanggal_transaksi, timestamps
```

### kategori_obats table:
```
id, nama_kategori, timestamps
```

### reseps table:
```
id, user_id, gambar_resep, catatan, status, timestamps
```

### obats table:
```
id, kategori_id, nama_obat, harga, stok, deskripsi, jenis, timestamps
```

### orders table:
```
id, user_id, total_harga, status, alamat_pengiriman, catatan, timestamps
```

### order_details table:
```
id, order_id, obat_id, quantity, harga_satuan, subtotal, timestamps
```

---

## ✨ Features Highlight

✅ **Responsive Design** - Works on mobile, tablet, desktop
✅ **Tailwind CSS** - Modern, clean UI
✅ **Export to CSV** - Download transaction data
✅ **Interactive Filters** - Date range, status, method
✅ **Real-time Calculations** - Totals, averages, percentages
✅ **Visual Charts** - Progress bars, status breakdown
✅ **Pagination Ready** - Can be extended with pagination
✅ **Related Links** - Quick access to related data

---

## 🔐 Security

- All routes protected with `admin` middleware
- Only authenticated admins can access
- CSRF protection on all forms

---

## 📞 Support

Jika ada pertanyaan atau issue, periksa:
1. Database connection
2. User role (must be admin)
3. Related records exist in database
4. File permissions on storage folder (for resep images)

---

**Selesai! Laporan admin siap digunakan.** 🎉

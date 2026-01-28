# Entity Relationship Diagram (ERD) - Sistem Apotek Online

## Entities dan Attributes

### 1. Users
```
Users
├── id (Primary Key)
├── name
├── email (Unique)
├── email_verified_at
├── password
├── role (admin/user)
├── alamat
├── no_telepon
├── tanggal_lahir
├── jenis_kelamin
├── created_at
└── updated_at
```

### 2. Kategori_Obats (Medicine Categories)
```
Kategori_Obats
├── id (Primary Key)
├── nama_kategori
├── deskripsi
├── created_at
└── updated_at
```

### 3. Obats (Medicines)
```
Obats
├── id (Primary Key)
├── kategori_obat_id (Foreign Key → Kategori_Obats.id)
├── nama_obat
├── deskripsi
├── harga
├── stok
├── jenis (tablet/kapsul/sirup/salep)
├── created_at
└── updated_at
```

### 4. Carts (Shopping Cart)
```
Carts
├── id (Primary Key)
├── user_id (Foreign Key → Users.id)
├── obat_id (Foreign Key → Obats.id)
├── quantity
├── created_at
└── updated_at
```

### 5. Orders
```
Orders
├── id (Primary Key)
├── user_id (Foreign Key → Users.id)
├── total_harga
├── status (pending/confirmed/shipped/delivered/cancelled)
├── alamat_pengiriman
├── catatan
├── created_at
└── updated_at
```

### 6. Order_Details
```
Order_Details
├── id (Primary Key)
├── order_id (Foreign Key → Orders.id)
├── obat_id (Foreign Key → Obats.id)
├── quantity
├── harga_satuan
├── subtotal
├── created_at
└── updated_at
```

### 7. Transaksis (Transactions)
```
Transaksis
├── id (Primary Key)
├── order_id (Foreign Key → Orders.id)
├── total_bayar
├── metode_pembayaran (transfer_bank/e_wallet/cod)
├── tanggal_transaksi
├── created_at
└── updated_at
```

### 8. Reseps (Prescriptions)
```
Reseps
├── id (Primary Key)
├── user_id (Foreign Key → Users.id)
├── nama_pasien
├── umur
├── keluhan
├── diagnosis
├── status (pending/approved/rejected)
├── created_at
└── updated_at
```

## ERD Diagram ASCII

```
┌─────────────────┐       ┌─────────────────────┐
│     Users       │       │   Kategori_Obats    │
├─────────────────┤       ├─────────────────────┤
│ id (PK)         │       │ id (PK)             │
│ name            │       │ nama_kategori       │
│ email           │       │ deskripsi           │
│ password        │       │ created_at          │
│ role            │       │ updated_at          │
│ alamat          │       └─────────────────────┘
│ no_telepon      │                │
│ tanggal_lahir   │                │ 1
│ jenis_kelamin   │                │
│ created_at      │                │
│ updated_at      │                │
└─────────────────┘                │
         │                         │
         │ 1                       │
         │                         │
         ▼                         ▼
┌─────────────────┐       ┌─────────────────────┐
│     Orders      │       │       Obats         │
├─────────────────┤       ├─────────────────────┤
│ id (PK)         │       │ id (PK)             │
│ user_id (FK)    │◄──────┤ kategori_obat_id(FK)│
│ total_harga     │       │ nama_obat           │
│ status          │       │ deskripsi           │
│ alamat_pengiriman│      │ harga               │
│ catatan         │       │ stok                │
│ created_at      │       │ jenis               │
│ updated_at      │       │ created_at          │
└─────────────────┘       │ updated_at          │
         │                └─────────────────────┘
         │                         │
         │ 1                       │ 1
         │                         │
         ▼                         ▼
┌─────────────────┐       ┌─────────────────────┐
│  Order_Details  │       │       Carts         │
├─────────────────┤       ├─────────────────────┤
│ id (PK)         │       │ id (PK)             │
│ order_id (FK)   │◄──────┤ user_id (FK)        │
│ obat_id (FK)    │       │ obat_id (FK)        │
│ quantity        │       │ quantity            │
│ harga_satuan    │       │ created_at          │
│ subtotal        │       │ updated_at          │
│ created_at      │       └─────────────────────┘
│ updated_at      │
└─────────────────┘
         │
         │ 1
         │
         ▼
┌─────────────────┐       ┌─────────────────────┐
│   Transaksis    │       │      Reseps         │
├─────────────────┤       ├─────────────────────┤
│ id (PK)         │       │ id (PK)             │
│ order_id (FK)   │◄──────┤ user_id (FK)        │
│ total_bayar     │       │ nama_pasien         │
│ metode_pembayaran│      │ umur                │
│ tanggal_transaksi│      │ keluhan             │
│ created_at      │       │ diagnosis           │
│ updated_at      │       │ status              │
└─────────────────┘       │ created_at          │
                          │ updated_at          │
                          └─────────────────────┘
```

## Relationships

### One-to-Many Relationships:
1. **Users → Orders**: One user can have many orders
2. **Users → Carts**: One user can have many cart items
3. **Users → Reseps**: One user can create many prescriptions
4. **Kategori_Obats → Obats**: One category can have many medicines
5. **Obats → Carts**: One medicine can be in many carts
6. **Obats → Order_Details**: One medicine can be in many order details
7. **Orders → Order_Details**: One order can have many order details
8. **Orders → Transaksis**: One order can have one transaction (1:1 in practice)

### Cardinality:
- Users:Orders = 1:N
- Users:Carts = 1:N
- Users:Reseps = 1:N
- Kategori_Obats:Obats = 1:N
- Obats:Carts = 1:N
- Obats:Order_Details = 1:N
- Orders:Order_Details = 1:N
- Orders:Transaksis = 1:1

## Constraints

### Primary Keys:
- All entities have auto-incrementing integer primary keys

### Foreign Keys:
- user_id references Users.id
- kategori_obat_id references Kategori_Obats.id
- obat_id references Obats.id
- order_id references Orders.id

### Unique Constraints:
- Users.email must be unique

### Check Constraints:
- Orders.status ∈ {'pending', 'confirmed', 'shipped', 'delivered', 'cancelled'}
- Transaksis.metode_pembayaran ∈ {'transfer_bank', 'e_wallet', 'cod'}
- Reseps.status ∈ {'pending', 'approved', 'rejected'}
- Obats.jenis ∈ {'tablet', 'kapsul', 'sirup', 'salep'}
- Users.role ∈ {'admin', 'user'}

### Not Null Constraints:
- All primary keys are NOT NULL
- All foreign keys are NOT NULL
- Required fields like name, email, password are NOT NULL

## Indexes
- Primary key indexes on all entities
- Foreign key indexes for performance
- Unique index on Users.email
- Composite indexes where needed for complex queries

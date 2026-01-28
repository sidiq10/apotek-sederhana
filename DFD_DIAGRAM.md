# Data Flow Diagram (DFD) - Sistem Apotek Online

## Context Diagram (Level 0)

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                           SISTEM APOTEK ONLINE                                 │
├─────────────────────────────────────────────────────────────────────────────────┤
│                                                                                 │
│  ┌─────────────┐              ┌─────────────────┐              ┌─────────────┐ │
│  │  PELANGGAN  │◄────────────►│   SISTEM WEB    │◄────────────►│    ADMIN     │ │
│  │             │              │   APOTEK        │              │             │ │
│  └─────────────┘              └─────────────────┘              └─────────────┘ │
│           │                           │                           │            │
│           │ ◇─── Data Registrasi ─────┼───────────────────────────┘            │
│           │                           │                                        │
│           │ ◇─── Data Login ──────────┼─────────────────────────────────────────┘ │
│           │                           │                                        │
│           │ ◇─── Permintaan Katalog ──┼─────────────────────────────────────────┘ │
│           │                           │                                        │
│           │ ◇─── Data Pesanan ────────┼─────────────────────────────────────────┘ │
│           │                           │                                        │
│           │ ◇─── Data Pembayaran ─────┼─────────────────────────────────────────┘ │
│           │                           │                                        │
│           │ ◇─── Data Resep ──────────┼─────────────────────────────────────────┘ │
│           │                           │                                        │
│           │ ◇─── Pertanyaan Chat ─────┼─────────────────────────────────────────┘ │
│           │                           │                                        │
│           └───────────────────────────┼─────────────────────────────────────────┘ │
│                                       │                                        │
│  ┌────────────────────────────────────┼────────────────────────────────────────┐ │
│  │           DATA STORES              │         EXTERNAL INTERFACES          │ │
│  │                                    │                                       │ │
│  │ ◇─── Database MySQL ──────────────┼───────────────────────────────────────┘ │
│  │                                    │                                       │ │
│  │ ◇─── Payment Gateway ─────────────┼───────────────────────────────────────┘ │
│  │                                    │                                       │ │
│  │ ◇─── Email Service ───────────────┼───────────────────────────────────────┘ │
│  │                                    │                                       │ │
│  └────────────────────────────────────┼───────────────────────────────────────┘ │
│                                       │                                        │
└───────────────────────────────────────┼────────────────────────────────────────┘
                                        │
                               ┌────────▼────────┐
                               │   TRUST BOUNDARY │
                               │   (HTTPS/SSL)    │
                               └─────────────────┘
```

## Level 1 Data Flow Diagram

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                           LEVEL 1 DFD - SISTEM APOTEK                           │
├─────────────────────────────────────────────────────────────────────────────────┤
│                                                                                 │
│  ┌─────────────┐              ┌─────────────────┐              ┌─────────────┐ │
│  │  PELANGGAN  │◄────────────►│   PROSES 1      │◄────────────►│    ADMIN     │ │
│  │             │              │   AUTENTIKASI   │              │             │ │
│  └─────────────┘              └─────────────────┘              └─────────────┘ │
│           │                           │                           │            │
│           │ ◇─── Data Login ──────────┼───────────────────────────┘            │
│           │                           │                                        │
│           │ ◇─── Data Registrasi ─────┼─────────────────────────────────────────┘ │
│           │                           │                                        │
│           └───────────────────────────┼─────────────────────────────────────────┘ │
│                                       │                                        │
│  ┌────────────────────────────────────▼────────────────────────────────────────┐ │
│  │                           PROSES 2 - KATALOG OBAT                         │ │
│  │                                                                            │ │
│  │  PELANGGAN ◇─── Permintaan Katalog ──► [P2] ◇─── Data Obat ──► PELANGGAN │ │
│  │                                                                            │ │
│  └────────────────────────────────────────────────────────────────────────────┘ │
│                                                                                 │
│  ┌────────────────────────────────────▼────────────────────────────────────────┐ │
│  │                         PROSES 3 - KERANJANG BELANJA                      │ │
│  │                                                                            │ │
│  │  PELANGGAN ◇─── Data Item Keranjang ──► [P3] ◇─── Konfirmasi ──► PELANGGAN│ │
│  │                                                                            │ │
│  └────────────────────────────────────────────────────────────────────────────┘ │
│                                                                                 │
│  ┌────────────────────────────────────▼────────────────────────────────────────┐ │
│  │                        PROSES 4 - PEMROSESAN PESANAN                      │ │
│  │                                                                            │ │
│  │  PELANGGAN ◇─── Data Checkout ───────► [P4] ◇─── Status Pesanan ─► PELANGGAN│ │
│  │                                           │                                │ │
│  │                                           ▼                                │ │
│  │                              ┌─────────────────────┐                       │ │
│  │                              │   PROSES 5          │                       │ │
│  │                              │   PEMBAYARAN        │                       │ │
│  │                              └─────────────────────┘                       │ │
│  │                                           │                                │ │
│  │                                           ▼                                │ │
│  │                              ┌─────────────────────┐                       │ │
│  │                              │   PROSES 6          │                       │ │
│  │                              │   CHATBOT SERVICE   │                       │ │
│  └────────────────────────────────────────────────────────────────────────────┘ │
│                                                                                 │
│  ┌────────────────────────────────────▼────────────────────────────────────────┐ │
│  │                        PROSES 7 - MANAJEMEN ADMIN                         │ │
│  │                                                                            │ │
│  │  ADMIN ◇─── Data Manajemen ───────► [P7] ◇─── Laporan ───────► ADMIN      │ │
│  │                                                                            │ │
│  └────────────────────────────────────────────────────────────────────────────┘ │
│                                                                                 │
│  ┌─────────────────────────────────────────────────────────────────────────────┐ │
│  │                           DATA STORES (D1-D6)                              │ │
│  │                                                                             │ │
│  │  D1: Database Users      D2: Database Obat      D3: Database Keranjang     │ │
│  │  D4: Database Pesanan    D5: Database Transaksi D6: Database Resep         │ │
│  │                                                                             │ │
│  └─────────────────────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
```

## Level 2 Data Flow Diagram - Order Processing Detail

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                  LEVEL 2 DFD - DETAIL PEMROSESAN PESANAN                       │
├─────────────────────────────────────────────────────────────────────────────────┤
│                                                                                 │
│  ┌─────────────┐              ┌─────────────────┐              ┌─────────────┐ │
│  │  PELANGGAN  │◄────────────►│   PROSES 4.1    │◄────────────►│    ADMIN     │ │
│  │             │              │   VALIDASI       │              │             │ │
│  └─────────────┘              │   PESANAN        │              └─────────────┘ │
│           │                   └─────────────────┘                   │            │
│           │                           │                           │            │
│           │ ◇─── Data Checkout ──────┼───────────────────────────┘            │
│           │                           │                                        │
│           │ ◇─── Validasi Stok ──────┼─────────────────────────────────────────┘ │
│           │                           │                                        │
│           └───────────────────────────┼─────────────────────────────────────────┘ │
│                                       │                                        │
│  ┌────────────────────────────────────▼────────────────────────────────────────┐ │
│  │                         PROSES 4.2 - KONFIRMASI PESANAN                   │ │
│  │                                                                            │ │
│  │  [P4.1] ◇─── Data Pesanan Valid ──► [P4.2] ◇─── Status Update ─► [P4.1]  │ │
│  │                                                                            │ │
│  └────────────────────────────────────────────────────────────────────────────┘ │
│                                                                                 │
│  ┌────────────────────────────────────▼────────────────────────────────────────┐ │
│  │                        PROSES 4.3 - PEMROSESAN PEMBAYARAN                 │ │
│  │                                                                            │ │
│  │  [P4.2] ◇─── Data Pembayaran ─────► [P4.3] ◇─── Konfirmasi Bayar ─► PELANGGAN│ │
│  │                                                                            │ │
│  └────────────────────────────────────────────────────────────────────────────┘ │
│                                                                                 │
│  ┌────────────────────────────────────▼────────────────────────────────────────┐ │
│  │                        PROSES 4.4 - PENGIRIMAN                             │ │
│  │                                                                            │ │
│  │  [P4.3] ◇─── Data Pengiriman ─────► [P4.4] ◇─── Status Pengiriman ─► PELANGGAN│ │
│  │                                                                            │ │
│  └────────────────────────────────────────────────────────────────────────────┘ │
│                                                                                 │
│  ┌─────────────────────────────────────────────────────────────────────────────┐ │
│  │                           DATA FLOWS DETAIL                                │ │
│  │                                                                             │ │
│  │  ◇─── Checkout Request ──► Validasi Stok ──► Update Inventory ──► Confirm │ │
│  │                                                                             │ │
│  │  ◇─── Payment Data ─────► Process Payment ──► Update Transaction ──► Notify│ │
│  │                                                                             │ │
│  │  ◇─── Shipping Info ────► Process Shipping ──► Update Status ─────► Deliver│ │
│  │                                                                             │ │
│  └─────────────────────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────────────────────┘
```

## Data Stores Detail

### D1: Database Users
- **Access Patterns**: Read/Write
- **Data Elements**:
  - User ID, Name, Email, Password
  - Address, Phone, Date of Birth, Gender
  - Role (admin/user), Created/Updated timestamps

### D2: Database Obat (Medicines)
- **Access Patterns**: Read/Write
- **Data Elements**:
  - Medicine ID, Category ID, Name, Description
  - Price, Stock, Type, Created/Updated timestamps

### D3: Database Keranjang (Cart)
- **Access Patterns**: Read/Write/Delete
- **Data Elements**:
  - Cart ID, User ID, Medicine ID, Quantity
  - Created/Updated timestamps

### D4: Database Pesanan (Orders)
- **Access Patterns**: Read/Write
- **Data Elements**:
  - Order ID, User ID, Total Price, Status
  - Shipping Address, Notes, Created/Updated timestamps

### D5: Database Transaksi (Transactions)
- **Access Patterns**: Read/Write
- **Data Elements**:
  - Transaction ID, Order ID, Total Payment
  - Payment Method, Transaction Date, Created/Updated timestamps

### D6: Database Resep (Prescriptions)
- **Access Patterns**: Read/Write
- **Data Elements**:
  - Prescription ID, User ID, Patient Name, Age
  - Complaints, Diagnosis, Status, Created/Updated timestamps

## External Interfaces

### Payment Gateway
- **Interface Type**: REST API
- **Data Flows**:
  - Payment requests (amount, method, order details)
  - Payment confirmations (transaction ID, status)
  - Payment notifications (webhooks)

### Email Service
- **Interface Type**: SMTP/API
- **Data Flows**:
  - Order confirmations
  - Payment receipts
  - Shipping notifications
  - Password resets

### Chatbot Service
- **Interface Type**: WebSocket/REST API
- **Data Flows**:
  - User queries (text input)
  - Bot responses (text output)
  - Conversation history

## Trust Boundaries & Security

### HTTPS/SSL Layer
- All external communications encrypted
- Certificate validation required
- Session management with secure cookies

### Authentication Boundary
- User credentials validated before access
- Role-based access control (RBAC)
- Session timeout and renewal

### Database Security
- Parameterized queries prevent SQL injection
- Data encryption for sensitive information
- Audit logging for all data modifications

## Performance Considerations

### Data Flow Optimization
- Database indexing on frequently queried fields
- Caching for catalog data
- Asynchronous processing for email notifications

### Scalability
- Horizontal scaling for web servers
- Database read replicas for catalog queries
- CDN for static assets

### Monitoring Points
- Response times for each process
- Error rates and failure patterns
- Database query performance
- External API response times

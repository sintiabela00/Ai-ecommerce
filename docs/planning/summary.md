# TokoKu - Project Summary

## Overview
Aplikasi e-commerce "TokoKu" berbasis Laravel 10 dengan sistem dual authentication (user + admin), manajemen produk, keranjang belanja, pemesanan, pembayaran, pengiriman, dan inventaris gudang.

## Tech Stack
- **Framework:** Laravel 10
- **Database:** MySQL
- **Frontend:** Bootstrap 5, Google Fonts (Manrope)
- **Auth:** Laravel Sanctum
- **Storage:** Local public disk (payment proofs)

## Struktur Aplikasi

### Models (13)
| Model | Deskripsi |
|-------|-----------|
| User | User biasa (customized with relationships) |
| Admin | Admin terpisah dengan guard sendiri |
| Product | Produk dengan kategori & brand |
| Category | Kategori produk |
| Brand | Brand/merek produk |
| ProductVariant | Varian produk (size, warna, dll) |
| ProductReview | Review & rating produk |
| Cart | Keranjang belanja |
| Order | Pesanan |
| OrderItem | Item dalam pesanan |
| Payment | Pembayaran dengan bukti transfer |
| Shipment | Pengiriman & tracking |
| Warehouse | Gudang penyimpanan |
| WarehouseStock | Stok per gudang |

### Controllers (15)
- **Frontend:** AuthController, ProductController, CartController, OrderController, ProductReviewController
- **Admin:** AuthController, DashboardController, ProductController, CategoryController, BrandController, OrderController, PaymentController, ShipmentController, WarehouseController, WarehouseStockController

### Views (28 Blade files)
- 2 Layouts (app, admin)
- 3 Auth views (login, register, admin login)
- 7 Public views (products, cart, orders, checkout)
- 16 Admin views (dashboard, CRUDs, management)

### Routes
- `routes/web.php` (43 lines - frontend routes)
- `routes/admin.php` (72 lines - admin panel routes)

## Key Features
- ✅ Dual authentication (User & Admin)
- ✅ Product catalog with search & filters
- ✅ Product variants
- ✅ Shopping cart
- ✅ Order checkout
- ✅ Payment proof upload & approval
- ✅ Shipment tracking
- ✅ Multi-warehouse inventory
- ✅ Product reviews (verified orders only)
- ✅ Admin dashboard with stats

## Status: **Selesai (Completed)**

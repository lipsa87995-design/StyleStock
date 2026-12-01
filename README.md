# 👔 StyleStock - Smart Clothing Inventory & Storefront Management System

A full-stack, enterprise-grade Fashion Apparel Inventory & eCommerce platform built from scratch in **Laravel** and **MySQL**. Features live multi-variant stock synchronization (Sizes & Colors), Point-of-Sale (POS) counter billing, automated purchase stock-in, smart seasonal recommendations, trending clothing ranking, and size/fit velocity analytics.

---

## 🚀 Live Access URLs (Localhost)

| Section | Localhost URL | Details |
| :--- | :--- | :--- |
| **Storefront (Customer Side)** | [http://localhost/stylestock/public/](http://localhost/stylestock/public/) | Homepage, seasonal highlights, trending outfits |
| **Apparel Catalog (Shop)** | [http://localhost/stylestock/public/shop](http://localhost/stylestock/public/shop) | Multi-faceted filter by size, color, brand, season, price |
| **Admin Panel Dashboard** | [http://localhost/stylestock/public/admin/dashboard](http://localhost/stylestock/public/admin/dashboard) | KPI metrics, Chart.js graphs, low stock monitor |
| **POS Billing Counter** | [http://localhost/stylestock/public/admin/pos](http://localhost/stylestock/public/admin/pos) | Rapid barcode/variant picker, instant tax invoice |
| **Authentication (Sign In)** | [http://localhost/stylestock/public/login](http://localhost/stylestock/public/login) | Includes 1-click demo login buttons |

---

## 🔑 Demo Login Accounts

| Role | Email Address | Password | Permissions |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@stylestock.com` | `password123` | Complete access to inventory, reports, purchases, suppliers, sales, users |
| **Store Staff** | `staff@stylestock.com` | `password123` | POS counter billing, view products and inventory stock |
| **Customer** | `customer@stylestock.com` | `password123` | Storefront shopping bag, online checkout, track orders, wishlist |

---

## 🛠️ Technical Stack & Architecture

- **Backend Framework**: Laravel 9.52.22
- **PHP Version**: PHP 8.0.30
- **Database**: MySQL (`stylestock`)
- **Frontend UI**: Blade templates, Bootstrap 5.3, Font Awesome 6.5, Google Fonts (`Plus Jakarta Sans` & `Playfair Display`)
- **Visual Analytics**: Chart.js 4.x
- **Architecture**: MVC pattern with Model relationships, custom Middleware, and DB transactions

---

## 🗄️ Database Tables (16 Tables)

1. `users` - Multi-role users (`admin`, `staff`, `customer`), full_name, username, status, last_login
2. `categories` - Men's Wear, Women's Wear, Kids' Wear, Accessories, banner image, code, slug
3. `suppliers` - Apparel mills and distributors, contact person, phone, email, GSTIN, address
4. `customers` - Retail counter and online customers directory
5. `products` - Master garment catalogue: code, brand, pricing, seasonal tags, trending flags
6. `product_variants` - Garment sizes (XS, S, M, L, XL, XXL), colors, unique SKU, stock quantity, reorder level
7. `purchases` - Stock-in supplier purchase orders (`PUR-YYYYMM-XXXX`)
8. `purchase_items` - Received variant quantities, unit wholesale costs, line subtotals
9. `sales` - Tax invoices and orders (`INV-YYYYMM-XXXX`), POS & online channels, payment modes
10. `sale_items` - Invoiced items, variant reference, quantities, selling prices
11. `stock_movements` - Real-time inventory audit trail with before/after balances
12. `cart_items` - Persistent customer shopping bag items
13. `wishlists` - Customer saved outfits and wishlist rankings
14. `password_resets`
15. `failed_jobs`
16. `personal_access_tokens`

---

## 🌟 Key Application Features

### 1. Admin Management Panel
- **Executive Dashboard**: KPI stat cards for Total Products, Revenue, Low Stock Alerts, Active Suppliers/Customers, and interactive monthly revenue line chart + category distribution doughnut chart.
- **POS Billing Counter**: Real-time product search, category filtering, click-to-add variant chips, customer assignment, item quantity steppers, discount inputs, and printable tax invoices.
- **Product & Multi-Variant Catalog**: Manage styles with size, color, SKU, cost price, retail price, and reorder threshold per variant.
- **Low Stock Alerts Monitor**: Dedicated critical attention dashboard listing items nearing depletion with direct restock links.
- **Purchases (Stock In)**: Create purchase orders; automatically increments stock quantities and creates audit logs.
- **Stock Movements Log**: Audit log for purchases, sales, and returns, with a **Manual Stock Adjustment Modal** for physical audits.
- **Smart Analytics**:
  - *Seasonal Intelligence*: Dynamic season detection (Summer, Winter, Monsoon, Spring) auto-prioritizing appropriate clothing lines.
  - *Trending Clothes Ranking*: Weighted scoring from views count, wishlist count, and sales velocity.
  - *Size & Fit Analytics*: Visual turnover breakdown by garment size (S, M, L, XL) to guide procurement.
- **Reports Suite**:
  - Sales performance report with date range and channel filters.
  - Inventory asset valuation with retail markup profit margin calculations.
  - Supplier procurement history report.

### 2. Client Storefront (Customer Facing)
- **High-Fashion Storefront**: Responsive hero slider, department category cards, season spotlight rail, and trending picks.
- **Full Catalog with Multi-Filters**: Filter by category, garment size, color, brand, season, and price range.
- **Interactive Product Detail View**: Interactive size & color selector with live stock indicators ("In Stock", "Only 2 left!"), quantity stepper, and related products rail.
- **Shopping Bag (Cart)**: Line item review, live stock validation, free delivery threshold calculation (free above ₹999), and order summary.
- **Express Checkout**: Shipping address capture, payment options (Cash on Delivery, UPI QR, Cards), and instant order confirmation.
- **Customer Account Portal**: Order history with downloadable invoices, address book profile update, and saved wishlist.

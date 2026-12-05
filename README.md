# Multi-Tenant Warehouse Management & POS System

A backend API built with **Laravel 10** to manage complex warehouse 
operations and point-of-sale for multiple companies independently.

## 🚀 Key Features
- **Multi-tenancy:** Company-scoped data using Laravel Policies and
  Spatie Permissions (teams).
- **Inventory Management:** Full CRUD for products, categories, and groups 
  with multi-warehouse stock tracking.
- **Stock Control:** Quantity calculation based on replenishment 
  and inter-warehouse transfers with domain-level validation.
- **Point of Sale (POS):** Session management, cash tray tracking, 
  and invoice generation.
- **Financial Module:** Taxation groups, discounts, price lists, 
  and automated invoicing.
- **Sales Cycle:** Quotations → Sales Orders → Deliveries → Invoices.
- **Security:** Role-based access control (RBAC) with Spatie Permission.

## 🛠 Tech Stack
- **Framework:** Laravel 10
- **Language:** PHP 8.1+
- **Authentication:** Laravel Sanctum
- **Authorization:** Spatie Laravel Permission (RBAC)
- **Architecture:** Service layer for business logic.

## Creating a company
```bash
php artisan company:create "Acme GmbH" admin@acme.test
```
You will be asked for the admin password.

## 📈 Roadmap
- [ ] Feature tests for all key endpoints (in progress)
- [ ] Queues for background PDF generation and email sending
- [ ] Scheduled Tasks for low-stock alerts
- [ ] Race condition prevention with database-level locking

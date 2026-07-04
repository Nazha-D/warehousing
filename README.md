# Multi-Tenant Warehouse Management & POS System

A robust backend API built with **Laravel 10** to manage complex warehouse 
operations and point-of-sale for multiple companies independently.

## 🚀 Key Features
- **Multi-tenancy:** Complete data isolation between companies using 
  Laravel Policies and Spatie Permissions.
- **Inventory Management:** Full CRUD for products, categories, and groups 
  with multi-warehouse stock tracking.
- **Stock Control:** Intelligent quantity calculation based on replenishment 
  and inter-warehouse transfers with domain-level validation.
- **Point of Sale (POS):** Session management, cash tray tracking, 
  and invoice generation.
- **Financial Module:** Taxation groups, discounts, price lists, 
  and automated invoicing.
- **Sales Cycle:** Quotations → Sales Orders → Deliveries → Invoices.
- **Security:** Centralized exception handling, information disclosure 
  prevention, and role-based access control (RBAC).

## 🛠 Tech Stack
- **Framework:** Laravel 10
- **Language:** PHP 8.1
- **Authentication:** Laravel Sanctum
- **Authorization:** Spatie Laravel Permission (RBAC)
- **Admin Panel:** Laravel Nova
- **Architecture:** Service Layer, Repository Pattern, Domain Exceptions,
  Dependency Injection.

## 📈 Roadmap
- [ ] Unit & Feature Testing (PHPUnit)
- [ ] Queues for background PDF generation and email sending
- [ ] Scheduled Tasks for low-stock alerts
- [ ] Race condition prevention with database-level locking

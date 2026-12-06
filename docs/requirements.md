# POS System – Software Requirements Specification

**Project Title:** Web-Based Point of Sale and Inventory Management System with Role-Based Access Control

**Backend:** Laravel 12 / PHP  
**Frontend:** Blade, Bootstrap, JavaScript  
**Database:** MySQL  
**Version:** 1.0

---

## 1. Introduction

### 1.1 Purpose

The purpose of this project is to develop a web-based Point of Sale (POS) and Inventory Management System that helps businesses manage sales, products, inventory, purchases, customers, suppliers and reports through a centralized application.

### 1.2 Problem Statement

Many small and medium-sized businesses manage sales and inventory using manual records or disconnected applications. This can cause calculation errors, inaccurate stock records, difficulties tracking transactions and delays in generating reports.

The proposed system aims to improve accuracy, efficiency and accountability through centralized data management and role-based access control.

### 1.3 Project Objectives

- Automate daily sales transactions.
- Maintain accurate product and stock records.
- Manage purchases and suppliers.
- Manage customer information.
- Provide role-based access for Admin, Manager and Cashier.
- Generate invoices and business reports.
- Maintain transaction history and audit logs.
- Improve data consistency and security.

---

## 2. Project Scope

### 2.1 In-Scope Features

1. User authentication and authorization.
2. User and role management.
3. Product and category management.
4. Supplier management.
5. Customer management.
6. Purchase management.
7. Inventory tracking.
8. Point of Sale (POS).
9. Payment recording.
10. Invoice generation.
11. Sales returns.
12. Reports and dashboard.
13. Audit logging.

### 2.2 Out-of-Scope Features

The following features are excluded from the initial version:

- AI-based sales prediction.
- Facial recognition.
- Real payment gateway integration.
- Cryptocurrency payments.
- Mobile applications.
- Microservices architecture.
- Multi-country tax engine.
- Complex enterprise accounting.

---

## 3. System Actors

### 3.1 Administrator

Responsible for overall system administration, users, roles, products, inventory, transactions and reports.

### 3.2 Manager

Responsible for operational management, products, suppliers, purchases, inventory, customers and business reports.

### 3.3 Cashier

Responsible for customer sales, product selection, payment processing and invoice generation.

### 3.4 Customer

A business record associated with sales. A customer does not require a login account in the initial version.

### 3.5 Supplier

A business record associated with purchases. A supplier does not require a login account.

---

## 4. Functional Requirements

### 4.1 Authentication and User Management

| ID | Requirement |
|---|---|
| FR-001 | The system shall allow registered users to log in. |
| FR-002 | The system shall allow authenticated users to log out. |
| FR-003 | The system shall validate user credentials. |
| FR-004 | The system shall prevent inactive users from logging in. |
| FR-005 | The Admin shall manage system users. |
| FR-006 | The Admin shall assign a primary role to each user. |
| FR-007 | The system shall restrict features according to user roles. |

### 4.2 Product and Category Management

| ID | Requirement |
|---|---|
| FR-008 | Authorized users shall create products. |
| FR-009 | Authorized users shall update product information. |
| FR-010 | Authorized users shall deactivate products. |
| FR-011 | The system shall maintain unique product SKUs. |
| FR-012 | The system shall support optional unique barcodes. |
| FR-013 | Each product shall belong to a category. |
| FR-014 | Authorized users shall manage product categories. |
| FR-015 | The system shall display current stock quantities. |

### 4.3 Supplier and Purchase Management

| ID | Requirement |
|---|---|
| FR-016 | Authorized users shall register suppliers. |
| FR-017 | Authorized users shall update supplier information. |
| FR-018 | Authorized users shall deactivate suppliers. |
| FR-019 | Authorized users shall create purchase records. |
| FR-020 | The system shall record purchased products and quantities. |
| FR-021 | The system shall increase stock after a purchase is completed. |
| FR-022 | The system shall maintain purchase history. |

### 4.4 Customer Management

| ID | Requirement |
|---|---|
| FR-023 | Authorized users shall register customers. |
| FR-024 | Authorized users shall update customer information. |
| FR-025 | The system shall support walk-in customers. |
| FR-026 | The system shall maintain customer sales history. |

### 4.5 Inventory Management

| ID | Requirement |
|---|---|
| FR-027 | The system shall maintain current stock quantities. |
| FR-028 | The system shall record every stock movement. |
| FR-029 | The system shall decrease stock after a completed sale. |
| FR-030 | The system shall increase stock after an approved return. |
| FR-031 | Authorized Admins and Managers shall adjust stock manually. |
| FR-032 | The system shall identify products below minimum stock levels. |
| FR-033 | Cashiers shall not directly modify inventory quantities. |

### 4.6 POS and Sales Management

| ID | Requirement |
|---|---|
| FR-034 | Authorized users shall create sales transactions. |
| FR-035 | Cashiers shall search products by name, SKU or barcode. |
| FR-036 | The system shall allow multiple products in a sale. |
| FR-037 | The system shall calculate subtotals and totals. |
| FR-038 | The system shall support authorized discounts. |
| FR-039 | The system shall calculate configurable tax amounts. |
| FR-040 | The system shall verify stock availability before completing a sale. |
| FR-041 | The system shall save completed sales and their items. |
| FR-042 | The system shall maintain sales history. |

### 4.7 Payment and Invoice Management

| ID | Requirement |
|---|---|
| FR-043 | The system shall record cash payments. |
| FR-044 | The system shall support card and bank transfer payment records. |
| FR-045 | The system shall record the payment amount and method. |
| FR-046 | The system shall generate a unique invoice for each completed sale. |
| FR-047 | Users shall view and print invoices. |
| FR-048 | The system shall calculate cash change where applicable. |

### 4.8 Returns Management

| ID | Requirement |
|---|---|
| FR-049 | Authorized users shall create return records against existing sales. |
| FR-050 | The system shall validate returned quantities. |
| FR-051 | The system shall prevent returning more than the remaining purchased quantity. |
| FR-052 | Approved returns shall update inventory. |
| FR-053 | The system shall maintain return history. |

### 4.9 Reports and Audit Logs

| ID | Requirement |
|---|---|
| FR-054 | Authorized users shall view sales reports. |
| FR-055 | Authorized users shall view purchase reports. |
| FR-056 | Authorized users shall view inventory reports. |
| FR-057 | The system shall identify low-stock products. |
| FR-058 | The system shall record important administrative actions. |
| FR-059 | The system shall maintain transaction history for auditing. |

---

## 5. Non-Functional Requirements

| ID | Requirement |
|---|---|
| NFR-001 | The system shall provide authenticated access to protected features. |
| NFR-002 | Passwords shall be securely hashed. |
| NFR-003 | The system shall enforce authorization on the server side. |
| NFR-004 | The system shall validate user input. |
| NFR-005 | The system shall maintain database consistency during transactions. |
| NFR-006 | The system shall prevent negative stock quantities. |
| NFR-007 | The interface shall be usable on desktop and tablet screens. |
| NFR-008 | The system shall provide understandable error messages. |
| NFR-009 | The application shall use a relational MySQL database. |
| NFR-010 | The application shall maintain transaction and audit history. |
| NFR-011 | The source code shall follow consistent naming and development conventions. |
| NFR-012 | The system shall support maintainable and modular development. |

---

## 6. Core Business Rules

1. Every product must belong to a category.
2. Each product must have a unique SKU.
3. Product prices and transaction totals cannot be negative.
4. Stock quantities cannot become negative.
5. Every completed purchase increases stock.
6. Every completed sale decreases stock.
7. Every approved return increases stock.
8. Every stock movement must create an inventory transaction record.
9. Cashiers cannot manually adjust inventory.
10. Every completed sale must have at least one sale item.
11. Every completed sale must have a corresponding payment record.
12. Every completed sale must have a unique invoice.
13. A return must reference an existing sale.
14. Returned quantities cannot exceed the remaining purchased quantities.
15. Historical business records must be preserved.
16. Sales, payments, invoices and stock updates must remain consistent.

---

## 7. Main System Workflows

### 7.1 Purchase Workflow

1. Manager selects a supplier.
2. Manager adds products and quantities.
3. System calculates purchase totals.
4. Manager confirms the purchase.
5. System records the purchase and purchase items.
6. System increases product stock.
7. System records inventory transactions.

### 7.2 Sales Workflow

1. Cashier logs in.
2. Cashier searches and selects products.
3. Cashier adds products to the cart.
4. System checks stock availability.
5. System calculates subtotal, discount, tax and total.
6. Cashier selects the customer or walk-in option.
7. Cashier records payment.
8. System saves the sale, sale items, payment and invoice.
9. System decreases stock.
10. System records inventory and audit transactions.
11. Cashier views or prints the invoice.

### 7.3 Return Workflow

1. Authorized user selects an existing sale.
2. System displays purchased items.
3. User selects items and quantities to return.
4. System validates remaining returnable quantities.
5. Authorized user confirms the return.
6. System records the return.
7. System increases stock for approved restockable items.
8. System records the inventory transaction.

---

## 8. Data Integrity Requirements

The system shall use database transactions for critical business operations.

A completed sale shall save its related sale items, payment, invoice and stock changes consistently.

If an operation fails, the database transaction shall roll back so that incomplete sales or inconsistent inventory records are not retained.

The system shall use foreign keys, unique constraints and appropriate validation to protect data integrity.

---

## 9. Assumptions and Constraints

- The initial system is designed for a single business location.
- Each user has one primary role.
- Customers and suppliers do not require login accounts.
- One payment record is supported per sale in the initial version.
- MySQL is the primary database.
- Laravel 12 is the backend framework.
- Tax rates and discount limits must be configurable.
- The system is initially developed and tested in a local XAMPP environment.

---

## 10. MVP Implementation Priority

| Priority | Module |
|---|---|
| 1 | Authentication |
| 2 | Role-Based Access Control |
| 3 | Categories and Products |
| 4 | Suppliers |
| 5 | Purchases |
| 6 | Inventory |
| 7 | Customers |
| 8 | POS and Sales |
| 9 | Payments and Invoices |
| 10 | Returns |
| 11 | Reports |
| 12 | Audit Logs |

---

## 11. Acceptance Criteria

The initial system will be considered functionally acceptable when:

1. Admin, Manager and Cashier can log in with appropriate permissions.
2. Users cannot access unauthorized modules.
3. Products and categories can be managed.
4. Purchases correctly increase stock.
5. Completed sales correctly decrease stock.
6. The system prevents sales that exceed available stock.
7. Payments and invoices are recorded correctly.
8. Approved returns correctly update stock.
9. Reports display consistent transaction information.
10. Important activities are recorded in audit logs.

---

**Document Status:** Initial requirements baseline – Version 1.0
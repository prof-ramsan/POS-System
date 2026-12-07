# POS System – Database Design

**Document:** Database Design Specification  
**Version:** 1.0  
**Status:** Proposed – Pending Review

## 1. Introduction

This document defines the proposed database structure for the Web-Based Point of Sale (POS) and Inventory Management System.

**Database:** MySQL  
**Framework:** Laravel 12  
**Character set:** utf8mb4

The initial system supports one business location and three user roles: Admin, Manager and Cashier.

## 2. Database Design Principles

1. Use primary keys and foreign keys to maintain relationships.
2. Use unique constraints for SKU, barcode and transaction numbers.
3. Use `DECIMAL(12,2)` for monetary values.
4. Use integer quantities for retail stock.
5. Preserve completed transaction records.
6. Use database transactions for sales, purchases and returns.
7. Record every stock movement in `inventory_transactions`.
8. Deactivate historical records instead of physically deleting them.
9. Store transaction-time prices and discounts so historical records remain accurate.

## 3. Database Tables

### 3.1 roles

Stores system roles.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| name | VARCHAR(50) | Unique, not null |
| description | VARCHAR(255) | Nullable |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Initial records: Admin, Manager, Cashier.


### 3.2 role_discount_limits

Stores the maximum discount allowed for each role and discount type.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| role_id | BIGINT | FK → roles.id |
| discount_type | VARCHAR(20) | Not null |
| maximum_value | DECIMAL(12,2) | Not null |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Unique constraint: (role_id, discount_type).



### 3.3 users

Stores system users.

**Existing Laravel migrations already create this table and add role information. Preserve them.**

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| role_id | BIGINT | Foreign key → roles.id |
| name | VARCHAR(255) | Not null |
| email | VARCHAR(255) | Unique |
| password | VARCHAR(255) | Hashed |
| status | VARCHAR(20) | Default active |
| email_verified_at | TIMESTAMP | Nullable |
| remember_token | VARCHAR(100) | Nullable |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

The existing migration also includes Laravel's password reset and session tables.

### 3.4 categories

Stores product categories.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| name | VARCHAR(100) | Unique, not null |
| description | TEXT | Nullable |
| status | VARCHAR(20) | Default active |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### 3.5 products

Stores product details and current stock.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| category_id | BIGINT | FK → categories.id |
| name | VARCHAR(255) | Not null |
| sku | VARCHAR(100) | Unique |
| barcode | VARCHAR(100) | Unique, nullable |
| description | TEXT | Nullable |
| cost_price | DECIMAL(12,2) | Not null |
| selling_price | DECIMAL(12,2) | Not null |
| stock_quantity | INT UNSIGNED | Default 0 |
| minimum_stock | INT UNSIGNED | Default 0 |
| status | VARCHAR(20) | Default active |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Products with transaction history should be deactivated rather than deleted.

### 3.6 customers

Stores customer information. A customer account is not required to make a sale.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| name | VARCHAR(255) | Not null |
| phone | VARCHAR(30) | Nullable |
| email | VARCHAR(255) | Nullable |
| address | TEXT | Nullable |
| status | VARCHAR(20) | Default active |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### 3.7 suppliers

Stores supplier information.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| name | VARCHAR(255) | Not null |
| company_name | VARCHAR(255) | Nullable |
| phone | VARCHAR(30) | Nullable |
| email | VARCHAR(255) | Nullable |
| address | TEXT | Nullable |
| status | VARCHAR(20) | Default active |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### 3.8 purchases

Stores purchase transactions from suppliers.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| supplier_id | BIGINT | FK → suppliers.id |
| user_id | BIGINT | FK → users.id |
| purchase_number | VARCHAR(50) | Unique |
| purchase_date | DATETIME | Not null |
| subtotal | DECIMAL(12,2) | Not null |
| discount_amount | DECIMAL(12,2) | Default 0 |
| tax_amount | DECIMAL(12,2) | Default 0 |
| total | DECIMAL(12,2) | Not null |
| status | VARCHAR(20) | Not null |
| notes | TEXT | Nullable |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Stock increases only when a purchase is completed.

### 3.9 purchase_items

Stores individual products in a purchase.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| purchase_id | BIGINT | FK → purchases.id |
| product_id | BIGINT | FK → products.id |
| quantity | INT UNSIGNED | Not null |
| unit_cost | DECIMAL(12,2) | Not null |
| total | DECIMAL(12,2) | Not null |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### 3.10 sales

Stores sales transactions.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| customer_id | BIGINT | FK → customers.id, nullable |
| user_id | BIGINT | FK → users.id |
| sale_number | VARCHAR(50) | Unique |
| sale_date | DATETIME | Not null |
| subtotal | DECIMAL(12,2) | Not null |
| discount_type | VARCHAR(20) | Nullable |
| discount_value | DECIMAL(12,2) | Default 0 |
| discount_amount | DECIMAL(12,2) | Default 0 |
| tax_rate | DECIMAL(7,4) | Default 0 |
| tax_amount | DECIMAL(12,2) | Default 0 |
| total | DECIMAL(12,2) | Not null |
| status | VARCHAR(20) | Not null |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

A walk-in sale may have a null `customer_id`.

A completed sale decreases stock. Sale completion, payment creation, invoice creation and stock updates must be handled atomically.

### 3.11 sale_items

Stores products sold in each sale.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| sale_id | BIGINT | FK → sales.id |
| product_id | BIGINT | FK → products.id |
| quantity | INT UNSIGNED | Not null |
| unit_price | DECIMAL(12,2) | Not null |
| discount_amount | DECIMAL(12,2) | Default 0 |
| total | DECIMAL(12,2) | Not null |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

The unit price is stored as a transaction-time snapshot. Later product price changes must not affect old sales.

### 3.12 payments

Stores payment information. One sale has one payment in the initial version.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| sale_id | BIGINT | FK → sales.id, Unique |
| payment_method | VARCHAR(30) | Not null |
| amount_received | DECIMAL(12,2) | Not null |
| amount_applied | DECIMAL(12,2) | Not null |
| change_amount | DECIMAL(12,2) | Default 0 |
| reference | VARCHAR(100) | Nullable |
| payment_date | DATETIME | Not null |
| status | VARCHAR(20) | Not null |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Payment methods: Cash, Card, Bank Transfer and Other.

For cash, the amount received may exceed the amount applied. The difference is the change.

For non-cash payments, the amount received and amount applied must match.

### 3.13 invoices

Stores invoice information.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| sale_id | BIGINT | FK → sales.id, Unique |
| invoice_number | VARCHAR(50) | Unique |
| issued_at | DATETIME | Not null |
| status | VARCHAR(20) | Not null |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Each completed sale generates one invoice. Invoice numbers must never be reused.

### 3.14 inventory_transactions

Maintains the stock movement history.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| product_id | BIGINT | FK → products.id |
| user_id | BIGINT | FK → users.id |
| type | VARCHAR(30) | Not null |
| quantity | INT | Signed quantity |
| balance_after | INT UNSIGNED | Not null |
| reference_type | VARCHAR(50) | Nullable |
| reference_id | BIGINT | Nullable |
| notes | TEXT | Nullable |
| created_at | TIMESTAMP | |

Transaction types include:

- Purchase
- Sale
- Sale Return
- Stock Adjustment

Positive quantities increase stock; negative quantities decrease stock.

The reference fields identify the related transaction, such as a purchase, sale or return.

### 3.15 returns

Stores return requests and their approval/refund information.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| sale_id | BIGINT | FK → sales.id, Unique |
| user_id | BIGINT | FK → users.id; requester |
| approved_by | BIGINT | FK → users.id, nullable |
| return_number | VARCHAR(50) | Unique |
| return_date | DATETIME | Not null |
| approved_at | DATETIME | Nullable |
| reason | TEXT | Not null |
| total | DECIMAL(12,2) | Not null |
| refund_amount | DECIMAL(12,2) | Default 0 |
| refund_method | VARCHAR(30) | Nullable |
| status | VARCHAR(20) | Not null |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Return statuses: Pending, Approved, Rejected and Refunded.

Cashiers may request returns. Only Managers and Admins may approve or reject them and record refunds.

### 3.16 return_items

Stores the products included in a return.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| return_id | BIGINT | FK → returns.id |
| sale_item_id | BIGINT | FK → sale_items.id |
| product_id | BIGINT | FK → products.id |
| quantity | INT UNSIGNED | Not null |
| unit_price | DECIMAL(12,2) | Not null |
| total | DECIMAL(12,2) | Not null |
| restockable | BOOLEAN | Default true |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

The returned quantity must not exceed the quantity originally purchased minus quantities already returned.

Approved, restockable returns increase stock.

### 3.17 audit_logs

Records important system activities.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| user_id | BIGINT | FK → users.id, nullable |
| action | VARCHAR(100) | Not null |
| module | VARCHAR(100) | Not null |
| record_type | VARCHAR(100) | Nullable |
| record_id | BIGINT | Nullable |
| old_values | JSON | Nullable |
| new_values | JSON | Nullable |
| ip_address | VARCHAR(45) | Nullable |
| created_at | TIMESTAMP | |

Examples: user creation, product price changes, stock adjustments, completed sales and approved returns.

Audit records should not be casually deleted.

### 3.18 settings

Stores configurable system settings.

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| key | VARCHAR(100) | Unique, not null |
| value | TEXT | Nullable |
| description | VARCHAR(255) | Nullable |
| updated_by | BIGINT | FK → users.id, nullable |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Examples:

- Tax rate
- Currency
- Business name
- Business address
- Business contact details

Only authorized users may change system settings.

## 4. Main Relationships

| Parent | Child | Relationship |
|---|---|---|
| roles | users | One-to-many |
| categories | products | One-to-many |
| suppliers | purchases | One-to-many |
| users | purchases | One-to-many |
| purchases | purchase_items | One-to-many |
| products | purchase_items | One-to-many |
| customers | sales | One-to-many |
| users | sales | One-to-many |
| sales | sale_items | One-to-many |
| products | sale_items | One-to-many |
| sales | payments | One-to-one |
| sales | invoices | One-to-one |
| products | inventory_transactions | One-to-many |
| users | inventory_transactions | One-to-many |
| sales | returns | One-to-zero-or-one |
| returns | return_items | One-to-many |
| sale_items | return_items | One-to-many |
| products | return_items | One-to-many |
| users | audit_logs | One-to-many |
| roles | role_discount_limits | One-to-many|

## 5. ER Diagram

```mermaid
erDiagram
    ROLES ||--o{ USERS : assigns
    ROLES ||--o{ ROLE_DISCOUNT_LIMITS : configures
    CATEGORIES ||--o{ PRODUCTS : contains

    SUPPLIERS ||--o{ PURCHASES : supplies
    USERS ||--o{ PURCHASES : creates
    PURCHASES ||--|{ PURCHASE_ITEMS : contains
    PRODUCTS ||--o{ PURCHASE_ITEMS : purchased

    CUSTOMERS o|--o{ SALES : makes
    USERS ||--o{ SALES : processes
    SALES ||--|{ SALE_ITEMS : contains
    PRODUCTS ||--o{ SALE_ITEMS : sold

    SALES ||--o| PAYMENTS : receives
    SALES ||--o| INVOICES : generates

    PRODUCTS ||--o{ INVENTORY_TRANSACTIONS : tracks
    USERS ||--o{ INVENTORY_TRANSACTIONS : records

    SALES ||--o| RETURNS : has
    RETURNS ||--|{ RETURN_ITEMS : contains
    SALE_ITEMS ||--o{ RETURN_ITEMS : returned
    PRODUCTS ||--o{ RETURN_ITEMS : references

    USERS o|--o{ AUDIT_LOGS : performs
    USERS o|--o{ SETTINGS : updates
```

## 6. Foreign Key and Deletion Rules

1. A role cannot be deleted while users are assigned to it.
2. A category cannot be deleted while products reference it.
3. Products with transaction history must be deactivated instead of deleted.
4. Suppliers and customers with transaction history should be deactivated instead of deleted.
5. Completed purchases and sales must not be physically deleted.
6. Purchase and sale item history must be preserved.
7. A user referenced by historical transactions should not be physically deleted.
8. Audit logs should remain available for accountability.
9. Use restrictive foreign keys for important historical records.
10. Use cascading deletion only for dependent records when the parent is safely removable and has no protected transaction history.

## 7. Important Business Constraints

- SKU must be unique.
- Barcode must be unique when provided.
- Product prices cannot be negative.
- Stock must never become negative, including through manual stock adjustments by Admin or Manager.
- Purchase completion increases stock.
- Sale completion decreases stock.
- Approved restockable returns increase stock.
- Every stock movement creates an inventory transaction.
- Payment amount applied must equal the completed sale total.
- Cash change must equal amount received minus amount applied.
- Each sale has at most one payment and one invoice.
- Invoice, purchase, sale and return numbers must be unique.
- Return quantities cannot exceed the remaining purchased quantities.
- Discount and tax values must be validated by the backend.
- Sale and stock updates must be performed atomically.

## 8. Transaction Integrity

The following operations must use Laravel database transactions:

### Purchase completion
1. Validate purchase and purchase items.
2. Lock affected product records.
3. Increase stock quantities.
4. Create inventory transaction records.
5. Mark the purchase completed.
6. Commit the transaction.

### Sale completion
1. Validate the cart and discount.
2. Lock affected product records.
3. Verify sufficient stock.
4. Calculate subtotal, discount, tax and total.
5. Create the sale and sale items.
6. Record the payment.
7. Generate the invoice.
8. Decrease stock and record inventory transactions.
9. Commit the transaction.

If any operation fails, roll back the entire transaction.

### Return approval
1. Verify the return request.
2. Verify the remaining returnable quantity.
3. Record approval.
4. Increase stock for restockable items.
5. Record inventory transactions.
6. Record the refund amount and method.
7. Commit the transaction.

## 9. Implementation Notes

- The existing `roles` and `users` migrations must be preserved.
- The proposed schema must be reviewed before creating migrations.
- Use Laravel Eloquent relationships and validation.
- Use database indexes for frequently searched fields and foreign keys.
- Use database transactions and row locking for stock-sensitive operations.
- Do not use `migrate:fresh` on the existing development database.
- Do not hard-delete completed transaction records.

## 10. Document Status

**Version:** 1.0  
**Status:** Proposed – Pending Review  
**Next phase:** Review and finalize the database design, then create Laravel migrations.
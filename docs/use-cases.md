# POS System – Use Case Analysis

## 1. Introduction

This document describes the use cases and role-based permissions of the Web-Based Point of Sale (POS) and Inventory Management System.

It identifies how Admin, Manager, and Cashier users interact with the system.

## 2. Actors

### 2.1 Admin
The Admin has full system access and is responsible for overall system administration.

Responsibilities:
- Manage system users and roles.
- Manage products and categories.
- Manage suppliers and customers.
- Manage purchases and inventory.
- View and manage sales and returns.
- Access reports and audit logs.
- Configure system settings.

### 2.2 Manager
The Manager handles daily business operations.

Responsibilities:
- Manage products and categories.
- Manage suppliers and customers.
- Create and manage purchases.
- Monitor inventory and perform stock adjustments.
- View sales and process authorized returns.
- Access operational reports.

### 2.3 Cashier
The Cashier handles customer transactions.

Responsibilities:
- Access the POS interface.
- Search and select products.
- Create and complete sales.
- Record payments.
- Generate and print invoices.
- View personal sales history.
- Request or process returns within assigned permissions.

### 2.4 Customer
A customer is a business record associated with sales. Customer login is not included in the initial version.

### 2.5 Supplier
A supplier is a business record associated with purchases. Supplier login is not included in the initial version.

## 3. Role-Permission Matrix

| Function | Admin | Manager | Cashier |
|---|---|---|---|
| Login / Logout | Yes | Yes | Yes |
| Manage Users | Yes | No | No |
| Manage Roles | Yes | No | No |
| Manage Products | Yes | Yes | View |
| Manage Categories | Yes | Yes | View |
| Manage Suppliers | Yes | Yes | No |
| Manage Purchases | Yes | Yes | No |
| View Inventory | Yes | Yes | Limited |
| Adjust Stock | Yes | Yes | No |
| Manage Customers | Yes | Yes | Yes |
| Process Sales | Yes | Yes | Yes |
| Record Payments | Yes | Yes | Yes |
| Generate Invoices | Yes | Yes | Yes |
| Process Returns | Yes | Yes | Limited |
| View All Sales | Yes | Yes | No |
| View Own Sales | Yes | Yes | Yes |
| View Reports | Yes | Yes | Own sales only |
| View Audit Logs | Yes | No | No |
| Manage Settings | Yes | No | No |

Note: "Limited" means the action is subject to additional restrictions, such as return approval or access to only permitted records. Detailed rules must be enforced by the backend.

## 4. Main Use Cases

### 4.1 Authentication and User Management
- UC-01: Login
- UC-02: Logout
- UC-03: Manage Users
- UC-04: Assign User Roles

### 4.2 Product and Category Management
- UC-05: View Products
- UC-06: Create Product
- UC-07: Update Product
- UC-08: Deactivate Product
- UC-09: Manage Categories

### 4.3 Supplier and Purchase Management
- UC-10: Manage Suppliers
- UC-11: Create Purchase
- UC-12: View Purchase History
- UC-13: Update Inventory After Purchase

### 4.4 Customer Management
- UC-14: Register Customer
- UC-15: Update Customer
- UC-16: Search Customer

### 4.5 Inventory Management
- UC-17: View Stock
- UC-18: Adjust Stock
- UC-19: View Inventory Transactions
- UC-20: Identify Low Stock Products

### 4.6 Sales and POS
- UC-21: Search Products
- UC-22: Add Products to Cart
- UC-23: Update Cart
- UC-24: Calculate Sale Total
- UC-25: Apply Discount
- UC-26: Select Customer
- UC-27: Complete Sale
- UC-28: Record Payment
- UC-29: Generate Invoice
- UC-30: Print Invoice

### 4.7 Returns and Reports
- UC-31: Cashier, Manager or Admin requests a return.
- UC-32: Manager or Admin approves or rejects a return.
- UC-33: System updates inventory after an approved, restockable return.
- UC-34: Manager or Admin records the refund amount and refund method.
- UC-35: View Inventory Reports
- UC-36: View Audit Logs

## 5. Detailed Use Case Descriptions

### UC-01: Login

**Primary Actor:** Admin, Manager, Cashier

**Preconditions:**
- User account exists.
- User account is active.

**Main Flow:**
1. User opens the login page.
2. User enters email and password.
3. System validates the credentials.
4. System checks account status.
5. System authenticates the user.
6. System redirects the user to the appropriate dashboard.

**Alternative Flow:**
- Invalid credentials: display an error message.
- Inactive account: deny access.

**Postcondition:** User is authenticated.

### UC-03: Manage Users

**Primary Actor:** Admin

**Preconditions:** Admin is authenticated.

**Main Flow:**
1. Admin opens User Management.
2. System displays the user list.
3. Admin creates or updates a user.
4. Admin assigns a role.
5. System validates the information.
6. System saves the changes.

**Postcondition:** User information is updated.

### UC-11: Create Purchase

**Primary Actor:** Admin, Manager

**Preconditions:**
- User is authenticated.
- Supplier exists.
- Products exist.

**Main Flow:**
1. User opens Purchase Management.
2. User selects a supplier.
3. User adds products and quantities.
4. System calculates purchase totals.
5. User confirms the purchase.
6. System saves the purchase and purchase items.
7. System increases product stock.
8. System records inventory transactions.

**Postcondition:** Purchase is recorded and stock is updated.

### UC-18: Adjust Stock

**Primary Actor:** Admin, Manager

**Preconditions:** User has stock adjustment permission.

**Main Flow:**
1. User opens Inventory Management.
2. User selects a product.
3. User enters the adjustment quantity and reason.
4. System validates the adjustment.
5. System updates the stock quantity.
6. System records an inventory transaction.

**Alternative Flow:**
- Invalid quantity: reject the adjustment.
- Insufficient stock for a reduction: reject the adjustment.

**Postcondition:** Stock balance and transaction history are updated.

### UC-27: Complete Sale

**Primary Actor:** Admin, Manager, Cashier

**Preconditions:**
- User is authenticated.
- Products are active.
- Sufficient stock is available.

**Main Flow:**
1. User opens the POS screen.
2. User searches for products.
3. User adds products to the cart.
4. User enters quantities.
5. System validates stock availability.
6. System calculates subtotal, discount, tax, and total.
7. User selects a customer or continues as a walk-in customer.
8. User confirms the sale.
9. System records the sale and sale items.
10. System records payment.
11. System decreases product stock.
12. System records inventory transactions.
13. System generates an invoice.
14. System records the important action in the audit log.

**Alternative Flow:**
- Insufficient stock: prevent sale completion.
- Invalid discount: reject the discount.
- Payment failure: do not complete the sale.
- Database error: roll back all sale-related changes.

**Postcondition:** Sale, payment, invoice, and inventory changes are saved consistently.

### UC-31: Request Return

**Primary Actor:** Cashier, Manager, Admin

**Preconditions:**
- Original sale exists.
- Sale item exists.
- Requested return quantity is valid.

**Main Flow:**
1. User searches for the original sale.
2. User selects the item to return.
3. User enters the return quantity and reason.
4. System validates the original purchased quantity and previous returns.
5. System records the return request.
6. An authorized user approves or rejects the request.
7. For an approved and restockable item, system increases stock.
8. System records the inventory transaction.

**Postcondition:** Return status and relevant inventory records are updated.


## 6. Important Authorization Rules

1. Only Admin can manage user accounts and roles.
2. Only Admin can access audit logs and system settings.
3. Manager and Admin can manage purchases.
4. Cashier cannot directly adjust inventory.
5. Cashier can only access their permitted sales records.
6. All users must be authenticated before accessing protected pages.
7. Backend authorization must enforce permissions; hiding buttons in the frontend is not sufficient.
8. Inactive users cannot access the system.
9. Sensitive operations must be recorded in audit logs.
10. Cashiers can request returns but cannot approve them.
11. Only Manager and Admin can approve or reject returns.
12. Only Manager and Admin can record refunds.
13. Cashiers can apply discounts within the configured cashier limit.
14. Manager and Admin can apply discounts within their higher configured limits.
15. The system must validate discount limits on the backend.


## 7. Data Integrity Rules

1. A sale must contain at least one sale item.
2. A sale cannot be completed without valid payment.
3. Product stock cannot become negative through normal operations.
4. Every stock movement must create an inventory transaction.
5. Returned quantity cannot exceed the remaining returnable quantity.
6. Sale, sale items, payment, inventory changes, and invoice creation must be handled within one database transaction.
7. Failed operations must not leave partially completed transactions.

## 8. UML Use Case Diagram

```mermaid
flowchart LR
    Admin[Admin]
    Manager[Manager]
    Cashier[Cashier]

    subgraph POS["POS and Inventory Management System"]
        UC1((Login / Logout))
        UC2((Manage Users and Roles))
        UC3((Manage Products and Categories))
        UC4((Manage Suppliers))
        UC5((Manage Purchases))
        UC6((Manage Inventory))
        UC7((Manage Customers))
        UC8((Process Sales))
        UC9((Record Payments))
        UC10((Generate Invoices))
        UC11((Process Returns))
        UC12((View Reports))
        UC13((View Audit Logs))
        UC14((Manage Settings))
    end

    Admin --> UC1
    Admin --> UC2
    Admin --> UC3
    Admin --> UC4
    Admin --> UC5
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13
    Admin --> UC14

    Manager --> UC1
    Manager --> UC3
    Manager --> UC4
    Manager --> UC5
    Manager --> UC6
    Manager --> UC7
    Manager --> UC8
    Manager --> UC11
    Manager --> UC12

    Cashier --> UC1
    Cashier --> UC3
    Cashier --> UC7
    Cashier --> UC8
    Cashier --> UC9
    Cashier --> UC10
    Cashier --> UC11
    Cashier --> UC12
```

## 9. Assumptions and Decisions to Confirm

1. Each user has one primary role.
2. Customers and suppliers do not have login accounts in the initial version.
3. The system initially supports one business location.
4. Cashiers may process returns only within the configured permission rules.
5. Return approval and refund handling must be finalized before implementation.
6. Discount limits are configurable.
7. Tax rules are configurable.
8. All role permissions are checked on the backend.
9. Returns require approval by Manager or Admin.
10. Approved refunds must record the refund amount and method.
11. Discount limits are configurable according to user roles.

## 10. Conclusion

This document defines the main system actors, use cases, authorization boundaries, and business workflows.

It will serve as a reference for designing the database, implementing Laravel authorization, and developing the POS modules.
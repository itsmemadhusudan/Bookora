# Bookora — Complete Development Plan

**Project Name:** Bookora  
**Project Root:** `E:\Bookora`  
**Database Name:** `bookora`  
**Project Type:** PHP & MySQL/MariaDB Web Application  
**Architecture:** Multi-Vendor E-commerce Platform  
**Payment Method:** Cash on Delivery (COD)  
**User Roles:** Superadmin, Seller, Buyer  
**Book Types:** New and Used Books

---

## Current Environment Status

Verified on 27 Dec 2026 from the local XAMPP setup:

| Item | Current Status |
| ---- | -------------- |
| Project folder | `E:\Bookora` |
| Project files | Plan document only. Application code has not been created yet. |
| Database | Empty database `bookora` already exists |
| Database engine | MariaDB 10.4.32 (XAMPP MySQL-compatible server) |
| Character set | `utf8mb4` / `utf8mb4_general_ci` |
| Tables | None yet. Schema still needs to be created. |
| PHP | 8.2.12 |
| Apache | 2.4.58 |
| Web root | `C:\xampp\htdocs` |

**Database note:** The live database name is `bookora`. On this Windows XAMPP/MariaDB install the schema appears in lowercase. Application configuration must connect to `bookora`.

**Local URL after setup:** serve Bookora from `E:\Bookora` through Apache, or map a virtual host / copy the project into `C:\xampp\htdocs`. Recommended local URL: `http://localhost/Bookora` after the project is placed or aliased for Apache.

**Build execution file:** follow `bookora-build-plan.md` for the step-by-step coding order.

---

## 1. Project Overview

**Bookora** is a multi-vendor online book marketplace where multiple sellers can register, upload books, manage their inventory, and sell their products through a single platform.

All application data for Bookora is stored in the `bookora` database.

Buyers can browse books without logging in. However, they must register or log in to add books to their cart and place orders.

The Superadmin controls the complete platform, including seller verification, book approval, commission management, order monitoring, categories, users, and overall system settings.

The platform will support multiple sellers in a single shopping cart. When a buyer purchases books from different sellers, the system will create one parent order and separate seller-wise suborders.

### Main Objectives

- Build a centralized online marketplace for new and used books.
- Allow multiple sellers to sell books independently.
- Provide a simple book-searching and purchasing experience.
- Maintain seller-wise inventory and delivery charges.
- Automatically calculate platform commissions.
- Allow Superadmin to approve sellers and uploaded books.
- Manage orders and Cash on Delivery payments.
- Provide separate dashboards for Superadmin, Sellers, and Buyers.

## 2. Technology Stack

| Component               | Technology                                      |
| ----------------------- | ----------------------------------------------- |
| Project name            | Bookora                                         |
| Backend                 | Core PHP 8.2.12 (XAMPP)                         |
| Database                | MariaDB 10.4.32, database `bookora`             |
| Frontend                | HTML5 and Core CSS                              |
| CSS rule                | Each page has its own CSS file                  |
| JavaScript              | Core JavaScript / AJAX                          |
| Database Connection     | PHP PDO                                         |
| Authentication          | PHP Sessions                                    |
| Icons                   | Inline SVG or simple CSS icons                  |
| Server                  | Apache 2.4.58                                   |
| Development Environment | XAMPP                                           |
| Version Control         | Git & GitHub                                    |

**Development approach:** Bookora uses Core PHP and Core CSS with a structured, modular architecture. Layout, colors, spacing, and responsive behavior are written in plain CSS.

**Database connection target:**

```php
$host = '127.0.0.1';
$dbname = 'bookora';
$charset = 'utf8mb4';
```

Use the local XAMPP MySQL user for development. Keep credentials in environment configuration and out of public source control.

## 3. User Roles and Permissions

The platform will have three main user roles.

### 3.1 Superadmin

The Superadmin has complete control over the platform.

**Dashboard features:**

- View total registered users.
- View total approved and pending sellers.
- View total uploaded books.
- View pending book approvals.
- View total orders.
- View total sales value.
- View platform commission.
- View seller-wise sales.
- View order and delivery statistics.

**Management features:**

- Manage buyers.
- Manage sellers.
- Approve or reject seller registrations.
- Approve or reject uploaded books.
- Manage book categories.
- Manage all books.
- Manage orders.
- Manage seller-wise suborders.
- Manage commission percentages.
- Manage platform delivery settings.
- View COD collection records.
- Manage banners and homepage content.
- Manage website settings.
- View reports.
- Manage notifications.
- View audit logs.

### 3.2 Seller

Sellers can manage their own books and sales.

**Seller dashboard features:**

- View total uploaded books.
- View approved books.
- View pending books.
- View rejected books.
- View total orders.
- View pending orders.
- View completed orders.
- View total sales.
- View platform commission.
- View estimated seller earnings.

**Seller management features:**

- Update seller profile.
- Upload new books.
- Edit book details.
- Update book prices.
- Update stock quantity.
- Upload book images.
- Manage new and used books.
- View seller-specific orders.
- Update order processing status.
- View delivery charges.
- View commission deductions.
- View seller transaction history.

**Important restrictions:**

- Sellers cannot approve their own accounts.
- Sellers cannot approve their own books.
- Sellers cannot modify another seller's books.
- Sellers cannot access Superadmin information.
- Sellers can only view and manage their own orders.

### 3.3 Buyer

Buyers can browse the marketplace and purchase books.

**Public features without login:**

- View homepage.
- Browse books.
- Search books.
- Filter books by category.
- View book details.
- View seller information.
- View book prices.
- View new and used books.

**Features requiring login:**

- Add books to cart.
- Update cart quantity.
- Remove books from cart.
- Place orders.
- Manage profile.
- Manage delivery addresses.
- View order history.
- Track order status.
- Receive order notifications.

## 4. Complete Website Structure

The following structure is recommended for Bookora. The project root is `E:\Bookora`.

```plaintext
Bookora/
│
├── index.php
├── login.php
├── register.php
├── logout.php
│
├── books.php
├── book-details.php
├── cart.php
├── checkout.php
├── place-order.php
├── order-confirmation.php
├── profile.php
│
├── search.php
├── category.php
├── contact.php
├── about.php
├── style-guide.php
├── 404.php
│
├── config/
│   ├── database.php
│   ├── app.php
│   └── constants.php
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   ├── sidebar.php
│   ├── flash-message.php
│   ├── auth-check.php
│   ├── role-check.php
│   ├── csrf.php
│   └── pagination.php
│
├── actions/
│   ├── login-action.php
│   ├── registration-action.php
│   ├── logout-action.php
│   ├── add-to-cart.php
│   ├── update-cart.php
│   ├── remove-cart.php
│   ├── place-order.php
│   ├── update-profile.php
│   └── upload-book.php
│
├── models/
│   ├── User.php
│   ├── Seller.php
│   ├── Buyer.php
│   ├── Book.php
│   ├── Category.php
│   ├── Cart.php
│   ├── Order.php
│   ├── SellerOrder.php
│   ├── Commission.php
│   └── Notification.php
│
├── services/
│   ├── AuthService.php
│   ├── BookService.php
│   ├── CartService.php
│   ├── CheckoutService.php
│   ├── OrderService.php
│   ├── CommissionService.php
│   ├── DeliveryService.php
│   ├── NotificationService.php
│   └── UploadService.php
│
├── buyer/
│   ├── dashboard.php
│   ├── my-orders.php
│   ├── order-details.php
│   ├── addresses.php
│   └── wishlist.php
│
├── seller/
│   ├── dashboard.php
│   ├── profile.php
│   ├── books.php
│   ├── add-book.php
│   ├── edit-book.php
│   ├── orders.php
│   ├── order-details.php
│   ├── earnings.php
│   ├── commission-history.php
│   └── reports.php
│
├── admin/
│   ├── dashboard.php
│   ├── users.php
│   ├── buyers.php
│   ├── sellers.php
│   ├── seller-details.php
│   ├── seller-approval.php
│   ├── books.php
│   ├── book-approval.php
│   ├── categories.php
│   ├── orders.php
│   ├── order-details.php
│   ├── commissions.php
│   ├── cod-collections.php
│   ├── reports.php
│   ├── banners.php
│   ├── notifications.php
│   └── settings.php
│
├── assets/
│   ├── css/
│   │   ├── common.css
│   │   ├── index.css
│   │   ├── login.css
│   │   ├── register.css
│   │   ├── books.css
│   │   ├── book-details.css
│   │   ├── cart.css
│   │   ├── checkout.css
│   │   ├── order-confirmation.css
│   │   ├── profile.css
│   │   ├── search.css
│   │   ├── category.css
│   │   ├── contact.css
│   │   ├── about.css
│   │   ├── style-guide.css
│   │   ├── 404.css
│   │   │
│   │   ├── buyer/
│   │   │   ├── dashboard.css
│   │   │   ├── my-orders.css
│   │   │   ├── order-details.css
│   │   │   ├── addresses.css
│   │   │   └── wishlist.css
│   │   │
│   │   ├── seller/
│   │   │   ├── dashboard.css
│   │   │   ├── profile.css
│   │   │   ├── books.css
│   │   │   ├── add-book.css
│   │   │   ├── edit-book.css
│   │   │   ├── orders.css
│   │   │   ├── order-details.css
│   │   │   ├── earnings.css
│   │   │   ├── commission-history.css
│   │   │   └── reports.css
│   │   │
│   │   └── admin/
│   │       ├── dashboard.css
│   │       ├── users.css
│   │       ├── buyers.css
│   │       ├── sellers.css
│   │       ├── seller-details.css
│   │       ├── seller-approval.css
│   │       ├── books.css
│   │       ├── book-approval.css
│   │       ├── categories.css
│   │       ├── orders.css
│   │       ├── order-details.css
│   │       ├── commissions.css
│   │       ├── cod-collections.css
│   │       ├── reports.css
│   │       ├── banners.css
│   │       ├── notifications.css
│   │       └── settings.css
│   │
│   ├── js/
│   │   ├── main.js
│   │   ├── cart.js
│   │   └── validation.js
│   │
│   └── images/
│
├── uploads/
│   ├── books/
│   ├── seller-documents/
│   └── profile-images/
│
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── indexes.sql
│
├── docs/
│   ├── bookora-plan.md
│   ├── bookora-build-plan.md
│   ├── database-design.md
│   ├── user-workflow.md
│   └── testing-plan.md
│
├── tests/
│
├── .env.example
├── .gitignore
└── README.md
```

**CSS structure rule:** every visible page has its own Core CSS file. Shared header, navbar, and footer styles live in `assets/css/common.css`. Each page then loads its matching file, for example `index.php` loads `assets/css/index.css`.

## 5. Main Website Pages and Responsibilities

### 5.1 Homepage — `index.php`

The Bookora homepage will be accessible to everyone. It must feel catchy, bookish, and ready to shop. The first screen should make a visitor want to search, browse, or sell a book.

**Visual direction:**

- Warm paper background with deep ink text.
- Strong Bookora wordmark and a short tagline such as “Find your next book.”
- Large hero with a clear search box and two actions: Browse Books and Start Selling.
- Colorful category tiles.
- Book cards with cover image, price, New/Used badge, and hover lift.
- Smooth spacing, rounded cards, and a distinct accent color for buttons.
- Mobile layout that keeps the hero, search, and book cards easy to tap.

**Sections:**

1. Sticky header with Bookora logo, search, cart, login, and register.
2. Catchy hero banner with headline, short description, search, and call-to-action buttons.
3. Featured categories as visual tiles.
4. Newly added books.
5. Popular books.
6. New books section.
7. Used books section with condition badges.
8. Featured sellers.
9. “Sell your books on Bookora” banner for new sellers.
10. Recently uploaded books.
11. Footer with website information, links, and contact details.

All book information should come dynamically from the database. Homepage styling lives in `assets/css/index.css`, with shared header and footer styles in `assets/css/common.css`.

### 5.2 Login Page — `login.php`

This page will provide authentication for buyers, sellers, and Superadmin.

**Required fields:**

- Email address.
- Password.
- Remember me (optional).
- Forgot password link.

**Login workflow:**

1. User enters email and password.
2. System validates the input.
3. System checks the user's account.
4. System verifies the password.
5. System checks account status.
6. User is redirected to the appropriate dashboard.

| Role       | Redirect         |
| ---------- | ---------------- |
| Superadmin | Admin dashboard  |
| Seller     | Seller dashboard |
| Buyer      | Buyer dashboard  |

A seller whose account is pending or rejected must not be allowed to access seller features.

### 5.3 Registration Page — `register.php`

Buyers and sellers will register through the same registration page.

**Common registration fields:**

- Full name.
- Email address.
- Mobile number.
- Password.
- Confirm password.
- Account type.

**Seller-specific fields:**

- Shop/business name.
- Shop address.
- Seller description.
- Business contact information.
- Required verification documents, if applicable.

**Registration workflow:**

- Buyer registration: create an active buyer account after successful verification.
- Seller registration: create a seller account with `pending` approval status.
- Superadmin reviews seller information.
- Superadmin approves or rejects the seller.

### 5.4 Book Listing Page — `books.php`

This page displays available books.

**Features:**

- Display all approved books.
- Search books by title.
- Search by author.
- Filter by category.
- Filter by price range.
- Filter by book condition.
- Filter by seller.
- Sort by newest.
- Sort by price.
- Sort alphabetically.

**Book cards should display:**

- Book image.
- Book title.
- Author.
- Price.
- New or used status.
- Seller name.
- Availability.
- View details button.
- Add to cart button.

Only approved and available books should appear in public listings.

### 5.5 Book Details Page — `book-details.php`

This page displays complete information about an individual book.

**Information:**

- Book title.
- Author.
- Publisher.
- ISBN.
- Edition.
- Description.
- Book images.
- Price.
- Original price, if available.
- New or used condition.
- Stock availability.
- Seller information.
- Estimated delivery information.

**Actions:**

- Add to cart.
- View seller profile.
- Browse similar books.
- Add to wishlist.

### 5.6 Cart Page — `cart.php`

The cart must support multiple sellers.

Example:

| Book             | Seller   | Price   | Quantity |
| ---------------- | -------- | ------- | -------- |
| PHP Basics       | Seller A | Rs. 500 | 1        |
| JavaScript Guide | Seller A | Rs. 700 | 1        |
| Database Design  | Seller B | Rs. 900 | 2        |

**Cart features:**

- Add books.
- Increase quantity.
- Decrease quantity.
- Remove books.
- Show seller-wise grouping.
- Show individual book prices.
- Show subtotal.
- Show seller-wise delivery charges.
- Show estimated total.

If the buyer is not logged in and clicks Add to Cart, redirect them to the login page. Preserve the intended action so they can continue after authentication.

### 5.7 Checkout Page — `checkout.php`

The checkout page collects delivery information and displays the final order summary.

**Required fields:**

- Buyer name.
- Email address.
- Mobile number.
- Delivery address.
- City.
- Province.
- Postal code, if applicable.
- Additional delivery instructions.

**Payment method:** Cash on Delivery only

**Order summary:**

- Books and quantities.
- Seller-wise subtotal.
- Seller-wise delivery charge.
- Platform commission information, where appropriate.
- Grand total.
- Payment method.

The buyer should see the final amount before confirming the order.

### 5.8 Place Order — `place-order.php`

This page handles the actual order submission.

The system must:

1. Verify buyer authentication.
2. Validate the delivery address.
3. Recheck book approval status.
4. Recheck available stock.
5. Calculate seller-wise delivery charges.
6. Calculate platform commission.
7. Create the parent order.
8. Create seller-wise suborders.
9. Save individual order items.
10. Update stock quantities.
11. Clear purchased cart items.
12. Generate notifications.
13. Redirect to order confirmation.

All database operations must use a transaction. If an operation fails, the transaction must roll back.

### 5.9 Profile Page — `profile.php`

Buyers and sellers can manage their personal information.

**Buyer profile:**

- Name.
- Email.
- Mobile number.
- Profile image.
- Delivery addresses.
- Password change.

**Seller profile:**

- Personal details.
- Shop name.
- Shop address.
- Business information.
- Profile image.
- Verification status.

### 5.10 Style Guide Page — `style-guide.php`

Bookora includes a dedicated styling page so every screen follows one visual system.

This page is the design reference for Core CSS. It shows the live Bookora styles used across public pages and dashboards.

**Style guide contents:**

- Brand colors, including paper background, ink text, accent buttons, success, warning, and danger.
- Typography for headings, body text, prices, and small labels.
- Buttons: primary, secondary, outline, and disabled.
- Form fields, labels, and validation messages.
- Book cards, category tiles, and seller cards.
- Badges for New, Used, Pending, Approved, and Rejected.
- Tables, alerts, flash messages, and pagination.
- Header, navbar, footer, and dashboard sidebar samples.
- Spacing, border radius, shadows, and hover states.
- Desktop and mobile examples.

The style guide uses `assets/css/common.css` and `assets/css/style-guide.css`. New pages should copy these patterns so Bookora stays visually consistent.

## 6. Database Design

The Bookora database is designed to support multiple sellers, multiple books, seller-wise orders, commissions, and COD transactions.

Database name (already created, currently empty):

```sql
bookora
```

Create the schema inside the existing `bookora` database.

```sql
USE bookora;
```

All tables, indexes, seed data, and application PDO connections must use `bookora`.

### 6.1 Main Database Tables

| Table                 | Purpose                                    |
| --------------------- | ------------------------------------------ |
| users                 | Stores all registered users and roles      |
| seller_profiles       | Stores seller-specific information         |
| buyer_profiles        | Stores buyer-specific information          |
| buyer_addresses       | Stores buyer delivery addresses            |
| categories            | Stores book categories                     |
| books                 | Stores book details and seller ownership   |
| book_images           | Stores multiple images per book            |
| carts                 | Stores buyer shopping carts                |
| cart_items            | Stores individual cart books               |
| orders                | Stores parent order information            |
| seller_orders         | Stores seller-wise suborders               |
| order_items           | Stores purchased book details              |
| commission_rules      | Stores platform commission rules           |
| seller_ledger_entries | Stores seller earnings and deductions      |
| cod_collections       | Stores COD collection records              |
| wishlists             | Stores buyer wishlist books                |
| notifications         | Stores system notifications                |
| banners               | Stores homepage banners                    |
| settings              | Stores platform configurations             |
| audit_logs            | Stores important administrative activities |

### 6.2 Users Table

**Table:** `users`

| Column            | Data Type    | Description                          |
| ----------------- | ------------ | ------------------------------------ |
| id                | BIGINT       | Primary key                          |
| name              | VARCHAR(150) | User full name                       |
| email             | VARCHAR(150) | Unique email                         |
| mobile            | VARCHAR(20)  | Mobile number                        |
| password          | VARCHAR(255) | Hashed password                      |
| role              | ENUM         | superadmin, seller, buyer            |
| status            | ENUM         | active, pending, rejected, suspended |
| email_verified_at | DATETIME     | Email verification                   |
| created_at        | TIMESTAMP    | Registration date                    |
| updated_at        | TIMESTAMP    | Last update                          |

The `users` table will handle authentication for all roles.

### 6.3 Seller Profiles Table

**Table:** `seller_profiles`

| Column                | Data Type    | Description                 |
| --------------------- | ------------ | --------------------------- |
| id                    | BIGINT       | Primary key                 |
| user_id               | BIGINT       | Foreign key to users        |
| shop_name             | VARCHAR(200) | Business name               |
| shop_description      | TEXT         | Shop details                |
| shop_address          | TEXT         | Shop address                |
| city                  | VARCHAR(100) | City                        |
| province              | VARCHAR(100) | Province                    |
| verification_document | VARCHAR(255) | Document path               |
| approval_status       | ENUM         | pending, approved, rejected |
| approved_by           | BIGINT       | Admin user ID               |
| approved_at           | DATETIME     | Approval date               |
| created_at            | TIMESTAMP    | Created date                |

### 6.4 Buyer Profiles Table

**Table:** `buyer_profiles`

| Column        | Data Type    | Description            |
| ------------- | ------------ | ---------------------- |
| id            | BIGINT       | Primary key            |
| user_id       | BIGINT       | Foreign key            |
| profile_image | VARCHAR(255) | Profile image          |
| date_of_birth | DATE         | Optional date of birth |
| created_at    | TIMESTAMP    | Created date           |

### 6.5 Buyer Addresses Table

**Table:** `buyer_addresses`

| Column      | Data Type    | Description      |
| ----------- | ------------ | ---------------- |
| id          | BIGINT       | Primary key      |
| buyer_id    | BIGINT       | Buyer user ID    |
| full_name   | VARCHAR(150) | Receiver name    |
| mobile      | VARCHAR(20)  | Contact number   |
| address     | TEXT         | Complete address |
| city        | VARCHAR(100) | City             |
| province    | VARCHAR(100) | Province         |
| postal_code | VARCHAR(20)  | Postal code      |
| is_default  | BOOLEAN      | Default address  |
| created_at  | TIMESTAMP    | Created date     |

### 6.6 Categories Table

**Table:** `categories`

| Column      | Data Type    | Description          |
| ----------- | ------------ | -------------------- |
| id          | BIGINT       | Primary key          |
| parent_id   | BIGINT       | Parent category      |
| name        | VARCHAR(150) | Category name        |
| slug        | VARCHAR(180) | URL-friendly name    |
| description | TEXT         | Category description |
| status      | BOOLEAN      | Active/inactive      |
| created_at  | TIMESTAMP    | Created date         |

Example categories:

- Programming.
- Computer Science.
- Business.
- Management.
- Science.
- Mathematics.
- Literature.
- Novels.
- School Books.
- College Books.
- Competitive Exam Books.

### 6.7 Books Table

**Table:** `books`

| Column          | Data Type     | Description                 |
| --------------- | ------------- | --------------------------- |
| id              | BIGINT        | Primary key                 |
| seller_id       | BIGINT        | Seller user ID              |
| category_id     | BIGINT        | Category ID                 |
| title           | VARCHAR(255)  | Book title                  |
| slug            | VARCHAR(255)  | URL-friendly title          |
| author          | VARCHAR(200)  | Author name                 |
| publisher       | VARCHAR(200)  | Publisher                   |
| isbn            | VARCHAR(50)   | ISBN                        |
| edition         | VARCHAR(100)  | Book edition                |
| description     | TEXT          | Book description            |
| book_type       | ENUM          | new, used                   |
| condition       | VARCHAR(100)  | Used book condition         |
| price           | DECIMAL(12,2) | Selling price               |
| original_price  | DECIMAL(12,2) | Original price              |
| stock_quantity  | INT           | Available stock             |
| approval_status | ENUM          | pending, approved, rejected |
| status          | ENUM          | active, inactive            |
| approved_by     | BIGINT        | Admin ID                    |
| approved_at     | DATETIME      | Approval date               |
| created_at      | TIMESTAMP     | Created date                |
| updated_at      | TIMESTAMP     | Updated date                |

**Important:** Each book must belong to one seller.

### 6.8 Book Images Table

**Table:** `book_images`

| Column     | Data Type    | Description    |
| ---------- | ------------ | -------------- |
| id         | BIGINT       | Primary key    |
| book_id    | BIGINT       | Book ID        |
| image_path | VARCHAR(255) | Image location |
| is_primary | BOOLEAN      | Main image     |
| created_at | TIMESTAMP    | Created date   |

This allows sellers to upload multiple images for each book.

### 6.9 Carts Table

**Table:** `carts`

| Column     | Data Type | Description  |
| ---------- | --------- | ------------ |
| id         | BIGINT    | Primary key  |
| buyer_id   | BIGINT    | Buyer ID     |
| created_at | TIMESTAMP | Created date |
| updated_at | TIMESTAMP | Updated date |

### 6.10 Cart Items Table

**Table:** `cart_items`

| Column     | Data Type | Description  |
| ---------- | --------- | ------------ |
| id         | BIGINT    | Primary key  |
| cart_id    | BIGINT    | Cart ID      |
| book_id    | BIGINT    | Book ID      |
| quantity   | INT       | Quantity     |
| created_at | TIMESTAMP | Created date |

Add a unique constraint on `(cart_id, book_id)` to prevent duplicate rows for the same book in one cart.

### 6.11 Orders Table

**Table:** `orders`

This table stores the main order placed by the buyer.

| Column           | Data Type     | Description                                        |
| ---------------- | ------------- | -------------------------------------------------- |
| id               | BIGINT        | Primary key                                        |
| order_number     | VARCHAR(50)   | Unique order number                                |
| buyer_id         | BIGINT        | Buyer ID                                           |
| subtotal         | DECIMAL(12,2) | Book subtotal                                      |
| delivery_total   | DECIMAL(12,2) | Total delivery charges                             |
| grand_total      | DECIMAL(12,2) | Final amount                                       |
| payment_method   | ENUM          | cod                                                |
| payment_status   | ENUM          | pending, collected, failed                         |
| order_status     | ENUM          | pending, processing, shipped, delivered, cancelled |
| receiver_name    | VARCHAR(150)  | Delivery receiver                                  |
| receiver_mobile  | VARCHAR(20)   | Contact number                                     |
| delivery_address | TEXT          | Address snapshot                                   |
| created_at       | TIMESTAMP     | Order date                                         |

### 6.12 Seller Orders Table

**Table:** `seller_orders`

This table is important for multi-vendor order processing.

| Column            | Data Type     | Description                                        |
| ----------------- | ------------- | -------------------------------------------------- |
| id                | BIGINT        | Primary key                                        |
| order_id          | BIGINT        | Parent order ID                                    |
| seller_id         | BIGINT        | Seller ID                                          |
| subtotal          | DECIMAL(12,2) | Seller book subtotal                               |
| delivery_charge   | DECIMAL(12,2) | Seller delivery charge                             |
| commission_amount | DECIMAL(12,2) | Platform commission                                |
| seller_earning    | DECIMAL(12,2) | Seller earning                                     |
| order_status      | ENUM          | pending, processing, shipped, delivered, cancelled |
| created_at        | TIMESTAMP     | Created date                                       |

### 6.13 Order Items Table

**Table:** `order_items`

| Column          | Data Type     | Description         |
| --------------- | ------------- | ------------------- |
| id              | BIGINT        | Primary key         |
| order_id        | BIGINT        | Parent order ID     |
| seller_order_id | BIGINT        | Seller suborder ID  |
| book_id         | BIGINT        | Book ID             |
| book_title      | VARCHAR(255)  | Book title snapshot |
| seller_id       | BIGINT        | Seller ID snapshot  |
| unit_price      | DECIMAL(12,2) | Purchase price      |
| quantity        | INT           | Purchased quantity  |
| total_price     | DECIMAL(12,2) | Total item price    |
| created_at      | TIMESTAMP     | Created date        |

Book title and purchase price should be stored as order snapshots. This ensures historical orders remain correct even if a seller later edits the book.

### 6.14 Commission Rules Table

**Table:** `commission_rules`

| Column           | Data Type     | Description                   |
| ---------------- | ------------- | ----------------------------- |
| id               | BIGINT        | Primary key                   |
| seller_id        | BIGINT        | Optional seller-specific rule |
| commission_type  | ENUM          | percentage, fixed             |
| commission_value | DECIMAL(12,2) | Commission value              |
| status           | BOOLEAN       | Active/inactive               |
| created_at       | TIMESTAMP     | Created date                  |

This table allows the platform to apply a default commission or a seller-specific commission.

### 6.15 Seller Ledger Entries Table

**Table:** `seller_ledger_entries`

| Column          | Data Type     | Description                          |
| --------------- | ------------- | ------------------------------------ |
| id              | BIGINT        | Primary key                          |
| seller_id       | BIGINT        | Seller ID                            |
| seller_order_id | BIGINT        | Related seller order                 |
| entry_type      | ENUM          | sale, commission, adjustment, refund |
| amount          | DECIMAL(12,2) | Transaction amount                   |
| description     | TEXT          | Transaction details                  |
| created_at      | TIMESTAMP     | Transaction date                     |

This table maintains seller financial records.

### 6.16 COD Collections Table

**Table:** `cod_collections`

| Column            | Data Type     | Description                   |
| ----------------- | ------------- | ----------------------------- |
| id                | BIGINT        | Primary key                   |
| order_id          | BIGINT        | Parent order ID               |
| seller_order_id   | BIGINT        | Seller order ID               |
| collected_amount  | DECIMAL(12,2) | Amount collected              |
| collected_by      | VARCHAR(150)  | Collector                     |
| collection_status | ENUM          | pending, collected, submitted |
| collected_at      | DATETIME      | Collection date               |

This table helps track COD collection and settlement.

### 6.17 Other Supporting Tables

| Table         | Columns |
| ------------- | ------- |
| wishlists     | id, buyer_id, book_id, created_at |
| notifications | id, user_id, title, message, notification_type, is_read, created_at |
| banners       | id, title, image, link, status, display_order |
| settings      | id, setting_key, setting_value, updated_at |
| audit_logs    | id, user_id, action, description, ip_address, created_at |

## 7. Database Relationships

The main relationships will be:

```plaintext
USERS
 ├── SELLER_PROFILES
 ├── BUYER_PROFILES
 ├── BUYER_ADDRESSES
 ├── BOOKS
 ├── ORDERS
 └── NOTIFICATIONS

CATEGORIES
 └── BOOKS
      └── BOOK_IMAGES

BUYERS
 └── CARTS
      └── CART_ITEMS
           └── BOOKS

BUYERS
 └── ORDERS
      ├── SELLER_ORDERS
      │    └── ORDER_ITEMS
      │         └── BOOKS
      │
      └── COD_COLLECTIONS

SELLERS
 ├── BOOKS
 ├── SELLER_ORDERS
 ├── COMMISSION_RULES
 └── SELLER_LEDGER_ENTRIES
```

### Important Relationship Rules

- One seller can upload many books.
- One category can contain many books.
- One book can have multiple images.
- One buyer can have multiple addresses.
- One buyer can have one or more carts over time, but only one active cart.
- One cart can contain multiple books.
- One buyer can place multiple orders.
- One parent order can contain multiple seller orders.
- One seller order can contain multiple order items.
- One seller can have multiple seller orders.
- One seller order can have commission and ledger records.

## 8. Seller Approval Workflow

Seller registration must follow an approval process.

1. **Seller registration:** Seller submits personal and business information.
2. **Account pending:** The system creates the account with pending approval status.
3. **Superadmin review:** Superadmin checks the submitted information and documents.
4. **Approval or rejection:** Superadmin approves or rejects the seller.
5. **Seller dashboard access:** Approved sellers can log in and manage their shop.

Seller status:

- `pending`
- `approved`
- `rejected`
- `suspended`

## 9. Book Approval Workflow

Every book uploaded by a seller must be approved by Superadmin before appearing publicly.

1. Seller logs in to the dashboard.
2. Seller uploads book details and images.
3. System saves the book as pending.
4. Superadmin reviews the book.
5. Superadmin approves or rejects the book.
6. Approved books appear on the marketplace.

Book status:

- `pending`
- `approved`
- `rejected`
- `inactive`

If a seller edits important details such as the title, price, condition, or images, the system should send the book for reapproval where appropriate.

## 10. Multi-Seller Cart and Order Management

This is one of the most important parts of the marketplace.

A buyer should be able to purchase books from different sellers in a single checkout.

### Example

Suppose a buyer purchases the following:

| Book              | Seller   | Price     | Quantity |
| ----------------- | -------- | --------- | -------- |
| PHP Programming   | Seller A | Rs. 500   | 1        |
| Web Development   | Seller A | Rs. 800   | 1        |
| Database Systems  | Seller B | Rs. 1,000 | 1        |
| Computer Networks | Seller C | Rs. 700   | 1        |

The system creates one parent order and three seller-wise suborders.

**Parent order: ORD-20261227-001** (book subtotal before delivery charges: **Rs. 3,000**)

| Seller    | Books Subtotal | Seller Suborder |
| --------- | -------------- | --------------- |
| Seller A  | Rs. 1,300      | A-001           |
| Seller B  | Rs. 1,000      | B-001           |
| Seller C  | Rs. 700        | C-001           |

Each seller order is processed independently, while the buyer sees one combined order.

### Why This Structure Is Recommended

- Each seller manages only their own items.
- Each seller can update their own delivery status.
- Seller-wise delivery charges can be calculated separately.
- Superadmin can monitor the complete order.
- Buyer can view the complete order and each seller's progress.
- COD collection can be tracked separately where needed.

## 11. Commission Management

The platform will deduct a commission from every eligible seller sale.

The commission can be configured by Superadmin.

### Example Calculation

Assume:

- Book price: Rs. 1,000
- Commission rate: 10%
- Delivery charge: Rs. 100

| Description               | Amount    |
| ------------------------- | --------- |
| Book subtotal             | Rs. 1,000 |
| Platform commission (10%) | Rs. 100   |
| Seller book earnings      | Rs. 900   |
| Delivery charge           | Rs. 100   |
| Buyer payable amount      | Rs. 1,100 |

In this example, the delivery charge is collected separately from the book commission.

**Recommended commission calculation:**

```plaintext
Commission = Book Subtotal × Commission Rate / 100

Seller Earning = Book Subtotal - Commission

Buyer Total = Book Subtotal + Delivery Charge
```

The commission rate, commission amount, and seller earnings must be stored when the order is placed. Future commission changes must not modify existing orders.

The business must decide whether commission is calculated before or after discounts, and how delivery charges and refunds affect seller settlements.

## 12. Delivery Management

The system will support seller-wise delivery charges.

Each seller can have a delivery charge configured by Superadmin or managed through an approved seller setting.

### Example

| Seller    | Book Subtotal | Delivery Charge |
| --------- | ------------- | --------------- |
| Seller A  | Rs. 1,300     | Rs. 100         |
| Seller B  | Rs. 1,000     | Rs. 150         |
| Seller C  | Rs. 700       | Rs. 100         |
| **Total** | **Rs. 3,000** | **Rs. 350**     |

Final buyer payable amount:

```plaintext
Book Subtotal = Rs. 3,000
Delivery Total = Rs. 350

Grand Total = Rs. 3,350
```

### Delivery Status

- Pending
- Processing
- Shipped
- Out for delivery
- Delivered
- Cancelled
- Returned

Each seller order should have its own delivery status.

## 13. Order Management Workflow

1. **Buyer places order:** Buyer confirms delivery details and COD payment.
2. **Order created:** System creates parent order and seller-wise suborders.
3. **Seller receives notification:** Each seller sees their own order items.
4. **Seller processes order:** Seller confirms and prepares the books.
5. **Order shipped:** Seller or delivery operator updates shipping status.
6. **Order delivered:** Delivery completion is recorded.
7. **COD collection:** The collected amount is recorded and reconciled.
8. **Commission and settlement:** Platform commission and seller earnings are reconciled.

### Important Order Rules

- A seller must not access another seller's suborder.
- A buyer must only access their own orders.
- Superadmin can access all orders.
- Parent order status should be derived from the seller-wise order statuses or updated using clearly defined business rules.
- Delivered orders must be recorded before COD settlement.
- Cancellation and return handling must update stock and financial records correctly.

## 14. Stock Management

Stock must be maintained at book level.

### Example

A seller uploads:

```plaintext
Book: PHP Programming
Stock: 10
Price: Rs. 500
```

A buyer purchases two copies.

```plaintext
Available Stock: 10
Purchased Quantity: 2

Remaining Stock: 8
```

### Stock Management Rules

- Stock cannot be negative.
- Buyers cannot order more than available stock.
- Stock must be checked again during checkout.
- Stock should be reduced inside the order database transaction.
- Cancelled orders should restore stock only according to the cancellation policy.
- Used books may have stock quantity of one or another small quantity depending on seller availability.

For simultaneous purchases, use database locking such as `SELECT ... FOR UPDATE` inside a transaction to prevent overselling.

## 15. Authentication and Security

Security must be implemented throughout the application.

### Password Security

Use PHP password hashing:

```php
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
```

Verify passwords:

```php
if (password_verify($password, $user['password'])) {
    // Login successful
}
```

### Database Security

Use PDO prepared statements.

```php
$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE email = :email"
);

$stmt->execute([
    'email' => $email
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);
```

### Other Security Requirements

- Validate all user inputs.
- Protect all POST forms using CSRF tokens.
- Prevent SQL injection.
- Prevent cross-site scripting using output escaping.
- Regenerate session IDs after login.
- Implement role-based access control.
- Check seller ownership before editing books.
- Check buyer ownership before viewing orders.
- Validate uploaded image type and size.
- Generate safe filenames for uploaded files.
- Prevent direct execution of uploaded files.
- Use HTTPS in production.
- Maintain database backups.
- Log important admin activities.

## 16. UI/UX Design Requirements

Bookora should have a clean, modern, responsive design. The public brand name is **Bookora**. The interface is built with Core CSS. Every page needs proper styling, with a catchy homepage and a consistent look across the marketplace.

### Bookora Visual System

| Token            | Suggested Value        | Use                              |
| ---------------- | ---------------------- | -------------------------------- |
| Paper background | `#F6F1E7`              | Page background                  |
| Card background  | `#FFFFFF`              | Cards, forms, tables             |
| Ink text         | `#1F2430`              | Headings and body text           |
| Muted text       | `#6B7280`              | Secondary labels                 |
| Accent           | `#C45C26`              | Primary buttons and highlights   |
| Accent dark      | `#9A4318`              | Button hover                     |
| Forest           | `#2F6F4E`              | New book badges, success         |
| Gold             | `#C9A227`              | Used book badges and highlights  |
| Danger           | `#B42318`              | Errors and rejected status       |
| Border           | `#E4D9C8`              | Cards, inputs, tables            |

**Typography:** a readable serif or distinctive display font for Bookora headings, and a clean sans-serif for body text, prices, and forms.

**Page styling rule:** every visible page must load `common.css` plus its own CSS file and must look finished on desktop and mobile. Empty states, hover states, focus states, and form errors must be styled.

### CSS Rules

- Write all styles in Core CSS.
- Give every visible page its own CSS file.
- Keep shared layout styles in `assets/css/common.css` for the header, navbar, footer, buttons, forms, and CSS variables.
- Load `common.css` first, then the page CSS file.
- Name each CSS file after its PHP page.
- Put buyer, seller, and admin page styles in matching folders under `assets/css/`.
- Make every page CSS file include its own responsive rules with media queries.

**CSS loading example for the homepage:**

```html
<link rel="stylesheet" href="assets/css/common.css">
<link rel="stylesheet" href="assets/css/index.css">
```

**CSS loading example for the seller dashboard:**

```html
<link rel="stylesheet" href="../assets/css/common.css">
<link rel="stylesheet" href="../assets/css/seller/dashboard.css">
```

### Page CSS Map

| Page | CSS File |
| ---- | -------- |
| `index.php` | `assets/css/index.css` |
| `login.php` | `assets/css/login.css` |
| `register.php` | `assets/css/register.css` |
| `books.php` | `assets/css/books.css` |
| `book-details.php` | `assets/css/book-details.css` |
| `cart.php` | `assets/css/cart.css` |
| `checkout.php` | `assets/css/checkout.css` |
| `order-confirmation.php` | `assets/css/order-confirmation.css` |
| `profile.php` | `assets/css/profile.css` |
| `search.php` | `assets/css/search.css` |
| `category.php` | `assets/css/category.css` |
| `contact.php` | `assets/css/contact.css` |
| `about.php` | `assets/css/about.css` |
| `style-guide.php` | `assets/css/style-guide.css` |
| `404.php` | `assets/css/404.css` |
| `buyer/dashboard.php` | `assets/css/buyer/dashboard.css` |
| `buyer/my-orders.php` | `assets/css/buyer/my-orders.css` |
| `buyer/order-details.php` | `assets/css/buyer/order-details.css` |
| `buyer/addresses.php` | `assets/css/buyer/addresses.css` |
| `buyer/wishlist.php` | `assets/css/buyer/wishlist.css` |
| `seller/dashboard.php` | `assets/css/seller/dashboard.css` |
| `seller/profile.php` | `assets/css/seller/profile.css` |
| `seller/books.php` | `assets/css/seller/books.css` |
| `seller/add-book.php` | `assets/css/seller/add-book.css` |
| `seller/edit-book.php` | `assets/css/seller/edit-book.css` |
| `seller/orders.php` | `assets/css/seller/orders.css` |
| `seller/order-details.php` | `assets/css/seller/order-details.css` |
| `seller/earnings.php` | `assets/css/seller/earnings.css` |
| `seller/commission-history.php` | `assets/css/seller/commission-history.css` |
| `seller/reports.php` | `assets/css/seller/reports.css` |
| `admin/dashboard.php` | `assets/css/admin/dashboard.css` |
| `admin/users.php` | `assets/css/admin/users.css` |
| `admin/buyers.php` | `assets/css/admin/buyers.css` |
| `admin/sellers.php` | `assets/css/admin/sellers.css` |
| `admin/seller-details.php` | `assets/css/admin/seller-details.css` |
| `admin/seller-approval.php` | `assets/css/admin/seller-approval.css` |
| `admin/books.php` | `assets/css/admin/books.css` |
| `admin/book-approval.php` | `assets/css/admin/book-approval.css` |
| `admin/categories.php` | `assets/css/admin/categories.css` |
| `admin/orders.php` | `assets/css/admin/orders.css` |
| `admin/order-details.php` | `assets/css/admin/order-details.css` |
| `admin/commissions.php` | `assets/css/admin/commissions.css` |
| `admin/cod-collections.php` | `assets/css/admin/cod-collections.css` |
| `admin/reports.php` | `assets/css/admin/reports.css` |
| `admin/banners.php` | `assets/css/admin/banners.css` |
| `admin/notifications.php` | `assets/css/admin/notifications.css` |
| `admin/settings.php` | `assets/css/admin/settings.css` |

Action files such as `logout.php`, `place-order.php`, and files in `actions/` process requests and redirect. They do not need their own CSS files.

### Public Website

- Catchy Bookora homepage with hero, search, and call-to-action buttons.
- Modern navigation.
- Clear search interface.
- Book cards with consistent image sizes and hover styling.
- Category-based browsing.
- Mobile-friendly layout.
- Clear book pricing.
- Visible book condition.
- Seller information.
- Easy checkout process.
- Dedicated style guide page for the Bookora visual system.
- Proper styling on login, register, listing, details, cart, checkout, about, and contact pages.

### Buyer Dashboard

- Dashboard overview.
- My orders.
- Order details.
- My profile.
- My addresses.
- Wishlist.
- Notifications.

### Seller Dashboard

- Sales overview.
- Book management.
- Pending approvals.
- Order management.
- Earnings.
- Commission history.
- Reports.
- Profile management.

### Superadmin Dashboard

- Platform statistics.
- Seller approvals.
- Book approvals.
- User management.
- Order management.
- Commission settings.
- COD records.
- Reports.
- Website configuration.

All dashboards must be responsive for desktop, tablet, and mobile.

## 17. Development Phases

Bookora will be built in ordered phases. Each phase should leave the application runnable on XAMPP against the `bookora` database.

| Phase    | Development Area  | Expected Result                                      | Status      |
| -------- | ----------------- | ---------------------------------------------------- | ----------- |
| Phase 0  | Environment       | `E:\Bookora` and empty `bookora` database exist      | Done        |
| Phase 1  | Project setup     | Core PHP structure, per-page CSS folders, PDO, schema | Next        |
| Phase 2  | Authentication    | Login, registration, sessions, password hashing      | Pending     |
| Phase 3  | Role management   | Superadmin, Seller, Buyer access control             | Pending     |
| Phase 4  | Seller management | Seller registration and Superadmin approval          | Pending     |
| Phase 5  | Book management   | Upload, edit, approve, and list books                | Pending     |
| Phase 6  | Public website    | Catchy homepage, style guide, categories, search, details | Pending     |
| Phase 7  | Cart              | Buyer cart with multi-seller grouping                | Pending     |
| Phase 8  | Checkout          | Address capture and COD checkout                     | Pending     |
| Phase 9  | Order management  | Parent orders and seller-wise suborders              | Pending     |
| Phase 10 | Commission        | Snapshot commission on each seller order             | Pending     |
| Phase 11 | Delivery          | Seller-wise delivery charge and status               | Pending     |
| Phase 12 | Dashboards        | Role-based reports, COD, ledger, notifications       | Pending     |
| Phase 13 | Testing           | Functional and security testing                      | Pending     |
| Phase 14 | Deployment        | Production server, backups, and documentation        | Pending     |

## 18. Testing Plan

Before deployment, test all major workflows.

### Authentication Testing

- Buyer registration.
- Seller registration.
- Login with correct credentials.
- Login with incorrect credentials.
- Logout.
- Unauthorized dashboard access.
- Pending seller login.
- Rejected seller login.

### Seller Testing

- Seller profile update.
- Book upload.
- Book editing.
- Book approval.
- Book rejection.
- Stock update.
- Seller order visibility.
- Seller ownership restrictions.

### Buyer Testing

- Public book browsing.
- Book searching.
- Category filtering.
- Book details.
- Add to cart.
- Update cart.
- Remove cart items.
- Multiple seller checkout.
- COD order placement.
- Order history.
- Profile update.

### Admin Testing

- Seller approval.
- Seller rejection.
- Book approval.
- Book rejection.
- Category management.
- Commission management.
- Order monitoring.
- COD collection records.
- Reports.

### Security Testing

- SQL injection attempts.
- CSRF validation.
- XSS validation.
- Invalid file uploads.
- Unauthorized access.
- Session handling.
- Ownership verification.
- Concurrent stock updates.

## 19. Business Rules for Bookora

These rules will be used for the first Bookora build. Superadmin can later change configurable values from settings.

| Area                | Bookora Rule                                              |
| ------------------- | --------------------------------------------------------- |
| Seller registration | Requires Superadmin approval                              |
| Book publishing     | Requires Superadmin approval                              |
| Buyer registration  | Email and mobile required                                 |
| Payment             | COD only                                                  |
| Cart                | Multiple sellers supported                                |
| Order structure     | One parent order with seller suborders                    |
| Commission          | Default 10% of book subtotal, seller-specific override allowed |
| Delivery            | Seller-wise delivery charge                               |
| Delivery handling   | Each seller arranges delivery for their own suborder      |
| Stock               | Seller-managed stock                                      |
| Used book condition | Excellent, Good, Fair, Poor                               |
| Seller order access | Only own seller orders                                    |
| Buyer order access  | Only own orders                                           |
| Returns             | Buyer can request a return within 7 days of delivery      |
| Refunds             | Record return/refund status and financial adjustments     |
| Seller settlement   | Reconcile after delivery and COD collection               |
| Currency            | Nepalese Rupees (`Rs.`)                                   |

Commission is calculated on the book subtotal only. Delivery charges stay outside the commission amount. Commission rate, commission amount, and seller earnings are stored on the seller order at checkout time.

## 20. Final Project Completion Checklist

Bookora will be considered ready for launch when the following requirements are satisfied.

- [x] Project folder `E:\Bookora` created.
- [x] Database `bookora` created in MySQL/MariaDB.
- [ ] Database schema and seed data imported into `bookora`.
- [ ] User registration and login working.
- [ ] Role-based authentication working.
- [ ] Seller registration and approval working.
- [ ] Book upload and approval working.
- [ ] New and used books supported.
- [ ] Catchy dynamic homepage completed.
- [ ] Style guide page completed.
- [ ] Every page has proper Core CSS styling.
- [ ] Search and category filters working.
- [ ] Book details page completed.
- [ ] Multi-seller cart working.
- [ ] Buyer checkout working.
- [ ] COD order placement working.
- [ ] Parent order and seller suborders working.
- [ ] Seller-wise delivery charges working.
- [ ] Platform commission calculation working.
- [ ] Stock management working.
- [ ] Buyer order history working.
- [ ] Seller order management working.
- [ ] Superadmin management working.
- [ ] COD collection records working.
- [ ] Reports working.
- [ ] Core CSS completed, with a CSS file for every page.
- [ ] Responsive design completed.
- [ ] Security testing completed.
- [ ] Database backup configured.
- [ ] Production deployment completed.

## 21. Bookora Implementation Plan

Build Bookora from the empty `bookora` database. Keep every phase runnable before starting the next one.

### Milestone 1: Foundation

**Goal:** Bookora boots on XAMPP, connects to `bookora`, and can authenticate all three roles.

#### Phase 1 — Project setup and schema

1. Create the Bookora Core PHP folder structure in `E:\Bookora`.
2. Create `assets/css/common.css`, `assets/css/style-guide.css`, and a matching CSS file for every page.
3. Add `config/database.php` with PDO connection to `bookora`.
4. Add `config/app.php`, `.env.example`, `.gitignore`, and `README.md`.
5. Write `database/schema.sql` for all tables in Section 6, using InnoDB, foreign keys, and `utf8mb4`.
6. Write `database/indexes.sql` and `database/seed.sql`.
7. Import schema, indexes, and seed data into the existing `bookora` database.
8. Seed one Superadmin account, sample categories, default 10% commission, and default delivery settings.
9. Confirm Apache can serve `http://localhost/Bookora` or an equivalent local URL.

**Phase 1 done when:** `bookora` contains the Bookora tables and the homepage can load without a database error.

#### Phase 2 — Authentication

1. Build `register.php` and `login.php`.
2. Hash passwords with `password_hash()`.
3. Create buyer accounts as `active`.
4. Create seller accounts as `pending` and also insert `seller_profiles`.
5. Create a buyer profile and empty cart on buyer registration.
6. Redirect after login: Superadmin to admin dashboard, seller to seller dashboard, buyer to buyer dashboard.
7. Block pending, rejected, and suspended sellers from seller features.
8. Add logout, session regeneration, CSRF protection, and flash messages.

**Phase 2 done when:** a buyer, seller, and Superadmin can register or log in and land on the correct area.

#### Phase 3 — Role management

1. Add `includes/auth-check.php` and `includes/role-check.php`.
2. Protect `/admin`, `/seller`, and `/buyer` routes.
3. Prevent buyers and sellers from opening Superadmin pages.
4. Prevent sellers from opening another seller's records.

**Phase 3 done when:** unauthorized role access is blocked.

### Milestone 2: Marketplace catalog

**Goal:** Approved sellers can list books, Superadmin can approve them, and visitors can browse Bookora.

#### Phase 4 — Seller approval

1. Superadmin seller list, details, approve, and reject screens.
2. Seller profile update after approval.
3. Audit log entries for approval actions.
4. Notification to the seller after approval or rejection.

#### Phase 5 — Book management

1. Category CRUD for Superadmin.
2. Seller add/edit book forms for new and used books.
3. Multiple image upload with a primary image.
4. New books start as `pending`.
5. Superadmin book approval and rejection.
6. Stock and price updates.
7. Reapproval when title, price, condition, or images change.

#### Phase 6 — Public website

1. Catchy dynamic homepage from `bookora` data, with hero, search, category tiles, book cards, and seller call-to-action.
2. `style-guide.php` showing Bookora colors, type, buttons, cards, badges, forms, and tables.
3. `books.php` listing with search, filters, and sorting.
4. `book-details.php` with seller information.
5. Category pages, about, contact, and 404.
6. Proper Core CSS styling on every public page, using that page's own CSS file.

**Milestone 2 done when:** a visitor can browse only approved books from approved sellers.

### Milestone 3: Buying and orders

**Goal:** A buyer can purchase books from several sellers in one COD checkout.

#### Phase 7 — Cart

1. Login required for add to cart.
2. Preserve the intended add-to-cart action through login.
3. Seller-wise cart grouping.
4. Quantity updates limited by stock.
5. Seller-wise delivery charge preview.

#### Phase 8 — Checkout

1. Delivery address form and saved buyer addresses.
2. COD-only payment method.
3. Final summary: books, seller delivery charges, grand total.

#### Phase 9 — Order placement

1. Recheck approval, stock, and prices inside a transaction.
2. Lock stock rows with `SELECT ... FOR UPDATE`.
3. Create parent order, seller orders, and order items.
4. Snapshot book title, seller, and unit price.
5. Reduce stock, clear cart items, and send notifications.
6. Buyer order history and seller suborder screens.
7. Seller status updates: pending, processing, shipped, delivered, cancelled.

**Milestone 3 done when:** one checkout from three sellers creates one parent order and three seller orders.

### Milestone 4: Money, delivery, and dashboards

**Goal:** Bookora can calculate commission, track COD, and show role dashboards.

#### Phase 10 — Commission

1. Default 10% commission rule.
2. Optional seller-specific commission.
3. Store commission on the seller order at purchase time.
4. Write seller ledger entries for sale and commission.

#### Phase 11 — Delivery

1. Seller-wise delivery charges.
2. Independent seller-order delivery status.
3. Parent order status derived from seller-order statuses.

#### Phase 12 — Dashboards and operations

1. Superadmin statistics, reports, banners, settings, COD records, audit logs.
2. Seller earnings, commission history, and reports.
3. Buyer profile, addresses, wishlist, and notifications.
4. COD collection workflow: pending, collected, submitted.
5. Return and refund status with stock and ledger adjustments.

**Milestone 4 done when:** Superadmin can see sales, commission, COD, and seller earnings from real orders.

### Milestone 5: Quality and launch

#### Phase 13 — Testing

Run the full testing plan in Section 18, including multi-seller checkout, stock locking, CSRF, XSS, ownership checks, and file upload validation.

#### Phase 14 — Deployment

1. Production Apache/PHP configuration.
2. HTTPS.
3. `bookora` backups.
4. Upload directory protection.
5. README and operator notes for Superadmin.

### Immediate next action

Follow `bookora-build-plan.md` and start Step 1:

1. Create the Bookora Core PHP project structure in `E:\Bookora`.
2. Point Apache to `E:\Bookora` so `http://localhost/Bookora` works.
3. Create `assets/css/common.css`, `style-guide.php`, and one CSS file for every page.
4. Connect PDO to the existing `bookora` database.
5. Create and import the Bookora schema.

## Conclusion

Bookora is a scalable multi-vendor book marketplace. The application lives in `E:\Bookora`, and all marketplace data lives in the `bookora` database. The most important architectural decisions are the separation of user roles, seller and book approval workflows, multi-seller cart functionality, parent orders with seller-wise suborders, and stored commission and delivery calculations.

The database already exists and is empty. The next step is to create the Bookora schema and authentication system, then build the remaining modules on that foundation.

# Bookora Build Plan (Beginner Version)

**Project:** Bookora  
**Root:** `C:\xampp\htdocs\Bookora`  
**Local URL:** `http://localhost/Bookora`  
**Database:** `bookora`  
**Stack:** Core PHP, PDO, sessions, HTML, Core CSS, a little Core JavaScript  
**Source spec:** `multi-vendor-book-marketplace-plan.md`

This is the coding order for Bookora. Use simple beginner PHP. Finish each step, open the site on XAMPP, then start the next step.

Application code is not created yet. Start with Step 1 when you are ready to code.

---

## 1. Current facts

| Item | Value |
| ---- | ----- |
| Project folder | `C:\xampp\htdocs\Bookora` |
| Files now | Plan documents only |
| Apache URL | `http://localhost/Bookora` |
| Database | Empty `bookora` database already exists |
| Engine | MariaDB 10.4.32 |
| Charset | `utf8mb4` / `utf8mb4_general_ci` |
| PHP | 8.2.12 |
| XAMPP login | user `root`, empty password |

The old plan used `E:\Bookora`. That folder is not used. Code lives in `C:\xampp\htdocs\Bookora`, so Apache already serves it. No alias is needed.

Local database values:

```text
host: 127.0.0.1
database: bookora
user: root
password: empty
```

Keep the password in `config/db.php` for this local XAMPP project. Do not put real production passwords in Git.

---

## 2. Beginner coding rules

The original spec lists `models/` and `services/` classes. Skip those. Use simple page files.

- Use procedural PHP: `if`, `foreach`, functions, and `require`
- Keep SQL in the page or action file, with PDO prepared statements
- Share only small helpers:
  - `config/db.php`
  - `includes/header.php`
  - `includes/footer.php`
  - `includes/functions.php`
  - `includes/auth.php`
- Use HTML forms and `header('Location: ...')` redirects
- Use JavaScript only for small checks, such as matching passwords
- Skip Composer, MVC, OOP classes, frameworks, and REST APIs
- Add a short comment above each block that explains what it does
- Escape output with `htmlspecialchars()`
- Hash passwords with `password_hash()` and check them with `password_verify()`
- Keep CSS plain. Load `assets/css/common.css` first, then the page CSS file

Typical page pattern:

```php
<?php
require 'config/db.php';
require 'includes/functions.php';

// Load approved books for the public shop
$stmt = $pdo->prepare("SELECT * FROM books WHERE approval_status = ? AND status = ?");
$stmt->execute(['approved', 'active']);
$books = $stmt->fetchAll();
?>
```

Dashboard pages use `../` because they sit in a folder:

```php
<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('seller');
?>
```

---

## 3. Simple folder structure

```text
Bookora/
  index.php
  login.php
  register.php
  logout.php
  books.php
  book-details.php
  search.php
  category.php
  cart.php
  checkout.php
  place-order.php
  order-confirmation.php
  profile.php
  about.php
  contact.php
  style-guide.php
  404.php

  config/
    db.php

  includes/
    header.php
    footer.php
    functions.php
    auth.php

  buyer/
    dashboard.php
    my-orders.php
    order-details.php
    addresses.php

  seller/
    dashboard.php
    profile.php
    books.php
    add-book.php
    edit-book.php
    orders.php
    order-details.php
    earnings.php

  admin/
    dashboard.php
    sellers.php
    seller-details.php
    books.php
    book-approval.php
    categories.php
    orders.php
    order-details.php
    settings.php

  assets/css/
    common.css
    (one CSS file per visible page)
    buyer/
    seller/
    admin/

  assets/js/
    main.js

  assets/images/
  uploads/books/
  uploads/profile-images/

  database/
    schema.sql
    seed.sql

  .gitignore
  README.md
```

Do not create `models/` or `services/` folders.

Every visible page loads:

```html
<link rel="stylesheet" href="assets/css/common.css">
<link rel="stylesheet" href="assets/css/PAGE.css">
```

---

## 4. Beginner simplifications

These keep the shop working and avoid extra complexity.

| Topic | Beginner rule |
| ----- | ------------- |
| Categories | Flat list. No parent/child categories. |
| Book images | One main image when the seller uploads a book. |
| Email | Skip forgot-password email and email verification. |
| Guests | Guests can browse. Cart and checkout need login. |
| Stock | Recheck stock, then reduce it inside a simple PDO transaction. |
| Delivery | One default charge from `settings`, added once per seller in the cart. |
| Commission | Default 10% of the seller book subtotal. |
| Later extras | Returns, refunds, seller-specific commission, wishlist, banners, audit logs, and long reports. |

Used book condition values: Excellent, Good, Fair, Poor.

---

## 5. Database notes

Create the tables inside the existing empty `bookora` database. Use InnoDB, foreign keys, and `utf8mb4`.

```sql
USE bookora;
```

### 5.1 Tables for the first build

| Table | Purpose |
| ----- | ------- |
| `users` | All logins and roles |
| `seller_profiles` | Shop details and approval status |
| `buyer_profiles` | Buyer extra details |
| `buyer_addresses` | Saved delivery addresses |
| `categories` | Flat book categories |
| `books` | Book details owned by one seller |
| `book_images` | One main image path per book for now |
| `carts` | One cart per buyer |
| `cart_items` | Books inside a cart |
| `orders` | Parent order for the buyer |
| `seller_orders` | One suborder per seller |
| `order_items` | Purchased books, with title and price saved |
| `settings` | Site name, commission percent, delivery charge |
| `notifications` | Simple messages for users |

Skip these tables until the later optional step: `commission_rules`, `seller_ledger_entries`, `cod_collections`, `wishlists`, `banners`, `audit_logs`.

### 5.2 Simple column notes

**`users`**

- `id`, `name`, `email` (unique), `mobile`, `password`, `role`, `status`, `created_at`
- `role`: `superadmin`, `seller`, `buyer`
- `status`: `active`, `pending`, `rejected`, `suspended`
- Skip `email_verified_at`

**`seller_profiles`**

- `id`, `user_id`, `shop_name`, `shop_description`, `shop_address`, `city`, `province`
- `approval_status`: `pending`, `approved`, `rejected`
- `approved_by`, `approved_at`, `created_at`
- Document upload can wait. Superadmin can approve from the shop details.

**`buyer_profiles`**

- `id`, `user_id`, `profile_image`, `created_at`

**`buyer_addresses`**

- `id`, `buyer_id`, `full_name`, `mobile`, `address`, `city`, `province`, `postal_code`, `is_default`, `created_at`

**`categories`**

- `id`, `name`, `slug`, `description`, `status`, `created_at`
- Skip `parent_id`

**`books`**

- `id`, `seller_id`, `category_id`, `title`, `slug`, `author`, `publisher`, `isbn`, `edition`, `description`
- `book_type`: `new` or `used`
- `condition_note`: empty for new books; Excellent, Good, Fair, or Poor for used books
- `price`, `original_price`, `stock_quantity`
- `approval_status`: `pending`, `approved`, `rejected`
- `status`: `active` or `inactive`
- `created_at`, `updated_at`

**`book_images`**

- `id`, `book_id`, `image_path`, `is_primary`, `created_at`

**`carts` / `cart_items`**

- `carts`: `id`, `buyer_id`, `created_at`
- `cart_items`: `id`, `cart_id`, `book_id`, `quantity`, `created_at`
- Unique pair: `(cart_id, book_id)`

**`orders`**

- `id`, `order_number`, `buyer_id`, `subtotal`, `delivery_total`, `grand_total`
- `payment_method`: `cod`
- `payment_status`: `pending`, `collected`
- `order_status`: `pending`, `processing`, `shipped`, `delivered`, `cancelled`
- Receiver snapshot: `receiver_name`, `receiver_mobile`, `delivery_address`, `city`, `province`
- `created_at`

**`seller_orders`**

- `id`, `order_id`, `seller_id`, `subtotal`, `delivery_charge`
- `commission_percent`, `commission_amount`, `seller_earning`
- `order_status`, `created_at`

**`order_items`**

- `id`, `order_id`, `seller_order_id`, `book_id`, `book_title`, `seller_id`
- `unit_price`, `quantity`, `total_price`, `created_at`

**`settings`**

- `id`, `setting_key`, `setting_value`

**`notifications`**

- `id`, `user_id`, `title`, `message`, `is_read`, `created_at`

### 5.3 Seed data

Put seed rows in `database/seed.sql`:

- Site name: `Bookora`
- Default commission: `10`
- Default delivery charge: `100`
- One Superadmin user
- Sample categories: Programming, Computer Science, Business, Science, Mathematics, Literature, Novels, School Books, College Books, Competitive Exam Books

Create the Superadmin password in PHP so it is hashed, then insert the hash. A simple one-time setup page or a short PHP seed script is enough. Do not store a plain password in the database.

Suggested local Superadmin login for development:

```text
email: admin@bookora.local
password: admin123
```

Change this password after the first login demo.

### 5.4 Import order

1. Start Apache and MySQL in XAMPP
2. Open phpMyAdmin, or use the MySQL command line
3. Import `database/schema.sql`
4. Import `database/seed.sql`
5. Open `http://localhost/Bookora` and confirm there is no database error

---

## 6. Build order

| Step | Name | Result |
| ---- | ---- | ------ |
| 1 | Foundation | Folders, PDO, schema, seed, shared CSS, style guide |
| 2 | Login and register | Buyer, seller, and Superadmin can enter |
| 3 | Role pages | Wrong role cannot open another dashboard |
| 4 | Seller approval | Superadmin can approve or reject sellers |
| 5 | Books | Upload, edit, approve, and hide unapproved books |
| 6 | Public shop | Homepage, listing, search, details |
| 7 | Cart and checkout | Multi-seller cart and COD form |
| 8 | Orders | Parent order, seller suborders, stock update |
| 9 | Money and delivery | Commission, earnings, delivery charge, COD status |
| 10 | Dashboards and polish | Simple stats, profile, README, testing notes |

Do not start checkout before books can be approved and shown. Do not start dashboards before orders exist.

---

## 7. Step 1 — Foundation

**Goal:** Bookora opens in the browser, connects to `bookora`, and has a styled empty site.

### Files to create

- Folders listed in Section 3
- `config/db.php`
- `includes/header.php`, `footer.php`, `functions.php`, `auth.php`
- `database/schema.sql`, `database/seed.sql`
- `assets/css/common.css`
- `assets/js/main.js`
- `.gitignore`, `README.md`
- Placeholder PHP pages and one CSS file for each visible page
- `style-guide.php` and `assets/css/style-guide.css`

### `config/db.php` must

- Connect with PDO to `bookora`
- Use `utf8mb4`
- Throw errors on failure
- Fetch rows as associative arrays

### Shared CSS tokens

Put these in `assets/css/common.css`:

- Paper background `#F6F1E7`
- Card background `#FFFFFF`
- Ink text `#1F2430`
- Muted text `#6B7280`
- Accent `#C45C26`
- Accent dark `#9A4318`
- Forest `#2F6F4E`
- Gold `#C9A227`
- Danger `#B42318`
- Border `#E4D9C8`

### Style guide must show

- Colors, headings, buttons, forms, book cards, badges, tables, and alerts

### Step 1 done when

- [ ] `http://localhost/Bookora` opens
- [ ] PDO connects to `bookora`
- [ ] All first-build tables exist
- [ ] Superadmin seed user exists
- [ ] `style-guide.php` shows the Bookora colors and components
- [ ] Every visible page has its own CSS file

---

## 8. Step 2 — Login and register

**Goal:** A buyer, seller, and Superadmin can log in and land on the right page.

### Files to create or finish

- `register.php` + `assets/css/register.css`
- `login.php` + `assets/css/login.css`
- `logout.php`
- Buyer, seller, and admin dashboard shells

### Rules

- Buyer fields: name, email, mobile, password, confirm password
- Seller also fills shop name, shop address, city, and province
- Hash the password before saving
- Buyer status: `active`. Also create `buyer_profiles` and an empty cart
- Seller status: `pending`. Also create `seller_profiles`
- After login, save `user_id`, `role`, and `name` in `$_SESSION`
- Redirect:
  - Superadmin → `admin/dashboard.php`
  - Approved seller → `seller/dashboard.php`
  - Buyer → `buyer/dashboard.php`
- Pending, rejected, and suspended sellers can log in only to see a waiting or blocked message
- Show a simple error if email or password is wrong

### Step 2 done when

- [ ] Buyer can register and log in
- [ ] Seller can register and sees pending status
- [ ] Superadmin can log in
- [ ] Logout clears the session

---

## 9. Step 3 — Role pages

**Goal:** Each role stays in its own area.

### Files to finish

- `includes/auth.php` with `require_login()` and `require_role($role)`
- Protect every page in `buyer/`, `seller/`, and `admin/`

### Rules

- If the user is not logged in, send them to `login.php`
- If the role is wrong, send them to their own dashboard or the homepage
- A seller cannot open another seller's book or order later. Add that check when those pages exist.

### Step 3 done when

- [ ] Guest cannot open dashboards
- [ ] Buyer cannot open seller or admin pages
- [ ] Seller cannot open admin pages

---

## 10. Step 4 — Seller approval

**Goal:** Superadmin decides who can sell.

### Files to create

- `admin/sellers.php`
- `admin/seller-details.php`
- Matching admin CSS files
- `seller/profile.php`

### Rules

- Superadmin sees pending, approved, and rejected sellers
- Approve sets seller `approval_status` to `approved` and user `status` to `active`
- Reject sets seller `approval_status` to `rejected` and user `status` to `rejected`
- Save a simple notification for the seller
- Approved seller can edit shop name, address, and description

### Step 4 done when

- [ ] Superadmin can approve a seller
- [ ] Superadmin can reject a seller
- [ ] Approved seller can open the seller dashboard
- [ ] Rejected seller stays blocked from seller tools

---

## 11. Step 5 — Books

**Goal:** Approved sellers can submit books, and Superadmin can publish them.

### Files to create

- `admin/categories.php`
- `seller/books.php`, `seller/add-book.php`, `seller/edit-book.php`
- `admin/books.php`, `admin/book-approval.php`
- Matching CSS files
- `uploads/books/` for cover images

### Rules

- Only an approved seller can add a book
- New books start as `pending`
- Used books must have a condition
- Each book belongs to one seller
- Upload only `jpg`, `jpeg`, `png`, or `webp`
- Save the file with a new generated name
- Seller can change stock and price
- If title, price, condition, or image changes, set the book back to `pending`
- Superadmin can approve or reject the book

### Step 5 done when

- [ ] Superadmin can add and edit categories
- [ ] Seller can upload a new or used book
- [ ] Superadmin can approve or reject it
- [ ] Unapproved books stay hidden from the public site

---

## 12. Step 6 — Public shop

**Goal:** Visitors can find approved books on a catchy Bookora site.

### Build in this order

1. Finish header, navbar, and footer in `common.css`
2. `index.php` + `assets/css/index.css`
3. `books.php`, `search.php`, `category.php`
4. `book-details.php`
5. `about.php`, `contact.php`, `404.php`

### Homepage must include

- Sticky Bookora header
- Hero with tagline “Find your next book.”
- Search box
- Browse Books and Start Selling buttons
- Category tiles
- Newly added, new, and used book rows
- Sell-on-Bookora banner
- Footer

### Rules

- Show only approved, active books from approved sellers
- Guests can browse
- Add to cart sends a guest to login

### Step 6 done when

- [ ] Homepage looks clear on desktop and mobile
- [ ] Search and category filter work
- [ ] Book details page works
- [ ] Public pages use their own CSS files

---

## 13. Step 7 — Cart and checkout

**Goal:** A logged-in buyer can prepare a multi-seller COD order.

### Files to create or finish

- `cart.php`
- `checkout.php`
- `buyer/addresses.php`
- Matching CSS files

### Rules

- Login is required
- Group cart items by seller
- Quantity cannot go above stock
- Show each seller's delivery charge from settings
- Checkout asks for receiver name, mobile, address, city, and province
- Buyer can pick a saved address or type a new one
- Payment method is COD only
- Show the grand total before the buyer confirms

### Step 7 done when

- [ ] Buyer can add books from more than one seller
- [ ] Cart totals and delivery charges are correct
- [ ] Checkout page is complete and styled

---

## 14. Step 8 — Orders

**Goal:** One checkout creates one parent order and one suborder per seller.

### Files to create

- `place-order.php`
- `order-confirmation.php`
- `buyer/my-orders.php`, `buyer/order-details.php`
- `seller/orders.php`, `seller/order-details.php`
- `admin/orders.php`, `admin/order-details.php`

### Simple order steps

1. Confirm the buyer is logged in
2. Read the cart again
3. Recheck that each book is still approved and in stock
4. Start a PDO transaction
5. Create the parent `orders` row
6. Create one `seller_orders` row for each seller
7. Create `order_items` and save the book title and price
8. Reduce stock
9. Clear the cart
10. Save notifications
11. Commit, or roll back if anything fails
12. Redirect to the confirmation page

Commission can be saved as `0` in this step if needed, then filled in Step 9. It is better to calculate the 10% commission here so money values are stored at order time.

Seller can update their own suborder: pending, processing, shipped, delivered, cancelled.

### Step 8 done when

- [ ] Three-seller checkout creates one parent order and three seller orders
- [ ] Stock decreases correctly
- [ ] Buyer sees order confirmation
- [ ] Each seller sees only their own suborder

---

## 15. Step 9 — Money and delivery

**Goal:** Bookora stores commission, earnings, delivery, and COD status.

### Rules

```text
Commission = Book Subtotal × 10 / 100
Seller Earning = Book Subtotal - Commission
Buyer Total = Book Subtotal + Delivery Charge
```

- Read the commission percent and delivery charge from `settings`
- Store commission and earning on `seller_orders` when the order is placed
- Later setting changes do not rewrite old orders
- Delivery charge stays outside commission
- Superadmin can mark parent order payment as `pending` or `collected`
- Seller earnings page adds up `seller_earning` from that seller's orders

### Files to create

- `seller/earnings.php`
- `admin/settings.php`
- Matching CSS files

### Step 9 done when

- [ ] Commission is stored on each seller order
- [ ] Seller can see earnings
- [ ] Superadmin can change the default commission and delivery charge
- [ ] Superadmin can mark COD as collected

---

## 16. Step 10 — Dashboards and polish

**Goal:** Each role has a simple working control panel, and the project is ready to demo.

### Buyer

- Dashboard counts: orders
- Orders, addresses, profile
- Notifications list

### Seller

- Counts: books, pending books, orders, earnings
- Books, orders, earnings, profile

### Superadmin

- Counts: users, pending sellers, pending books, orders, sales
- Sellers, books, categories, orders, settings

### Also finish

- `profile.php` for name, mobile, and password change
- Simple testing notes in `README.md`
- Protect `uploads/` so PHP files cannot run there
- Check every page has CSS and works on a small screen

### Later optional extras

Build these only after the core shop works:

- Wishlist
- Homepage banners
- Audit logs
- Seller-specific commission
- Returns and refunds
- Longer reports

### Step 10 done when

- [ ] Buyer, seller, and Superadmin dashboards show real counts
- [ ] Main workflows work from register to delivered COD order
- [ ] README explains how to open Bookora on XAMPP

---

## 17. First coding session

Start with Step 1 only.

1. Create the folders and `config/db.php`
2. Write and import `database/schema.sql` and `database/seed.sql`
3. Add `common.css`, header, footer, and `style-guide.php`
4. Add placeholder pages and one CSS file per page
5. Open `http://localhost/Bookora/style-guide.php`

After that, continue with Step 2.

---

## 18. Simple testing notes

Check these before calling the first demo done:

- Buyer register, login, logout
- Seller register stays pending until approval
- Wrong role cannot open another dashboard
- Unapproved books stay hidden
- Search and category filter
- Multi-seller cart and COD checkout
- Stock goes down after an order
- Seller sees only own orders
- Commission and delivery totals look correct
- Empty form fields show a clear error

---

## 19. Build checklist

- [ ] Step 1 Foundation
- [ ] Step 2 Login and register
- [ ] Step 3 Role pages
- [ ] Step 4 Seller approval
- [ ] Step 5 Books
- [ ] Step 6 Public shop
- [ ] Step 7 Cart and checkout
- [ ] Step 8 Orders
- [ ] Step 9 Money and delivery
- [ ] Step 10 Dashboards and polish

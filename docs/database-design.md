# Bookora Database Design

Database name: `bookora`

## Main tables

- `users` stores Superadmin, seller, and buyer logins
- `seller_profiles` stores shop details and approval status
- `buyer_profiles` and `buyer_addresses` store buyer details
- `categories`, `books`, and `book_images` store the catalog
- `carts` and `cart_items` store the buyer cart
- `orders`, `seller_orders`, and `order_items` store parent orders and seller suborders
- `settings` stores commission and delivery values
- `notifications`, `wishlists`, `banners`, and `audit_logs` support the rest of the site

Import `database/schema.sql` for a new database. Import `database/upgrade.sql` if the first tables already exist.

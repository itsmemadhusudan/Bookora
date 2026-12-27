# Bookora

Bookora is a beginner-friendly multi-vendor book marketplace. The public brand is **Bookora**.

## Folder structure

- `config/` database and app settings
- `includes/` shared header, footer, auth, CSRF, and helpers
- `actions/` form processing files
- `buyer/`, `seller/`, `admin/` role pages
- `assets/` CSS, JavaScript, and images
- `uploads/` book covers and profile images
- `database/` schema, seed, and upgrade files
- `docs/` project plans

## Open the project

1. Start Apache and MySQL in XAMPP.
2. Import `database/schema.sql` and then `database/seed.sql` into the `bookora` database.
3. If the site was created earlier, also import `database/upgrade.sql`.
4. Open [http://localhost/Bookora](http://localhost/Bookora).

## Local Superadmin login

- Email: `admin@bookora.local`
- Password: `admin123`

If login fails, run `database/create-admin.php` once with PHP.

## Optional demo accounts

Run `php database/seed-demo.php` to add sample sellers, a buyer, and approved books.

- Seller: `seller1@bookora.local` / `seller123`
- Seller: `seller2@bookora.local` / `seller123`
- Buyer: `buyer@bookora.local` / `buyer123`

## Specified page names

- `loginpage.php`
- `registration.php`
- `bookingpage.php`
- `bookingdetailpage.php`
- `cart.php`
- `profile.php`

The older names `login.php`, `register.php`, `books.php`, and `book-details.php` still work.

## Main roles

- Buyer: browse books, wishlist, cart, checkout, orders
- Seller: register, wait for approval, upload books, manage own orders
- Superadmin: approve sellers and books, manage users, orders, COD, banners, and settings

## Notes

- Payment is cash on delivery only.
- Default commission is 10% of the seller book subtotal.
- Default delivery charge is Rs. 100 per seller in the cart.
- Forms use CSRF tokens.

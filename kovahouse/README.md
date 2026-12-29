# Marteru Vari Palakova — Kova House website

A complete sweets shop website built with **plain PHP + MySQL + HTML/CSS/JavaScript**.
No framework and no build step. It runs on XAMPP or any normal Apache + PHP hosting.

---

## 1. Run it on your computer (XAMPP)

1. **Copy the folder.** Put the `kovahouse` folder inside `C:\xampp\htdocs\`.
   You should end up with `C:\xampp\htdocs\kovahouse\index.php`.
2. **Start XAMPP.** In the XAMPP Control Panel, start **Apache** and **MySQL**.
3. **Create the database.**
   - Open http://localhost/phpmyadmin
   - Click **Import**, choose `kovahouse/database/kovahouse.sql`, and press **Go**.
   - This creates the `kovahouse` database with all 25 products, branches and reviews.
4. **Open the site** at http://localhost/kovahouse

The default XAMPP login (user `root`, empty password) is already set in `config/config.php`.
If your MySQL uses a password or a different port, change `DB_USER`, `DB_PASS` or `DB_PORT` there.

**Requirements:** PHP 8.0 or newer, with the `pdo_mysql`, `mbstring` and `fileinfo` extensions.
XAMPP has all three turned on by default.

---

## 2. Try the full shopping flow

1. **Add sweets as a guest.** On the home page, press **Add to Cart**. The cart drawer slides open.
2. **Log in.** Press **Login**, enter any 10-digit mobile starting with 6–9, and press **Send OTP**.
   - In development mode the 4-digit code is shown in the panel as `Code: 1234`, so no SMS is needed.
   - First-time users are asked for their name.
   - Anything already in the cart stays in the cart after login.
3. **Check out.** Press **Proceed to Delivery & Checkout**, add an address (or press **Locate Current GPS Pin**), and pick a delivery slot.
4. **Pay.**
   - **UPI:** Press **Confirm Order**. In development mode the payment is auto-approved and the "Order Successfully Placed" popup appears.
   - **COD:** Open the COD tab and confirm. You are taken to the live order tracking page.
5. **Admin area.** Open http://localhost/kovahouse/admin
   - The **first visit** asks you to create the owner login. This screen appears only once.
   - Moving an order to Packing, Dispatched or Delivered also updates the customer's tracker.

---

## 3. Folder guide

| Folder / file | What it holds |
|---|---|
| `index.php`, `checkout.php`, `payment.php`, `order.php`, `orders.php`, `invoice.php`, `contact.php`, `our-story.php` | The pages customers see |
| `api/` | Small JSON endpoints the pages call: login/OTP, cart, address, order, contact |
| `admin/` | Back office: products and photos, orders, inquiries |
| `includes/` | Shared PHP: helpers, login, cart and catalogue logic, header/footer and panels |
| `config/` | Settings: database, brand details, delivery fee, UPI ID, OTP rules |
| `assets/css`, `assets/js`, `assets/images` | Styles, scripts, logo and page images |
| `uploads/products/` | Product photos (admin uploads land here) |
| `database/kovahouse.sql` | Tables plus starter data |

The `config`, `includes` and `database` folders are blocked from the browser by `.htaccess` files.
PHP files can't run inside `uploads/`.

---

## 4. Common changes

| To change… | Where |
|---|---|
| Product prices, pack sizes, photos, names | Admin → Products (no code needed) |
| Delivery fee (₹80), free-delivery limit (₹500), 1 PM same-day cutoff | `config/config.php` |
| Phone, email, WhatsApp number, FSSAI number, UPI ID | `config/config.php` |
| Colours and fonts | The top of `assets/css/style.css` (`:root` variables) |
| Hero, story and branch photos | Replace the files in `assets/images/`, keeping the same names |

The included product photos are simple placeholders. Upload real photos from the admin panel.

---

## WhatsApp order alerts (Meta Cloud API)

After every order (COD or paid), the site sends the order details to the owner's WhatsApp
(`WHATSAPP_NUMBER` in `config/config.php`) automatically. The customer does not press anything.
It sends **from** a WhatsApp Business number registered with Meta **to** the owner's number.

1. **Meta app.** Go to https://developers.facebook.com → My Apps → Create App → type **Business** →
   add the **WhatsApp** product. Meta creates a Business account and a free **test sending number**.
2. **Recipient.** In WhatsApp → API Setup → "To", add **+91 96668 33378** and enter the code WhatsApp sends to it.
   (A test number can only send to up to 5 numbers added here. For a permanent setup, add your own
   business number under WhatsApp → Phone numbers; it must not be the owner's 96668 33378.)
3. **Template.** WhatsApp Manager → Message templates → Create → category **Utility**, name `new_order_alert`,
   language **English** (`en`), body:

   ```
   New order received: {{1}}

   Customer: {{2}}
   Mobile: {{3}}
   Items: {{4}}
   Payment: {{5}}
   Total: {{6}}
   Delivery address: {{7}}
   Location: {{8}}
   Delivery slot: {{9}}

   Please prepare and dispatch this order.
   ```
   Add sample values when asked, submit, and wait for **Approved** (usually minutes, up to 24 hours).
4. **Permanent token.** business.facebook.com → Settings → Users → **System users** → Add (Admin) →
   Assign assets → your app + WhatsApp account (full control) → **Generate token** with
   `whatsapp_business_messaging` and `whatsapp_business_management`, expiry **Never**.
   (The token on the API Setup page expires after 24 hours, so don't use it.)
5. **Config.** In `config/config.php` (or `config/config.local.php` on the live server):
   ```php
   define('WA_ALERT_PROVIDER', 'cloud');
   define('WA_CLOUD_TOKEN', 'EAAG...');          // token from step 4
   define('WA_CLOUD_PHONE_ID', '1234567890');    // API Setup → "Phone number ID" of the sending number
   ```
6. **Test.** Place a COD order. If no message arrives, look in `C:\xampp\apache\logs\error.log`
   for a line starting with "WhatsApp order alert"; it contains Meta's error message.

Cost: Meta charges per Utility message (roughly ₹0.11–₹0.15 each in India in 2026, plus GST) once a
payment method is added in WhatsApp Manager.

---

## 5. Going live (production checklist)

1. **Switch to production mode.** In `config/config.php`, set `APP_ENV` to `'production'`.
   - This hides the on-screen OTP code.
   - This turns off auto-approved UPI payments.
2. **Connect SMS / WhatsApp OTP.** Fill in `send_otp_sms()` at the bottom of `api/auth.php` with your provider (MSG91, Twilio, Gupshup…). It should return `true` when the message is sent.
3. **Connect payments.** Fill in `verify_upi_payment()` at the bottom of `api/order.php` with your payment gateway (Razorpay, Cashfree, PhonePe PG…). It should return the payment reference when the money is received, or `null` if it is not received yet. The `collect` action in the same file is where a UPI collect request would go.
4. **Set the real UPI ID.** Put your merchant ID in `MERCHANT_UPI_ID` in `config/config.php`.
5. **Use a dedicated database user.** Create a MySQL user with a strong password instead of `root`.
6. **Turn on HTTPS.** The session cookie becomes secure automatically.
7. **Google sign-in.** The button is a placeholder. It needs Google OAuth keys before it can work.

---

## 6. Troubleshooting

| Problem | Fix |
|---|---|
| Blank page or "Service unavailable" | MySQL isn't running, or the database wasn't imported. |
| Links or images go to the wrong address | Hard-code `define('BASE_URL', '/kovahouse');` near the top of `config/config.php`. |
| "Your session expired" | Refresh the page. The security token is renewed on every page load. |
| Image upload fails | Make sure `uploads/products/` is writable. The file must be JPG, PNG or WEBP and 3 MB or smaller. |

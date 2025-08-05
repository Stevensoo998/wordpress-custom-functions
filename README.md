## 🔐 1. `form-token-generator.php`
This script creates a **temporary token-based registration URL** for QR-based form access. Once the token expires (e.g., after 15 minutes), a new token will be generated automatically.

### How it works:
- `generate_dynamic_form_url()` creates a token and expiry.
- `redirect_to_dynamic_form()` checks and redirects to the expiring token URL.
- `validate_form_token()` denies access if the token is invalid or expired.

### Use case:
For secure event or product registration forms that are accessed via QR code but must expire after a certain time to prevent abuse.

> ⚠️ This only works for WordPress pages. Make sure your pages are named `iconcierge-register` and `register-form`, or update the slugs accordingly.

---

## 📩 2. `cf7-send-third-email.php`
This hook **sends a third email** to a fixed email address (e.g., sales/admin) when a specific Contact Form 7 form is submitted.

### Key Features:
- Targets only a specific form via its ID (e.g., `11933`).
- Sends form data such as name, phone, email, and referral details.
- Email is formatted in HTML and sent from a custom sender.

> 🛠️ Update the `target_form_id` and recipient email (`your-email@example.com`) to match your needs.

---

## 🎛️ 3. `cf7-select2-enhancer.php`
This script **adds Select2 UI enhancements** (multi-select, searchable dropdown) to Contact Form 7 fields.

### Usage:
Add `class="js-example-basic-multiple"` to your CF7 dropdown field shortcode.

```html
[select* your-dropdown class:js-example-basic-multiple multiple "Option 1" "Option 2"]
```

> 📦 Uses CDN: JS and CSS are pulled from `cdn.jsdelivr.net`.

---

## 🛒 4. `woo-multiple-product-cart.php`
Allows you to **add multiple WooCommerce products to the cart** at once via a single URL.

### Example URL:
```
https://yourdomain.com/?add_multiple_to_cart=123,456,789
```

### How it works:
- Accepts comma-separated product IDs.
- Automatically redirects to the cart page.

> ✅ Great for marketing campaigns or product bundles.

---

## 💸 5. `woo-anni30-coupon-logic.php`
Custom coupon logic for the `anni30` coupon code.

### Logic:
- If item price ≥ $100: apply `$30 * quantity` discount.
- If total line subtotal ≥ $100: apply `$30` discount once.
- Otherwise: no discount.

### Purpose:
Supports both **expensive single items** and **multiple cheap items** as long as the subtotal hits $100.

> 🧪 Tested with standard WooCommerce pricing logic.

---

## 🛑 .gitignore
Make sure to add the following to `.gitignore` to prevent uploading sensitive info:
```
config.php
.env
*.log
*.bak
```

---

## 🔧 How to Use
1. Place any file you need inside your active theme’s `functions.php` or include via `require_once`.
2. Or convert them into a simple plugin.

---

## 📝 Notes
- All code assumes you're using standard WordPress and WooCommerce hooks.
- Some features (like CF7 hooks) depend on specific plugin versions.
- Always test in a staging environment before deploying to live.

---

## 📬 Questions?
Open an issue or reach out if you need help adapting any of these functions to your own site.

---

Enjoy! 🎉
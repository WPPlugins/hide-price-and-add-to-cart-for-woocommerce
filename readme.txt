=== Hide Price and Add to Cart for WooCommerce ===
Contributors: woomanagers
Tags: hide price woocommerce, woocommerce catalog mode, hide add to cart woocommerce, woocommerce b2b, role based pricing woocommerce
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Hide product prices and the Add to Cart button in WooCommerce with rule-based control. Perfect for B2B, wholesale, and catalog mode stores.

== Description ==

**[Hide Price and Add to Cart for WooCommerce](https://b2bmanagers.com/extensions/hide-price-and-add-to-cart-for-woocommerce/)**, by B2B Managers, gives store owners full rule-based control over pricing visibility and purchase options — no coding required.

Create unlimited visibility rules and define exactly who sees prices and the Add to Cart button, and on which products. Each rule lets you target specific products, categories, tags, or brands, and apply it to specific user roles, individual users, or guest visitors.

Whether you're running a wholesale store, a B2B shop, a members-only catalog, or a quote-based business — this plugin makes conditional pricing visibility simple and flexible.

= Why Use This Plugin? =

Many WooCommerce stores need to control who can see prices and buy products. Common scenarios include:

* Hide prices from guest users until they register or log in
* Show pricing only to approved wholesale or B2B customers
* Replace "Add to Cart" with a "Request a Quote" or "Contact Us" button
* Convert your WooCommerce store into a browse-only product catalog
* Restrict purchasing for specific products or entire categories by user role

= Key Features =

**Unlimited Hide Rules**
Create as many rules as your store needs. Each rule is managed independently, giving you granular control across your entire catalog.

**Hide Price with Custom Replacement Text**
* Completely hide the product price
* Replace it with any custom text — e.g., "Login to See Price", "Call for Price", "Request a Quote", or "Members Only"
* Leave the price area blank if preferred

**Hide Add to Cart Button — Two Replacement Options**
* Remove the Add to Cart button entirely
* Replace it with plain custom text (e.g., "Contact Us for Pricing")
* Replace it with a styled custom link button pointing to any URL — your contact page, a quote form, a WhatsApp chat link, an email address, or any external page

**Works on Shop Pages AND Single Product Pages**
Rules apply both on archive/shop listing pages and on individual product pages, so your store looks consistent everywhere.

**Supports All WooCommerce Product Types**
Rules are applied correctly across simple products, variable products (including individual variations), grouped products, external/affiliate products, and WooCommerce Subscriptions.

**Precise Product Targeting**
Control which products each rule applies to:
* Apply to all products in your store with one click
* Target specific individual products
* Target entire product categories
* Target products by tag
* Target products by brand (compatible with brand taxonomy plugins)

**Flexible User & Role Targeting**
Control which visitors each rule applies to:
* Target specific individual user accounts by name
* Target any WordPress or WooCommerce user role — including Guests, Customers, Subscribers, Wholesalers, or any custom role
* If no user or role is specified, the rule applies to everyone

**Results Cached for Performance**
Rules are cached using WordPress object cache, so your store runs fast even with many rules active.

**Developer-Friendly with Custom Hooks**
Extend and customize the plugin's behavior using built-in filters:
* `b2bmanagers_replace_price_text` — Filter the replacement text shown instead of the price
* `b2bmanagers_replace_add_to_cart_text` — Filter the replacement text shown instead of the Add to Cart button
* `b2bmanagers_custom_button_atts` — Filter the class and style attributes of the custom link button
* `wmhp_hide_price_register_post_type` — Customize the Hide Price Rules post type registration

The older `woomanagers_replace_price_text`, `woomanagers_replace_add_to_cart_text` and `woomanagers_custom_button_atts` filters still run, so code written for earlier versions keeps working. New code should use the `b2bmanagers_` names.

**Translation Ready**
Fully internationalized with a `.pot` file included. Ready for translation into any language.

**Built to WordPress and WooCommerce Standards**
* Follows official WordPress coding standards
* Nonce verification and data sanitization on all inputs
* Integrates natively into the WooCommerce admin menu
* No bloat — only loads what it needs

= Perfect For =

* **Wholesale WooCommerce Stores** — Show prices only to approved wholesale accounts
* **B2B eCommerce Websites** — Gate pricing behind login for business customers
* **Catalog Mode Shops** — Let visitors browse products without seeing prices or buying
* **Membership-Based Stores** — Restrict pricing visibility to paid members
* **Quote-Based Businesses** — Replace Add to Cart with a quote request button
* **Manufacturer & Distributor Sites** — Display your product range without enabling direct purchases
* **Private or Invite-Only Stores** — Restrict all purchasing to specific registered users

= Use Cases =

* Hide all prices for guest (non-logged-in) visitors
* Show prices only to users with the "Wholesaler" role
* Replace "Add to Cart" with a WhatsApp button for a specific product category
* Hide pricing on a specific brand's products for retail customers
* Create a catalog-only experience for trade show or brochure-style stores
* Allow browsing but require login before any purchase can be made

= Free and Pro =

Everything described above is included in this free plugin, with no rule limits, no time limits and no locked settings.

For stores that need more, [Hide Price & Add to Cart Pro for WooCommerce](https://b2bmanagers.com/extensions/hide-price-add-to-cart-pro/) is available from B2B Managers. It adds:

* Geolocation targeting — show or hide prices by country, state, city or ZIP code
* Inline enquiry forms — replace the Add to Cart button with a Contact Form 7, WPForms or Gravity Forms form
* Variable product selectors on shop and archive pages
* A global performance settings panel

The free plugin works on its own and does not require the Pro version.

= Part of the B2B Managers range =

Hide Price and Add to Cart is part of a free range of B2B and wholesale tools for WooCommerce by B2B Managers. Each plugin works on its own and they work well together:

* [Role Based Pricing for WooCommerce](https://wordpress.org/plugins/wmgrs-role-based-pricing-for-woocommerce/) — wholesale and trade prices per user role.
* [Tiered Pricing for WooCommerce](https://wordpress.org/plugins/wmgrs-tiered-pricing-for-woocommerce/) — quantity-based bulk discounts.
* [Catalog Access Rules for WooCommerce](https://wordpress.org/plugins/wmgrs-catalog-access-rules-for-woocommerce/) — hide products or categories from guests or selected roles.
* [Minimum Order Quantity & Amount for WooCommerce](https://wordpress.org/plugins/wmgrs-minimum-order-quantity-amount-for-woocommerce/) — minimum quantities, pack sizes and a minimum order amount.
* [Request a Quote for WooCommerce](https://wordpress.org/plugins/wmgrs-request-a-quote-for-woocommerce/) — let customers request a quote instead of checking out.
* [Registration Form & Account Approval for WooCommerce](https://wordpress.org/plugins/wmgrs-registration-form-account-approval-for-woocommerce/) — custom registration fields and manual approval of new customer accounts.
* [Tax and VAT Exempt for WooCommerce](https://wordpress.org/plugins/wmgrs-tax-and-vat-exempt-for-woocommerce/) — VAT number field and tax-exempt customers.
* [Hide Payment & Shipping Methods by User Role for WooCommerce](https://wordpress.org/plugins/hide-payment-and-shipping-methods-for-woocommerce/) — a different checkout for each customer group.

= Documentation and support =

Documentation, setup guides and the full B2B Managers extension catalogue are on [b2bmanagers.com](https://b2bmanagers.com/). For questions about this plugin, visit the [plugin page](https://b2bmanagers.com/extensions/hide-price-and-add-to-cart-for-woocommerce/) or use the wordpress.org support forum.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install it directly from the WordPress plugin directory.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Make sure WooCommerce is installed and active — this plugin requires it.
4. Navigate to **WooCommerce → Hide Price Rules** in your admin menu.
5. Click **Add New** (the editor opens as "Add new Rule"), give the rule a title, and configure your settings:
   - Under **Hide Price & Add to Cart**: choose whether to hide the price, set replacement text, hide the Add to Cart button, and choose whether to replace it with text or a custom link button.
   - Under **Users & Roles**: select individual users and/or user roles the rule applies to.
   - Under **Products & Taxonomies**: select whether to apply to all products, or pick specific products, categories, tags, or brands.
6. Publish the rule. It takes effect immediately on your storefront.

== Frequently Asked Questions ==

= Does this plugin work with variable products? =
Yes. Rules are applied correctly to variable products. When a variation is displayed, the plugin looks up the parent product to check which rules apply, ensuring consistent behavior across all variations.

= Can I create different rules for different user roles? =
Yes. Each rule lets you target one or more user roles independently. For example, you can create one rule that hides prices for Guests, and a separate rule that hides the Add to Cart button for Customers but not Wholesalers.

= Can I target individual user accounts, not just roles? =
Yes. In addition to targeting roles, you can select specific registered users by name so a rule applies only to those accounts.

= Can I hide prices on just specific products, not the whole store? =
Yes. Each rule can be scoped to specific products, categories, tags, or brands — or set to apply to all products. You have full control.

= Can I replace the Add to Cart button with a link to my WhatsApp or contact form? =
Yes. Choose "Replace with custom link button", enter your button text, and paste any URL — including a WhatsApp chat link (https://wa.me/...), a contact page, a quote form, or any external URL.

= Does it work on both the shop/category pages and single product pages? =
Yes. Rules are enforced on both archive (shop, category, tag) pages and on single product pages.

= Will hiding prices affect my SEO? =
No. The plugin hides prices at the display level using WooCommerce's standard price filter. Product pages remain fully indexable by search engines.

= Does this plugin require WooCommerce? =
Yes. WooCommerce must be installed and activated. If WooCommerce is not active, the plugin stays active but does nothing and shows an admin notice until WooCommerce is activated.

= How many rules can I create? =
Unlimited. There is no cap on the number of rules.

= Is this plugin compatible with WooCommerce Subscriptions? =
Yes. The Add to Cart replacement logic explicitly handles WooCommerce Subscription product types.

= Is there a Pro version? =
Yes. [Hide Price & Add to Cart Pro for WooCommerce](https://b2bmanagers.com/extensions/hide-price-add-to-cart-pro/) adds geolocation targeting (country, state, city, ZIP code), inline enquiry forms (Contact Form 7, WPForms, Gravity Forms), variable product selectors on archive pages and a global performance settings panel. Every feature listed on this page is included in the free plugin.

= Where can I find documentation? =
Setup guides and documentation are on the [plugin page](https://b2bmanagers.com/extensions/hide-price-and-add-to-cart-for-woocommerce/) at b2bmanagers.com. For help, open a topic in the wordpress.org support forum for this plugin.

= What happens to my rules if I delete the plugin? =
When you delete the plugin from the Plugins screen, it asks whether to keep your Hide Price Rules or delete them too. Kept rules come back if you install the plugin again. If Hide Price & Add to Cart Pro or the B2B Managers Suite is installed, the rules are always kept because they use them.

= Can I use this on a WordPress Multisite? =
The plugin is designed for standard WordPress installations. Multisite support has not been officially tested.

== Screenshots ==

1. Rule list — manage all your hide price rules from the WooCommerce admin menu.
2. Hide Price & Add to Cart settings — configure price hiding and button replacement options per rule.
3. Users & Roles targeting — select which individual users or user roles the rule applies to.
4. Products & Taxonomies targeting — apply the rule to all products, or specific products, categories, tags, or brands.
5. Frontend example — price replaced with custom text on a product page.
6. Frontend example — Add to Cart button replaced with a custom link button.
7. Button Styling options — add custom CSS classes, remove the default button style, and set colors, dimensions, spacing, and custom CSS for the custom link button.

== Changelog ==

= 1.0.6 =
* Fix: Products with a hidden Add to Cart button can no longer be added to the cart through a theme's own product-card button, a quick view or a direct add-to-cart link. The rule is now enforced in the cart, and such a product is removed from a cart it was already in.
* New: Products with a hidden Add to Cart button get the `wmhp-atc-hidden` CSS class on shop and category pages.
* Dev: New `b2bmanagers_hide_atc_block_purchase` filter. Return false to hide the button without blocking the purchase.

= 1.0.5 =
* Brand: WooManagers is now B2B Managers. The author name and links now point to b2bmanagers.com. Your rules and settings are unchanged.
* Dev: New filter names `b2bmanagers_replace_price_text`, `b2bmanagers_replace_add_to_cart_text` and `b2bmanagers_custom_button_atts`. The old `woomanagers_*` names still run, so existing customisations keep working; please switch to the new names.
* New: Deleting the plugin from the Plugins screen asks whether to keep or delete your Hide Price Rules. Rules are kept unless you choose to delete them.
* Fix: If a rule uses a form option saved while the Pro version was active, the replacement text is shown instead of leaving the product with no button.
* Compatibility: Tested with WooCommerce 11.2.

= 1.0.4 =
* Compatibility: Tested with WooCommerce 11.1.
* Readme: Added documentation and support links, a Free and Pro comparison and the WMGRs B2B range.

= 1.0.3 =
* Fix: Brand targeting and tag targeting now save every selected term (the tag and brand fields only kept the last selection).
* Fix: Theme template overrides in `yourtheme/woocommerce/wm-hide-price/` are now found.
* Fix: Rule lists are filtered on every call so add-ons see a consistent set of rules within a request; caches are flushed when a rule is trashed, restored or deleted.
* Fix: Prices and buttons are no longer replaced in WooCommerce REST API (wc/v3) responses used by back-office integrations. Storefront and Store API behaviour is unchanged.
* Fix: Bundled translations now load (the language path was incorrect) and the text domain matches the plugin slug so WordPress.org language packs can be delivered.
* Fix: Duplicate element IDs and doubled `checked` attributes in the rule editor.
* Tweak: Inputs are sanitised per field type; the custom link URL is validated as a URL.
* Tweak: Admin assets load only on the Hide Price Rule screens.
* Tweak: Requires PHP 7.4+ and WordPress 6.2+; declares compatibility with WooCommerce High-Performance Order Storage and block-based Cart & Checkout.
* Dev: New `wmhp_should_apply_rules` filter and `wmhp_after_single_add_to_cart_replacement` action.

= 1.0.2 =
* New: Button styling options for the custom link button — add your own CSS classes, optionally remove the default button class, and set background color, text color, width, height, padding, margin, border radius and font size.
* New: Additional CSS field for applying extra style declarations to the custom link button.
* New: `woomanagers_custom_button_atts` filter to modify the button class and style attributes programmatically.
* New: Bundled translations for German, French, Spanish, Italian, Portuguese (Brazil), Dutch, Russian, Japanese and Polish.
* Tweak: Regenerated the translation template (.pot) and corrected outdated plugin name and description strings.
* Tweak: Updated the plugin version constant used for asset cache busting.
* Compatibility: Tested up to WordPress 7.1.

= 1.0.1 =
* Fix: Corrected price hiding for variable product variations.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.6 =
Hide Add to Cart rules are now enforced in the cart, so theme buttons and direct links cannot bypass them.

= 1.0.5 =
Rebrand to B2B Managers and a keep-or-delete choice when deleting the plugin. Your rules and settings are unchanged.

= 1.0.4 =
Compatibility release: tested with WooCommerce 11.1. No settings change.

= 1.0.3 =
Compatibility and bug-fix release: brand/tag targeting saves correctly, REST API responses keep real prices, translations load, HPOS compatibility declared. Now requires PHP 7.4 and WordPress 6.2.

= 1.0.2 =
Adds styling options for the custom link button, bundled translations for nine languages, and WordPress 7.1 compatibility. Existing rules are unaffected and keep their current appearance.

= 1.0.1 =
Fixes a bug where prices were not correctly hidden for variable product variations. Update recommended for all users with variable products in their store.
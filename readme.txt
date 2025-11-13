=== WPMask ===
Contributors: John Boncalos
Tags: security, privacy, hide-wordpress, rewrite, obfuscation
Requires at least: 5.0
Tested up to: 6.8
Stable tag: 1.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Hide and disguise WordPress folder paths, core identifiers, and API endpoints without editing any core files — simple, safe, and fully reversible.


== Description ==
**WPMask** is a lightweight, privacy-focused plugin that hides common WordPress traces such as `/wp-content/`, `/wp-includes/`, and `/wp-json/` by replacing them with user-defined, friendly paths.  
It helps make your site appear as a custom-built system rather than a typical WordPress installation — improving privacy and reducing automated bot targeting.

The plugin works entirely through **official WordPress APIs**, without editing core files or `.htaccess` automatically. It’s **fully reversible**, meaning you can safely deactivate it at any time without breaking your site.  

WPMask automatically rewrites asset URLs and internal references in PHP output, so it works on **both Apache and Nginx servers**, even if you don’t touch your server configuration.

### ✨ Key Features
* Masks `/wp-content/` → `/resources/`
* Masks `/wp-includes/` → `/system/`
* Masks `/wp-json/` → `/api/`
* Optional masking for `/plugins/` and `/themes/`
* PHP output rewriting ensures masks work even without server rules
* Optional `.htaccess` and Nginx snippets for advanced setups
* No file modifications, database-safe, and WordPress.org–friendly
* Lightweight and compatible with most caching and optimization plugins

### 🧱 Why Use WPMask?
Many bots and scanners target sites by detecting WordPress-specific structures.  
By masking your paths and API endpoints, WPMask makes your site appear as a **generic or custom framework**, increasing privacy and reducing attack exposure — all without breaking plugin functionality.

### ⚙️ Works With
* Apache or Nginx servers  
* Most caching or minification plugins  
* WooCommerce, Elementor, YITH, Contact Form 7, etc.  
* Any theme following standard WordPress practices

### 🪄 Optional Server Config (Advanced)
WPMask includes ready-to-copy `.htaccess` and Nginx snippets if you prefer true physical path rewrites for direct access.  
They are displayed in the **Advanced tab** of the plugin settings but **never auto-applied** for safety and repository compliance.

---

== Changelog ==
= 1.1.1 =
* Default masks changed to `/resources/` and `/system/`
* Added robust PHP output rewriting to prevent 404s
* Added Nginx snippet support in admin UI
* Improved compatibility with plugin asset URLs
* Minor security and performance improvements

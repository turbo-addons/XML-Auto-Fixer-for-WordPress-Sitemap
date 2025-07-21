=== XML Auto Fixer for WordPress Sitemap ===  
Contributors: TurboAddons, wpanik, sharifok, rabiulalam01833, siraji2017
Tags: xml whitespace remover, fix sitemap xml, rss error, wordpress xml fix, sitemap not working
Requires at least: 5.2 
Tested up to: 6.8
Requires PHP: 7.2
Stable tag: 1.0.0
License: GPL2+
License URI: https://www.gnu.org/licenses/gpl-2.0.html 

Automatically removes whitespace before XML declarations in WordPress sitemaps, RSS, and feed outputs to prevent "XML declaration not at start of document" errors. No setup needed. Just activate.

== Description ==

**XML Auto Fixer for WordPress Sitemap** is a lightweight plugin that automatically removes unwanted spaces or blank lines before the XML declaration (`<?xml version="1.0" ... ?>`) in your WordPress output.

This small whitespace, often caused by themes or plugins, breaks XML feeds and causes browser or validator errors like:

`XML declaration allowed only at the start of the document`

With this plugin activated, the output buffer is cleaned before anything is sent to the browser—ensuring your sitemaps and RSS feeds are valid and readable by search engines like Google.

✅ Works with:
- Rank Math
- Yoast SEO
- Other Seo Tools
- All themes and plugins

* [Live Demo](https://turbo-addons.com/xml-auto-fixer-for-wordpress-sitemap)
* [About Author]()

**No settings page. No configuration. Just activate and forget.**

== Features ==

* Automatically removes leading whitespace from XML output
* Fixes "XML declaration not at start" errors
* Works with Rank Math, Yoast, and other sitemap plugins
* Compatible with any WordPress theme or hosting
* Runs silently in the background

== Screenshots ==

1. XML sitemap loads cleanly after plugin activation (no errors)

2. Browser error message without the plugin (before fix)

== Installation ==

1. Upload the plugin to the `/wp-content/plugins/` directory, or install it via the WordPress Plugin Installer.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. That’s it! Your sitemaps and feeds will now be clean and error-free.

== Frequently Asked Questions ==

= Does this plugin modify any content or database? =
No. It only buffers and cleans output whitespace before it reaches the browser. It doesn’t store or alter data.

= Will this conflict with my SEO plugin? =
Not at all. It is compatible with Rank Math, Yoast SEO, All in One SEO, SEOPress, and others.

= What if I still see the error after activation? =
Ensure no theme or plugin is sending output (like `echo`, `var_dump()`, or spaces) before the plugin loads. Also, clear any caching and test again.

= Does it have any settings page? =
No. It's designed to be automatic. Activate and you’re done.

== Changelog ==

= 1.0.0 =
* Initial release
* Automatically removes whitespace before XML declarations

## License
XML Auto Fixer for WordPress Sitemap is licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).
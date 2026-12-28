=== Bignall Recommendation Shelf Templates ===
Contributors: bignall
Requires at least: 6.7
Tested up to: 7.2
Requires PHP: 8.1
Requires Plugins: bignall-recommendation-shelf
Stable tag: 1.3.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ready-made templates for Recommendation Shelf: item, list and store pages in two layouts, for Etch or any block theme.

== Description ==

Adds Recommendation Shelf → Templates. Pick a layout, press Install templates, and your site gets an item page (single-bignall_rs_item), a list page (archive-bignall_rs_item, also used for item categories) and store pages (taxonomy-bignall_rs_store: a store's description, link, review and the items it has). Store pages need Recommendation Shelf 0.17.4 or newer. With Etch active they're built for Etch; otherwise they're Site Editor templates for your block theme (Twenty Twenty-Five, Twenty Twenty-Four, Twenty Twenty-Three and others).

* Grid: light and airy. Items as cards in a grid with category links; the item page puts the photo on a soft panel beside the title.
* Rows: bold and editorial. A heading band in a strong colour, then one item per row; the item page opens with a large photo and title on the same band.

= Block themes =

The templates are made of core blocks (Query Loop, Featured Image, Post Title, Post Excerpt, Post Content, the theme's header and footer parts) plus Recommendation Shelf's Store buttons block and shortcodes, so they can be edited in Appearance → Editor like any other template. Their styles (classes starting wtbt-) are copied into the theme's Additional CSS in Appearance → Editor → Styles, between start and end markers, and take the theme's base and contrast colours and its fonts. To restyle, edit them there, for example the --wtbt-* variables on .wtbt.

Classic (non-block) themes can't use templates like these; Recommendation Shelf's own item cards and buy boxes keep working there.

= Etch =

Colours, fonts and spacing come from your Automatic.css settings (primary, secondary, accent, text-dark, white, heading and text fonts, space and gutter sizes). Without Automatic.css the layouts use neutral defaults. To restyle everything at once, edit the --wtbt-* variables on the .wtb-layout class in Etch.

Styles are added to Etch as ordinary classes starting with wtb-, so you can change them in Etch like any other. The templates use your Etch header and footer components (chosen on the Templates page).

= Both =

The templates use Recommendation Shelf's shortcodes for the introduction, disclosure, back link and category links. The list page title, introduction and disclosure are set in Recommendation Shelf → General Settings → List page.

Installing replaces templates your site already has for the active theme, so when some are already there only the missing ones are ticked. With Etch, installing one template leaves the styles it shares with your other templates as they are. The first version of each is kept: "Put back" restores it (with Etch, once every template is put back, any wtb- styles that existed before are restored too).

Once the templates are installed, Recommendation Shelf Templates can be deactivated and deleted: the templates, and their styles in Etch or in Additional CSS, stay on the site. Recommendation Shelf itself must stay active. Add the add-on again to install another layout or to put templates back; its undo history is kept.

= Free =

Recommendation Shelf Templates is free, with every layout included. If it saves you time, you can support its development from the box on the Templates page. You can also register for free there, for priority email support. Registering is optional, and nothing is sent unless you fill in the form.

== Installation ==

1. Install and activate Recommendation Shelf.
2. Install and activate Recommendation Shelf Templates from Plugins → Add New.
3. Go to Recommendation Shelf → Templates, choose Grid or Rows, and press Install templates. With Etch, choose your header and footer components first.

== Frequently Asked Questions ==

= Does it work with my theme? =

It works with Etch, or with any block theme, such as Twenty Twenty-Five. Classic (non-block) themes can't use these templates, but Recommendation Shelf's own item cards and buy boxes keep working there.

= What happens to the templates I already have? =

Installing replaces the templates you tick, if your site has them for the active theme. The first version of each is kept, and "Put back" on the Templates page restores it.

= Can I delete the plugin after installing the templates? =

Yes. The templates and their styles stay on the site. Recommendation Shelf itself must stay active. Add Recommendation Shelf Templates again to switch layouts or put templates back.

= How do I change the colours and fonts? =

In a block theme, edit the --wtbt-* variables in Appearance → Editor → Styles → Additional CSS. With Etch, the layouts take Automatic.css's colours and fonts, and you can edit the --wtbt-* variables on the .wtb-layout class.

= Do I have to register? =

No. Every layout works without registering. Registration is optional, for priority email support.

== External services ==

The Templates page has an optional registration form. Only if you submit it, your name, email address, site address, the plugin's version, the WordPress version and your site's language are sent to RB Creative Solutions (rbcreativesolutions.net), to send you occasional emails about plugin updates and, if you tick the box, tips and news. You confirm by email first, and every email has an unsubscribe link. Privacy policy: https://rbcreativesolutions.net/privacy-policy/

Requires Recommendation Shelf 0.15.0 or newer (0.17.4 for store pages), and either Etch or a block theme.

== Changelog ==

= 1.3.1 =
* The heading above the items on store pages is now "Recommendations from this store" instead of "Picks from this store". Store pages you've already installed keep their wording until you install them again.

= 1.3.0 =
* New store page template in both layouts, for Etch and block themes: the store's logo, description, link and review, then the items it has. Needs Recommendation Shelf 0.17.4.
* When your site already has some of the templates, only the missing ones are ticked, so you don't replace your own by accident.
* With Etch, installing one template no longer resets the styles it shares with your other templates.
* The Rows item page for Etch labels the item's text "Description" instead of "Notes".

= 1.2.1 =
* Fixed: when Recommendation Shelf was too old, sites that show debug messages printed a notice on every page, which could stop redirects such as cloaked links from working.

= 1.2.0 =
* Where to Buy Templates is now Recommendation Shelf Templates, for Recommendation Shelf (formerly Where to Buy). It needs Recommendation Shelf 0.15.0 or newer.
* Installing it turns off Where to Buy Templates and keeps its settings and undo history.
* The templates use Recommendation Shelf's new shortcodes and blocks. Styles added to your theme's Additional CSS by the old name are replaced, not doubled.

= 1.1.1 =
* Readme: Installation steps and answers to common questions.
* Tidier code for the WordPress.org review. Nothing changes in how it works.
* Translations are left to WordPress to load, as it does for plugins on WordPress.org.

= 1.1.0 =
* Free: no licence needed to install templates. Freemius and the Templates licence page are removed.
* A support box on the Templates page, with optional free registration shared with Where to Buy and Where to Buy Pro.
* Built on WP Foundation 0.1.10.

= 1.0.2 =
* Buy a licence and Freemius's buy and renew links now open the product page. Freemius's built-in pricing screen is turned off.

= 1.0.1 =
* Author is now RB Creative Solutions.

= 1.0.0 =
* Licensing through Freemius: a licence is needed to install templates. Put back always works.
* Where to Buy → Templates licence page for activating and managing the licence.

= 0.1.0 =
* First version: Grid and Rows layouts for Etch and for block themes.

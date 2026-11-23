=== Where to Buy Templates ===
Contributors: bignall
Requires at least: 6.7
Tested up to: 6.8
Requires PHP: 8.1
Requires Plugins: where-to-buy
Stable tag: 1.0.2
License: GPL-2.0-or-later

Ready-made templates for Where to Buy: an item page and a list page in two layouts, for Etch or any block theme.

== Description ==

Adds Where to Buy → Templates. Pick a layout, press Install templates, and your site gets an item page (single-wtb_item) and a list page (archive-wtb_item, also used for item categories). With Etch active they're built for Etch; otherwise they're Site Editor templates for your block theme (Twenty Twenty-Five, Twenty Twenty-Four, Twenty Twenty-Three and others).

* Grid: light and airy. Items as cards in a grid with category links; the item page puts the photo on a soft panel beside the title.
* Rows: bold and editorial. A heading band in a strong colour, then one item per row; the item page opens with a large photo and title on the same band.

= Block themes =

The templates are made of core blocks (Query Loop, Featured Image, Post Title, Post Excerpt, Post Content, the theme's header and footer parts) plus Where to Buy's Store buttons block and shortcodes, so they can be edited in Appearance → Editor like any other template. Their styles (classes starting wtbt-) are copied into the theme's Additional CSS in Appearance → Editor → Styles, between start and end markers, and take the theme's base and contrast colours and its fonts. To restyle, edit them there, for example the --wtbt-* variables on .wtbt.

Classic (non-block) themes can't use templates like these; Where to Buy's own item cards and buy boxes keep working there.

= Etch =

Colours, fonts and spacing come from your Automatic.css settings (primary, secondary, accent, text-dark, white, heading and text fonts, space and gutter sizes). Without Automatic.css the layouts use neutral defaults. To restyle everything at once, edit the --wtbt-* variables on the .wtb-layout class in Etch.

Styles are added to Etch as ordinary classes starting with wtb-, so you can change them in Etch like any other. The templates use your Etch header and footer components (chosen on the Templates page).

= Both =

The templates use Where to Buy's shortcodes for the introduction, disclosure, back link and category links. The list page title, introduction and disclosure are set in Where to Buy → General Settings → List page.

Installing replaces templates your site already has for the active theme. The first version of each is kept: "Put back" restores it (with Etch, once both templates are put back, any wtb- styles that existed before are restored too).

Once the templates are installed, Where to Buy Templates can be deactivated and deleted: the templates, and their styles in Etch or in Additional CSS, stay on the site. Where to Buy itself must stay active. Add the add-on again to install another layout or to put templates back; its undo history is kept.

= Licence =

A one-time licence (1 site or unlimited sites) lets a site install templates. Activate it under Where to Buy → Templates licence. Templates already installed keep working without a licence, and Put back always works.

Requires Where to Buy 0.5.0 or newer, and either Etch or a block theme.

== Changelog ==

= 1.0.2 =
* Buy a licence and Freemius's buy and renew links now open the product page. Freemius's built-in pricing screen is turned off.

= 1.0.1 =
* Author is now RB Creative Solutions.

= 1.0.0 =
* Licensing through Freemius: a licence is needed to install templates. Put back always works.
* Where to Buy → Templates licence page for activating and managing the licence.

= 0.1.0 =
* First version: Grid and Rows layouts for Etch and for block themes.

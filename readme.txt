=== Where to Buy Templates ===
Contributors: arbe
Requires at least: 6.7
Tested up to: 6.8
Requires PHP: 8.1
Requires Plugins: where-to-buy
Stable tag: 0.1.0
License: GPL-2.0-or-later

Ready-made Etch templates for Where to Buy: an item page and a list page, in two layouts.

== Description ==

Adds Where to Buy → Templates. Pick a layout, press Install templates, and your site gets an item page (single-wtb_item) and a list page (archive-wtb_item, also used for item categories), ready to edit in Etch.

* Grid: light and airy. Items as cards in a grid with category links; the item page puts the photo on a soft panel beside the title, with filled store buttons.
* Rows: bold and editorial. A heading band in your brand colour, then one item per row; the item page opens with a large photo and title on the brand colour.

Colours, fonts and spacing come from your Automatic.css settings (primary, secondary, accent, text-dark, white, heading and text fonts, space and gutter sizes). Without Automatic.css the layouts use neutral defaults. To restyle everything at once, edit the --wtbt-* variables on the .wtb-layout class in Etch.

Styles are added to Etch as ordinary classes starting with wtb-, so you can change them in Etch like any other. The templates use your Etch header and footer components (chosen on the Templates page) and Where to Buy's shortcodes for the buttons, introduction, disclosure, back link and category links. The list page title, introduction and disclosure are set in Where to Buy → General Settings → List page.

Installing replaces templates your site already has. The first version of each is kept: "Put back" restores it, and once both templates are put back, any wtb- styles that existed before are restored too.

Requires Where to Buy 0.5.0 or newer and Etch.

== Changelog ==

= 0.1.0 =
* First version: Grid and Rows layouts for Etch.

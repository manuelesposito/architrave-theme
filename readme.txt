=== Architrave ===
Contributors: manuelesposito
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A block theme for reading: a quiet sidebar, the article on its own sheet, and settings that let every reader make the page their own.

== Description ==

Architrave is a block theme made for writing that people read to the end.

* A fixed sidebar holds the site's name, the menu and the search. On a phone it becomes one bar with a menu panel.
* The article sits on its own raised sheet, with a type scale made for long reading.
* Readers choose the text size and light or dark, and can turn on a focus mode that steps the controls back while they read.
* Long posts get a contents list built from their headings.
* Post formats (aside, gallery, image, link, quote, status) each have their own card on the blog page.
* Threaded comments, code blocks, galleries and an archive page with every post by year.
* Pingbacks and trackbacks are listed under "Pingbacks" after the comments, not inside them.

= Make it your own with Vibetiles =

Architrave and Vibetiles are made to go together. Vibetiles is a free plugin that adds a Design panel to your site. You change colours, fonts, sizes and spacing right on the page and see each change as you make it. Architrave is built for it, so every setting fits the theme.

https://wordpress.org/plugins/vibetiles/

== Frequently Asked Questions ==

= How do I change the menu? =

Open Appearance > Editor > Navigation and edit your menu. The sidebar and the phone menu show the same one.

= Does the theme support translations? =

Yes. All text is translatable. Translations for German, French, Spanish, Italian, Dutch, Brazilian Portuguese, Polish, Japanese, Swedish, Turkish and Russian ship with the theme.

== Changelog ==

= 1.7.0 =

* New under Appearance > Architrave: show or hide the search, Settings, the share buttons, comments, the Contents button, the focus button, the author, the previous and next post, and Jetpack's related posts. Hiding comments deletes nothing.
* New under Appearance > Architrave: the site title in the menu's font or the post titles' font, in three sizes. It no longer gets a background when you point at it.
* The frame's switch moved from the Customizer to Appearance > Architrave. Your choice is kept.
* New under Appearance > Architrave: readers see light, dark, or follow their system.
* The templates in the Site Editor look like the site.
* The credit line is a part you can edit: Appearance > Editor > Patterns > Credit line. If you saved your own version of a template before, add the part "Credit line" to it.
* Search and Settings share one line where the More menu is empty.
* No struck-through comment icon where comments are closed.

= 1.6.14 =

* Faster on slow phones: two scripts no longer make the browser work out the whole page again while it loads.

= 1.6.13 =

* Focus mode: the navigation comes back when you end it in a new tab.
* Focus mode: the More menu no longer opens by itself when the navigation returns.

= 1.6.12 =

* Paragraphs in a comment have a small gap between them.

= 1.6.11 =

* The focus button is back: the eye in the page's corner hides the navigation and the small icons while you read.

= 1.6.10 =

* Faster first view on phones: the first picture is fetched once, in the right size.
* Without the Vibetiles plugin the theme's scripts no longer hold up the first view; the reader's light or dark side, text size and focus mode are still set before it.

= 1.6.9 =

* Links to the comments stop above their button instead of cutting it, and a link to one comment stops at that comment.

= 1.6.8 =

* A post's date line has a link to its comments, beside the copy buttons; it opens the thread and goes to it.

= 1.6.7 =

* A site can give each commenter without a Gravatar a picture of its own (filter architrave_avatar_picture).

= 1.6.6 =

* The reader's text size is a slider, with the size's name beside its title; press the name to go back to the site's own size.

= 1.6.5 =

* Calmer menus: links that leave the site and the feed no longer carry an icon at the end of their row.

= 1.6.4 =

* In the settings window a long word such as the German "Automatisch" fits its button.

= 1.6.3 =

* Related posts stand on the same edge as the article's text.
* Words a downloaded language pack does not have yet come from the theme's own translation instead of showing in English.

= 1.6.2 =

* Highlighted words are a quiet grey when the highlighter is off; the browser drew its own bright yellow.

= 1.6.1 =

* The large picture at the top of a post shows sooner on a phone: it no longer waits for the fonts.

= 1.6.0 =

* On a phone the top bar holds the site's name and the menu. Search and Settings stand at the menu's foot, and search opens as a full page.
* On a phone the top bar slides away while you read down and comes back when you scroll up. In Settings each reader can keep it in place.
* A Keyboard Shortcuts window lists the theme's keys.
* The reading settings are called Settings. The text size's name takes you back to the site's own size.
* Warmer greys and stronger small text, by day and by night. Menus and windows stand out better from the page in dark mode.
* A clearer order of headings, one size for dates, and the same room under every page title.
* Every button, menu row and field answers the pointer and a press in the same way.
* Previous and next posts stand one under the other, with a View post button. "Read more" on a post card is a button.
* Full posts on the home page look as they do on their own page.
* Quieter tables, tidier galleries and captions, a new link card, and a shorter box for one line of code.
* The archive opens long names in full on a phone, and the category Uncategorized is no longer printed.
* Styles for Jetpack's Subscribe form and related posts.
* Faster: smaller font files, and less work for the browser while a page loads and scrolls.

= 1.5.37 =

* In dark mode, the violet of links and buttons is lighter, and buttons have dark writing, so both are easier to read.
* Code blocks have their own background, on which every highlight colour is easy to read, in light and dark mode.

= 1.5.36 =

* Sticky posts show a "Pinned" badge beside their date on the blog, archive and search lists.

= 1.5.35 =

* Comments split into pages get links to the other pages, on posts and pages.
* The File block's Download button shows its words again.
* Text on a Cover block stays white (or the colour you chose) instead of taking the page's ink.
* Classic-editor pictures set left or right wrap the text again, with room between picture and text, captioned or not.
* In dark mode, a block with its own light background colour keeps dark text.
* On a phone, a long pingback title no longer widens the comments, and table cells and long category lists break between words, not inside them.
* Superscripts and the smallest tag in a Tag Cloud no longer go below 13 pixels.
* The main content shows no focus ring after the skip link moves the focus there.

= 1.5.34 =

* The skip link now moves the keyboard focus into the main content, so the next Tab continues from there instead of from the top of the page.
* The credits name the Feather icons with their source and MIT licence; the full notice is in license.txt.

= 1.5.33 =

* On a new site with the frame on, the rail's More button no longer opens an empty menu: where the menu holds nothing to press, More is not shown. Add a group to the More menu and it comes back.

= 1.5.32 =

* The skip link always has its target: the page's main region gets its id however the column block's markup is written, and a heading named "Content" no longer takes the same id.
* The phone menu's search and list are Group blocks, so each block in the phone navigation keeps its own opening and closing tags in the editor.
* Translated words inside block settings are written as proper JSON, so a quote in a translation no longer breaks the block.
* The reading settings window and the colour menu set translated words as text, never as HTML.
* theme.json no longer declares a footer template part the theme does not have.
* readme.txt lists the screenshot and the inline artwork with their licences; license.txt carries the GPLv2 text.

= 1.5.31 =

* Take back the background Gravatar check from 1.5.30: the theme makes no requests of its own to other sites.

= 1.5.30 =

* Stop asking Gravatar for commenters known to have no photo, so readers' browsers no longer log a 404 for each one.
* Apply the dashed and dotted line styles to every part that draws a line.

= 1.5.29 =

* Keep the comments panels and post contents working when a link contains an invalid percent escape.
* Return keyboard focus to the phone menu button when the reading window closes and its opener is hidden.

= 1.5.28 =
* The phone reading window keeps focus inside and makes the page behind it inert. Resizing to desktop restores the page controls.
* Turning off Show Avatars leaves comment avatars and author portraits to WordPress.
* Icon placeholders only accept complete attribute names.

= 1.5.27 =
* Pingbacks are left out of the theme's own comment thread only. Other comment lists on the site, feeds and the REST API show them again.
* Submenus are drawn as an always-open tree only in the sidebar and the phone menu. A navigation block placed anywhere else keeps the WordPress submenu buttons.
* On a phone, the Tab key stays inside the open reading settings.

= 1.5.26 =
* Security: the contents menu sets a heading's text as text, and an icon placeholder in a post may carry only a class, an ARIA attribute or a data attribute.
* Comment avatars follow the Show Avatars setting: with avatars off, no picture is asked from Gravatar.
* The theme no longer fetches the avatar mark by its address while a page is built.
* The phone bar's menu and search buttons and the code block's copy button keep their names in the site's language.
* Requires WordPress 6.6, the first version that reads this theme.json.
* An unused font file left the package.

= 1.5.25 =
* A commenter without a picture can get a portrait of its own, separate from the site icon: the attachment id in the option architrave_avatar_mark. Unset, the site icon stands as before.

= 1.5.24 =
* A link inside a comment takes the Links row's colour and marking, like a link in the article.
* The browser tab shows the site icon at full size. An icon set outside the customizer has no tab sizes of its own, and the tab was handed a cropped media thumbnail and squashed it.
* A commenter without a picture gets the site icon as it is when the icon is a tile; the stencil stays for an icon on a clear ground.

= 1.5.23 =
* The theme ships translations for eleven languages: German, French, Spanish, Italian, Dutch, Brazilian Portuguese, Polish, Japanese, Swedish, Turkish and Russian. The German file was brought up to date; it had fallen behind the strings.
* A languages/architrave.pot file lists every string for translators.

= 1.5.20 =
* In a comment thread the "Replying to" line takes the small-print size, so it matches the date beside it in every style.

= 1.5.19 =
* Pingbacks and trackbacks leave the comment thread and stand after it as a "Pingbacks" list of links; the comment count counts people only.

= 1.5.11 =
* The theme's name in the footer credit links to its home page.

= 1.5.10 =
* The five inserter patterns are removed for now; designed ones will follow.

= 1.5.5 =
* The description points to Vibetiles, the free plugin made to go with the theme.

= 1.5.2 =
* Link card thumbnails take the same edge as the pictures in an article: none at rest, or the Picture edge setting's strength.

= 1.5.1 =
* Small text never shrinks below 12 pixels, whatever the size settings say.
* The date under a page's title takes the colour and line spacing of the other small text.

= 1.5.0 =
* The reading settings open in a new window: a bar with a close button, Text size, and Appearance as three small pictures (Automatic, Light, Dark).

= 1.4.99 =
* The five patterns carry real sentences and pictures, so they show what they are for.
* A fuller description, and tags for the block style, colours and menu.

= 1.4.85 =
* The site tagline shows under the site title in the sidebar.
* Pages carry the comments block, like posts.
* The admin bar is left to WordPress.
* The screenshot shows the theme after installation.

= 1.4.5 =
* The sidebar logo sits a little smaller than the buttons beside it.

= 1.4.4 =
* The logo box in the sidebar takes the logo picture's own proportion, so a wide logo is drawn at full height.
* A commenter without a Gravatar is drawn as the site icon first, and as the logo only when there is no icon.

= 1.4.3 =
* On a phone, an article with a contents row keeps the same distance under the header as one without.
* On a phone, the button that shows the comments is a full-width button.

= 1.4.2 =
* A keyboard shortcut in a tooltip reads as one piece of text.

= 1.4.1 =
* The sidebar's collapse and expand buttons are the same kind of button as the squares beside them.

= 1.4.0 =
* First release on WordPress.org.

== Copyright ==

Architrave WordPress Theme, (C) 2026 Elmastudio.
Architrave is distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

Architrave bundles the following third-party resources:

Inter
Copyright 2016 The Inter Project Authors (https://github.com/rsms/inter)
License: SIL Open Font License, Version 1.1, https://openfontlicense.org
Source: https://rsms.me/inter/

Newsreader
Copyright 2020 The Newsreader Project Authors (https://github.com/productiontype/Newsreader)
License: SIL Open Font License, Version 1.1, https://openfontlicense.org
Source: https://github.com/productiontype/Newsreader

Lucide icons
Copyright (c) Lucide Contributors 2022
Portions Copyright (c) 2013-2022 Cole Bemis, as part of Feather (MIT License)
License: ISC License, https://lucide.dev/license
Source: https://lucide.dev

Feather icons (several drawings in inc/quire-icons.php and assets/js/quire.icons.js, directly or through Lucide)
Copyright (c) 2013-2023 Cole Bemis
License: MIT License, https://opensource.org/license/mit (the full notice is at the end of license.txt)
Source: https://github.com/feathericons/feather

Quire Design System (assets/css/quire*.css, assets/js/quire*.js)
Copyright 2026 Elmastudio
License: GPLv2 or later
Source: written by Elmastudio for this theme and the projects beside it. The files are shipped unminified; they are their own source.

Screenshot (screenshot.png)
Copyright 2026 Elmastudio
License: GPLv2 or later
Source: a picture of the theme itself, made by Elmastudio. The "Bold shapes" graphic in it was drawn for the theme and is released under CC0 1.0, https://creativecommons.org/publicdomain/zero/1.0/

Inline artwork in style.css (the paper grain over the page and the grain over a faded picture: two SVG noise filters written as data: URLs)
Copyright 2026 Elmastudio
License: GPLv2 or later
Source: written by Elmastudio for this theme.

The full text of the GNU General Public License, version 2, is in license.txt.


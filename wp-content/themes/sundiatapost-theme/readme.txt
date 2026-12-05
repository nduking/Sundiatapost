=== Sundiata Post – Sovereignty Call ===
Contributors: Auxano Support Ltd
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An editorial theme for Sovereignty Call, the monthly intellectual publication of Sundiata Post.

== Description ==

Long-form article typography, a lead-essay homepage, an editions archive, geo-aware membership
pricing and share buttons, in the Sovereignty navy and vermilion design.

The theme handles presentation only. It pairs with two plugins and works without either:

* PressPaywall: subscriptions, sign-in, pricing and metering.
* Sundiata Post Essentials: subscriber-only PDF downloads of essays, and the [sp_email] shortcode.

== Installation ==

1. Appearance → Themes → Add New → Upload Theme, choose the theme zip, then Activate.
   (Installing from Git? The theme lives in wp-content/themes/sundiatapost-theme of the repository.)
2. Appearance → Customize:
   * Site Identity: upload the logo and site icon.
   * Sovereignty Call: set the membership desk email.
3. Appearance → Menus: optionally assign menus to "Primary Menu" and "Footer Menu".
   Without them the theme shows its default links.
4. Create a page for the editions archive: either give it the slug "editions",
   or choose the "Editions Archive" template under Page Attributes.

== Frequently Asked Questions ==

= Where are the sign-in, subscribe and pricing pages? =

They are pages built from PressPaywall shortcodes. The theme styles pages with the slugs
"login", "signup" and "pricing" automatically.

= How do I turn comments off? =

Settings → Discussion, or per post in the editor. The theme shows comments only where they are open.

== Changelog ==

= 2.1.0 =
* Meets WordPress theme requirements: comments, page links, post tags, feed links, translation
  loading, editor styles, content width, sticky and post-author styles.
* Fonts are bundled with the theme (no requests to Google Fonts).
* Removed the unused Products post type, Featured Categories taxonomy and homepage setting.
* PDF downloads, the [sp_email] shortcode and the /pricing redirect moved to the
  Sundiata Post Essentials plugin. The theme no longer creates pages by itself.
* Site logo and site icon can be set in the Customizer.

= 2.0.0 =
* Sovereignty Call redesign.

== Copyright ==

Sundiata Post – Sovereignty Call WordPress Theme, Copyright 2026 Auxano Support Ltd.
Distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify it under the terms of the
GNU General Public License as published by the Free Software Foundation, either version 2 of the
License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without
even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU
General Public License for more details.

== Resources ==

* Bitter, Copyright 2011 The Bitter Project Authors. SIL Open Font License 1.1.
  Source: https://github.com/solmatas/BitterPro (assets/fonts/web/OFL-Bitter.txt)
* Poppins, Copyright 2020 The Poppins Project Authors. SIL Open Font License 1.1.
  Source: https://github.com/itfoundry/Poppins (assets/fonts/web/OFL-Poppins.txt)
* Spline Sans Mono, Copyright 2022 The Spline Sans Mono Project Authors. SIL Open Font License 1.1.
  Source: https://github.com/SorkinType/SplineSansMono (assets/fonts/web/OFL-SplineSansMono.txt)
* Interface icons: shapes from Material Symbols by Google. Apache License 2.0.
  Source: https://github.com/google/material-design-icons
* Brand icons (Facebook, Instagram, X, WhatsApp, LinkedIn): Simple Icons. CC0 1.0.
  Source: https://simpleicons.org/ . The brands themselves are trademarks of their owners.
* Sundiata Post logo and icon (assets/sundiatapost-*.jpg, assets/sundiatapost-logo-2026-cropped.png):
  Copyright Sundiata Post. Not covered by the GPL; included for this site's use.
* screenshot.png: a capture of this theme, Copyright 2026 Auxano Support Ltd, GPLv2 or later.

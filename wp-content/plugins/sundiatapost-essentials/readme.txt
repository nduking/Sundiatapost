=== Sundiata Post Essentials ===
Contributors: Auxano Support Ltd
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Site features for Sundiata Post that belong in a plugin rather than the theme.

== Description ==

* Subscriber-only PDF downloads of essays: {permalink}?sp_pdf={post ID}. Readers without an
  active PressPaywall subscription are sent to the subscribe page. The Sundiata Post theme
  shows the Download PDF button automatically while this plugin is active.
* [sp_email subject="..."]: a spam-protected mailto link to the membership desk email
  (Appearance → Customize → Sovereignty Call), or the site admin email.
* Redirects a "not found" /pricing address to the real subscribe page.

Nothing in this folder needs to be reachable from the web. The bundled .htaccess blocks it on
Apache; on nginx use deploy/nginx/sundiatapost-protect.conf from the site repository.

== Changelog ==

= 1.0.0 =
* Moved from the Sundiata Post theme (theme version 2.1.0).

== Resources ==

* dompdf, Copyright the dompdf authors. LGPL 2.1. https://github.com/dompdf/dompdf (vendor/dompdf)
* Bitter, Copyright 2011 The Bitter Project Authors. SIL Open Font License 1.1. (fonts/OFL-Bitter.txt)
* Poppins, Copyright 2020 The Poppins Project Authors. SIL Open Font License 1.1. (fonts/OFL-Poppins.txt)

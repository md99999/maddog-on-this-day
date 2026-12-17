=== On This Day ===
Tags: history, on this day, wikipedia, widget, shortcode
Requires at least: 4.7
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 1.6.3
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shows historical events and births for today's date from Wikipedia's "On this day" feed, as a shortcode or a widget.

== Description ==

On This Day lists events that happened on today's date and people born on it, picked at random from Wikipedia's "On this day" feed and sorted oldest to newest.

* Use the `[on_this_day]` shortcode on any page or post, or add the On This Day widget.
* Entries about church history and people of faith can be favoured (`faith="1"`) or shown on their own (`onlyfaith="1"`). With either option, a "Today in the Church" section shows the day's liturgical celebrations and feast days.
* Each day's lists are downloaded once and cached until local midnight, so every visitor sees the same list.
* Settings > On This Day sets the number of items, the faith keywords and a transparent background option, and shows an Install health panel.

Full documentation: https://github.com/md99999/maddog-on-this-day

== External services ==

This plugin connects to these services to get the day's content. Nothing about your visitors is sent. Requests contain only the date, and each list is cached until local midnight.

* Wikipedia "On this day" REST API (en.wikipedia.org), for the events, births and feast days. Used whenever the shortcode or widget is shown. Wikimedia Terms of Use: https://foundation.wikimedia.org/wiki/Policy:Terms_of_Use. Privacy policy: https://foundation.wikimedia.org/wiki/Policy:Privacy_policy
* Church Calendar API (calapi.inadiutorium.cz), for the Roman Catholic liturgical calendar. Used only when the "Today in the Church" section is shown. Service information: http://calapi.inadiutorium.cz/

Wikipedia's text is available under the Creative Commons Attribution-ShareAlike 4.0 license, and the list footer links to the source article and the license.

== Installation ==

1. Upload the release zip via Plugins > Add New Plugin > Upload Plugin, or unzip it into `wp-content/plugins/maddog-on-this-day/`.
2. Activate On This Day on the Plugins screen.
3. Add `[on_this_day]` to a page or post, or place the On This Day widget.

== Changelog ==

= 1.6.3 =
* Dates are now worked out in the site's timezone setting rather than PHP's default timezone, so the list cannot show the wrong day if another plugin changes PHP's timezone.
* The stylesheet now loads only on pages that show the list.
* The text domain now matches the plugin's slug, `maddog-on-this-day`.
* Install health now also warns about GitHub workflow files and other development tooling (Composer files, `vendor/`, `node_modules/`) in the plugin folder.
* Added automated checks with WordPress Plugin Check and PHPCS.

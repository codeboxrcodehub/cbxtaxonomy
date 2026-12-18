=== CBX Taxonomy ===
Contributors: codeboxr, manchumahara
Requires at least: 5.3
Tested up to: 7.2
Stable tag: 1.0.5
License: GPL-2.0+
License URI: https://github.com/codeboxrcodehub/cbxtaxonomy/blob/master/LICENSE.txt

WordPress helper plugin for creating custom taxonomy (category, tag) inside WordPress

== Description ==

Open source plugin for creating category and tag. In this plugin we have used custom table for creating the categories and tags so that it uses less resource.

Software requirements

The following software is required to develop using CBXTaxonomy:

 * PHP version 8.2 or newer



== Installation ==

1. Download the latest zip from here (https://github.com/codeboxrcodehub/cbxtaxonomy/releases)
2. [WordPress has clear documentation about how to install a plugin].(https://codex.wordpress.org/Managing_Plugins)
3. After install activate the plugin "CBX Taxonomy" through the 'Plugins' menu in WordPress
4. This plugin doesn't load any library by default, it doesn't create extra folder or menu.


== Changelog ==
= 1.0.5 =
* [updated] Checked with WordPress 7.2
* [fixed] Fixed db connection params config when mysql port is not default, 100% dynamic based on WordPress Config
* [fixed] License was different in different files, now set to GPL-2.0+ everywhere

= 1.0.4 =
* [fixed] SQL error for default value bug fixed

= 1.0.3 =
* Minor changes, disabled/commented the unit testing feature call.

= 1.0.2 =
* Custom plugin checker added
* Core refactored

= 1.0.1 =
* Added language file
* Added repo info url in plugin listing in dashboard

= 1.0.0 =
* First public release

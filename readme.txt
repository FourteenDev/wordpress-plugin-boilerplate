=== WordPress Plugin Boilerplate ===
Contributors: FourteenDev, Koorosh14
Tags: boilerplate, wordpress-plugin, starter
Stable tag: 3.5.0
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 8.0
License: MIT
License URI: https://opensource.org/license/mit/

A scalable and advanced WordPress plugin boilerplate.

== Description ==

A scalable and advanced WordPress plugin boilerplate.

Requirements:

* PHP: 8.0 or higher
* WordPress: 5.0 or higher
* Composer: for dependency management

== Installation ==

1. Download the plugin.
2. Do a four-step CASE-SENSITIVE find and replace in all the codes:
	- Search for `WordPressBoilerplatePlugin` to capture the namespaces.
	- Search for `FDWPBP` to capture the constants.
	- Search for `fdwpbp` to capture option name and slugs.
	- Search for `wordpress-boilerplate-plugin` to capture the text domains.
3. Update the header in `plugin.php` with your own information.
4. Run `composer install` in the plugin root.

== Frequently Asked Questions ==

= Where can I find API examples? =

You can find API endpoints implementation in the Telegram Bot WordPress Plugin Boilerplate repository: https://github.com/FourteenDev/telegram-bot-wordpress-plugin-boilerplate

== Translating the Plugin ==

1. Open terminal in the plugin root, and run this command to generate the POT file with WP-CLI:
	$ wp i18n make-pot . languages/wordpress-boilerplate-plugin.pot

2. Create translations with PoEdit:
	- Open PoEdit and choose "Create new translation" or "New from POT file".
	- Select `languages/wordpress-boilerplate-plugin.pot`.
	- Choose your target language locale, for example `de_DE` for German.
	- Translate each string.
	- Save the file as `languages/wordpress-boilerplate-plugin-de_DE.po`.
	- PoEdit will automatically generate `languages/wordpress-boilerplate-plugin-de_DE.mo`.

3. Keep translations up to date:
	- After adding or changing strings, regenerate the POT file.
	- Reopen the updated POT in PoEdit and choose "Update from POT file" to update your translations.

== License ==

This project is licensed under the MIT License - see the LICENSE file for details.

== Changelog ==

See the full changelog: [CHANGELOG.md](https://github.com/FourteenDev/wordpress-plugin-boilerplate/blob/main/CHANGELOG.md)

== Upgrade Notice ==

= 3.4.0 =
Update to the latest boilerplate version.

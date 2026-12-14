=== ACF CPT Options Pages ===
Contributors: tusko-trush
Donate link: https://send.monobank.ua/jar/ABrTtpcSbR
Tags: acf, options page, custom post type, archive, secure custom fields
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.1.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

ACF options pages for your custom post types and their archives. Works with ACF PRO and Secure Custom Fields.

== Description ==

Adds an ACF options page under every custom post type menu, so each post type gets its own settings: archive title, intro text, banner, anything you build with ACF fields.

* Turn options pages on or off per post type.
* Add as many subpages per post type as you need.
* Read the values with the usual ACF functions: `get_field()`, `the_field()`, `have_rows()`, the `[acf]` shortcode.
* WPML, Polylang and qTranslate-XT support.

By default, options pages are enabled for all custom post types with an archive.

= Requirements =

One of these plugins, installed and active:

* [ACF PRO](https://www.advancedcustomfields.com/pro/)
* [Secure Custom Fields](https://wordpress.org/plugins/secure-custom-fields/) (free)

The free version of ACF has no options pages, so it is not enough on its own.

= Usage =

Pass the options page ID as the second parameter of any ACF function, the same way you would pass a `$post_id`.

The ID is `cpt_` followed by the post type name: `cpt_{POST_TYPE}`. For a subpage, copy the Page ID shown next to it on the settings page.

= Examples =

The post type in these examples is `projects`.

**Display a field**

    <p><?php the_field('field_name', 'cpt_projects'); ?></p>

and a field from a subpage

    <p><?php the_field('field_name', 'cpt_projects_testpage'); ?></p>

**Retrieve a field**

    <?php
        $field = get_field('field_name', 'cpt_projects');
        // do something with $field
    ?>

**Display a sub field**

`
    <?php if( have_rows('repeater_name', 'cpt_projects') ): ?>
        <ul>
            <?php while( have_rows('repeater_name', 'cpt_projects') ): the_row(); ?>
                <li><?php the_sub_field('the_title'); ?></li>
            <?php endwhile; ?>
        </ul>
    <?php endif; ?>
`

**Display with shortcode**

    [acf field="field_name" post_id="cpt_projects"]

Read more about [the ACF shortcode](https://www.advancedcustomfields.com/resources/shortcode/ "ACF Shortcode").

= Customization =

Change the menu and page title of a post type options page in your `functions.php`:

`
    function cpt_projects_customize($cptmenu) {
        $cptmenu['page_title'] = 'Dev Custom title';
        $cptmenu['menu_title'] = 'Dev Custom title';
        return $cptmenu;
    }

    add_filter('cpt_projects_acf_page_args', 'cpt_projects_customize');
`

Replace `cpt_projects` with `cpt_` + your post type name. The filter works for first level options pages only, not for subpages.

To change which post types get options pages, filter the `get_post_types()` arguments:

`
    add_filter('cpt_options_post_types_params', function ($args) {
        $args['public'] = true;
        return $args;
    });
`

= Multilingual =

**WPML / Polylang**

Add the `ICL_LANGUAGE_CODE` constant to the page ID, for example: `get_field('archive_title', 'cpt_projects_' . ICL_LANGUAGE_CODE)`.

**qTranslate-XT**

Works out of the box with [ACF qTranslate](https://wordpress.org/plugins/acf-qtranslate/ "ACF qTranslate").

= Support the plugin =

[Donate](https://send.monobank.ua/jar/ABrTtpcSbR) · [GitHub](https://github.com/Tusko/ACF-CPT-Options-Pages)

More from the author: [sagbot.app](https://sagbot.app)

== Installation ==

1. Install and activate ACF PRO or Secure Custom Fields.
2. Install this plugin from Plugins → Add New, or upload the `acf-cpt-options-pages` folder to `/wp-content/plugins/`, then activate it.
3. Go to ACF (Custom Fields) → CPT Options Pages, choose the post types you need and add subpages.
4. Create a Field Group, set the location rule "Options Page" and choose your post type options page or subpage.
5. Show the values in your theme as described in Usage.

== Frequently Asked Questions ==

= The plugin says ACF PRO or Secure Custom Fields is required =

Options pages are not part of free ACF. Install ACF PRO or the free Secure Custom Fields plugin.

= My post type has no options page =

The post type needs `has_archive` set to `true` and must not be a built-in type. Use the `cpt_options_post_types_params` filter to change that.

= I updated from version 1.x and my fields are gone =

Version 2 changed the options page slugs. Open each Field Group and pick the options page again in its location rules.

= Where do I ask a question? =

Post on the [support forum](https://wordpress.org/support/plugin/acf-cpt-options-pages/) or open a [GitHub issue](https://github.com/Tusko/ACF-CPT-Options-Pages/issues).

== Screenshots ==

1. Settings page: enable options pages per post type and add subpages.

== Changelog ==

= 2.1.0 =
* Tested up to WordPress 7.2 with ACF PRO and Secure Custom Fields.
* Secure Custom Fields support (free alternative to ACF PRO).
* All texts are now plain English in the code, so English sites no longer show placeholders like "Admin Error Notice". Translations come from translate.wordpress.org.
* Settings page: the admin menu updates right after saving, with a "Settings saved" notice.
* Settings page: unchecking a post type that has subpages now really turns it off.
* Settings page: apostrophes in subpage names are no longer saved with backslashes.
* Security: fixed Cross Site Request Forgery (CSRF) on the settings page, reported via Patchstack. Saving now checks a nonce and the manage_options capability.
* Security: all output is escaped.
* Fixed "Invalid argument supplied for foreach()" warning when a saved post type no longer exists.
* New donate link.
* Requires WordPress 6.0+ and PHP 7.4+.

= 2.0.9 =
* Tested up with WP 6.2 and ACF Pro 6.1.3

= 2.0.8 =
* Tested up with WP 5.8.1 and ACF Pro 5.10.2
* Fix lang switcher and Wysiwyg Editor capability on ACF CPT Options pages
* Modified page slug  '-options' -> 'acfcpt-options' to make qTranslate config regex

= 2.0.7 =
* Tested up 5.7.2
* @Ekeler PR: Update class.acf-cpt-options-pages.php

= 2.0.6 =
* Tested up 5.7.1
* Added apply_filters cpt_options_post_types_params

= 2.0.5 =
* Tested up 5.3.2
* Fix donate links

= 2.0.4 =
* Tested up 5.2.1
* Assets updated

= 2.0.3 =
* Fixed underscores in options pages title

= 2.0.2 =
* Fixed WPML slugs

= 2.0.0 =
* Added Russian, Ukrainian translations.
* Added setting page to ACF CPT Options Pages
* Added UI to manage options pages per CPT
* Ability to add child pages to CPTs

= 1.1.0 =
* Support MO translations
* Customization using `add_filter`
* WPML and Polylang compatibility added.

= 1.0.2 =
* Update documentation.
* Change labels and slugs.

= 1.0.1 =
* Plugin created.

== Upgrade Notice ==

= 2.1.0 =
Security fix (CSRF) and compatibility update for WordPress 7.2. Adds Secure Custom Fields support. Existing options pages and field values stay as they are.

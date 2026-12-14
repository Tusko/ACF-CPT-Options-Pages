<?php
/**
 * Plugin Name: ACF CPT Options Pages
 * Plugin URI: https://wordpress.org/plugins/acf-cpt-options-pages/
 * Description: Enables ACF options pages for a post type archive.
 * Author: Tusko Trush
 * Author URI: https://frontend.im/
 * Version: 2.1.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: acf-cpt-options-pages
 * Domain Path: /languages
 *
 * ACF CPT Options Pages
 * Copyright (C) 2026, Tusko Trush - tusko@trush.email
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 **/

defined('ABSPATH') or die('No script kiddies please!');

if( ! defined('CPT_ACF_PLUGIN')) {
	define('CPT_ACF_VERSION', '2.1.0');
	define('CPT_ACF_PLUGIN_DIR', plugin_dir_url(__FILE__));
	define('CPT_ACF_PLUGIN', plugin_basename(__FILE__));
	define('CPT_ACF_DOMAIN', dirname(plugin_basename(__FILE__)));
}

if( ! class_exists('ACFCPT_OptionsPages')) {
	require_once __DIR__ . '/class.acf-cpt-options-pages.php';

	function acf_cpt_admin_init() {
		new ACFCPT_OptionsPages;
	}

	add_action('init', 'acf_cpt_admin_init', 99);

	register_activation_hook(__FILE__, 'acf_cpt_check_qtx_i18n');

	function acf_cpt_check_qtx_i18n() {
		if(defined('QTX_VERSION') && is_admin()) {
			global $q_config;
			$i18n = './plugins/' . CPT_ACF_DOMAIN . '/i18n/config.json';
			if(isset($q_config['config_files']) && ! in_array($i18n, $q_config['config_files'])) {
				$q_config['config_files'][] = $i18n;
			}
			qtranxf_update_config_options($q_config['config_files'], true);
		}
	}
}

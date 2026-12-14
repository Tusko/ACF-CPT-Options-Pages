<?php

defined('ABSPATH') or die('No script kiddies please!');

class ACFCPT_OptionsPages {

	const DONATE_URL = 'https://send.monobank.ua/jar/ABrTtpcSbR';

	function __construct() {
		// Load bundled translations before any string is used below.
		load_plugin_textdomain('acf-cpt-options-pages', false, CPT_ACF_DOMAIN . '/languages');

		// ACF PRO and Secure Custom Fields both provide options pages.
		if(function_exists('acf_add_options_page')) {
			$this->init();
		} else {
			add_action('admin_notices', array($this, 'admin_error_notice'));
		}
	}

	public function init() {
		add_filter('plugin_action_links_' . CPT_ACF_PLUGIN, array($this, 'plugin_action_links'));
		add_action('admin_menu', array($this, 'options_page_render'));
		$this->setup_cpt_options_pages();
	}

	public function setup_cpt_options_pages() {
		$registered = $this->get_registered_cpts();
		if(empty($registered)) {
			$registered = $this->get_custom_post_types();
		}

		unset($registered["0"]);

		if($registered) {
			foreach($registered as $k => $v) {
				if( ! is_array($v) && post_type_exists($v)) {
					$this->register_post_type_options_page($v, $v);
				} elseif(is_array($v)) {
					foreach($v as $sub) {
						$this->register_post_type_options_page($sub, $k);
					}
				}
			}
		}
	}

	public function get_registered_cpts() {
		// Retrieve the stored option. Historically this plugin stored a manually
		// serialized string created via maybe_serialize( $_POST['cpts'] ). From now
		// on we store a plain PHP array and let WP handle serialization.
		$raw = get_option('acf-cpt-archives');

		$decoded = array();

		if (is_array($raw)) {
			$decoded = $raw; // New format
		} elseif (is_string($raw) && $raw !== '') {
			// Back-compat: unserialize while disallowing objects (no PHP Object Injection).
			$unserialized = @unserialize($raw, array('allowed_classes' => false));
			if (is_array($unserialized)) {
				$decoded = $unserialized;
				// Migrate once to the array storage format.
				update_option('acf-cpt-archives', $decoded, false);
			}
		}

		return $this->sanitize_cpts($decoded);
	}

	// Keys are post types, values are either string (same as key)
	// or an array of subpage names (strings).
	public function sanitize_cpts($decoded) {
		$clean = array();
		if ( ! is_array($decoded)) {
			return $clean;
		}
		foreach ($decoded as $post_type => $sub) {
			// Only allow valid post type names (alphanumeric + underscore & dash)
			$pt = sanitize_key($post_type);
			if (empty($pt) || !post_type_exists($pt)) {
				continue;
			}
			if (is_array($sub)) {
				$subpages = array();
				foreach ($sub as $title) {
					$title = is_string($title) ? wp_strip_all_tags($title) : '';
					$title = trim(preg_replace('/\s+/', ' ', $title));
					if ($title !== '') {
						$subpages[] = $title;
					}
				}
				if ($subpages) {
					$clean[$pt] = $subpages;
				} else {
					$clean[$pt] = $pt; // fallback: just the post type itself
				}
			} else {
				$clean[$pt] = $pt;
			}
		}

		return $clean;
	}

	public function get_custom_post_types() {
		$cpt_options = array(
			'_builtin'    => false,
			'has_archive' => true
		);
		$cpt_options = apply_filters('cpt_options_post_types_params', $cpt_options);

		return get_post_types($cpt_options);
	}

	// Suffix of the page ID: '' for the post type page itself, '_{subpage}' for subpages.
	public static function page_slug($name, $cpt) {
		return $name !== $cpt ? '_' . strtolower(preg_replace('/[^a-zA-Z0-9_]/', '_', $name)) : '';
	}

	public function register_post_type_options_page($name, $cpt) {
		$slug   = self::page_slug($name, $cpt);
		$cpt_id = 'cpt_' . $cpt . $slug;

		/* translators: %s: post type name or subpage name */
		$human_page_name = sprintf(__('%s Options', 'acf-cpt-options-pages'), ucfirst(str_replace('_', ' ', $name)));

		if(defined('ICL_LANGUAGE_CODE')) {
			$cpt_id = $cpt_id . '_' . ICL_LANGUAGE_CODE;
		}

		$cpt_acf_page = array(
			'parent_slug' => 'edit.php?post_type=' . $cpt,
			'capability'  => 'edit_posts',
			'post_id'     => $cpt_id,
			'position'    => null,
			'icon_url'    => false,
			'redirect'    => false
		);

		$cpt_acf_custom = array(
			'page_title' => $human_page_name,
			'menu_title' => $human_page_name,
			'menu_slug'  => $slug . '-' . $cpt . '-acfcpt-options',
			'capability' => 'edit_posts',
		);

		$cpt_acf_custom = apply_filters("{$cpt_id}_acf_page_args", $cpt_acf_custom);
		$cpt_acf_page   = array_merge($cpt_acf_page, $cpt_acf_custom);

		acf_add_options_page($cpt_acf_page);
	}

	public function admin_error_notice() {
		if ( ! current_user_can('activate_plugins')) {
			return;
		}
		$message = sprintf(
			/* translators: 1: link to ACF PRO, 2: link to Secure Custom Fields */
			__('<strong>ACF CPT Options Pages</strong> needs %1$s or %2$s to be installed and active.', 'acf-cpt-options-pages'),
			'<a href="https://www.advancedcustomfields.com/pro/" target="_blank" rel="noopener">ACF PRO</a>',
			'<a href="' . esc_url(self_admin_url('plugin-install.php?s=secure-custom-fields&tab=search&type=term')) . '">Secure Custom Fields</a>'
		);
		echo '<div class="notice notice-error"><p>' . wp_kses_post($message) . '</p></div>';
	}

	public function plugin_action_links($links) {
		$links[] = '<a href="' . esc_url($this->settings_url()) . '">' . esc_html__('Settings', 'acf-cpt-options-pages') . '</a>';
		$links[] = '<a href="https://github.com/Tusko/ACF-CPT-Options-Pages#usage" target="_blank" rel="noopener">' . esc_html__('Documentation', 'acf-cpt-options-pages') . '</a>';
		$links[] = '<a href="https://arsmoon.com/" target="_blank" rel="noopener">Supported by Arsmoon</a>';
		$links[] = '<a href="' . esc_url(self::DONATE_URL) . '" target="_blank" rel="noopener">' . esc_html__('Support plugin', 'acf-cpt-options-pages') . '</a>';

		return $links;
	}

	public function options_page_render() {
		$hook = add_submenu_page('edit.php?post_type=acf-field-group', __('CPT Options Pages', 'acf-cpt-options-pages'), __('CPT Options Pages', 'acf-cpt-options-pages'), 'manage_options', CPT_ACF_DOMAIN . '-settings', array($this, 'options_page_tpl'));
		add_action("load-$hook", array($this, 'settings_page_load'));
	}

	public function settings_url() {
		return admin_url('edit.php?post_type=acf-field-group&page=' . CPT_ACF_DOMAIN . '-settings');
	}

	// Runs before any output, so we can save and redirect: the fresh request
	// registers the new options pages in the admin menu.
	public function settings_page_load() {
		wp_enqueue_script('acf_cpt_logic', CPT_ACF_PLUGIN_DIR . 'assets/acf-cpt-logic.js', array('jquery'), CPT_ACF_VERSION, true);

		if ( ! isset($_POST['cpts'])) {
			return;
		}
		if ( ! current_user_can('manage_options')) {
			wp_die(esc_html__('Insufficient permissions.', 'acf-cpt-options-pages'));
		}
		check_admin_referer('acf_cpt_options_pages_save', 'acf_cpt_options_pages_nonce');

		// Values are sanitized key by key in sanitize_cpts().
		$cpts = wp_unslash($_POST['cpts']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		update_option('acf-cpt-archives', $this->sanitize_cpts($cpts), false);

		wp_safe_redirect(add_query_arg('updated', '1', $this->settings_url()));
		exit;
	}

	public function options_page_tpl() {
		include __DIR__ . '/tpl-settings-page.php';
	}
}

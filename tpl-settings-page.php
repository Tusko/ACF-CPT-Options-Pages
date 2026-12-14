<?php

defined('ABSPATH') or die('No script kiddies please!');

$cpts         = $this->get_custom_post_types();
$cpts_enabled = $this->get_registered_cpts();
?>
<div class="wrap">
    <style>
        .sub-line * {
            vertical-align: middle;
            display: inline-block
        }
        .sub-line input + span {
            margin-left: 20px
        }
        .cpt-row .dashicons {
            cursor: pointer
        }
    </style>
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

    <?php if(isset($_GET['updated'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
        <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Settings saved.', 'acf-cpt-options-pages'); ?></p></div>
    <?php } ?>

    <form method="post" action="" class="acf-cpt-register" data-subpage="<?php esc_attr_e('Subpage Name', 'acf-cpt-options-pages'); ?>" data-duplicate="<?php esc_attr_e('This subpage name is already used.', 'acf-cpt-options-pages'); ?>">
        <?php wp_nonce_field('acf_cpt_options_pages_save', 'acf_cpt_options_pages_nonce'); ?>
        <h3><?php esc_html_e('Choose post types to enable options page', 'acf-cpt-options-pages'); ?></h3>
        <?php if($cpts) {
            foreach($cpts as $cpt) {
                if( ! post_type_exists($cpt)) {
                    continue;
                }
                // Nothing saved yet = every post type is enabled.
                $enabled = ! $cpts_enabled || isset($cpts_enabled[$cpt]); ?>
                <hr />
                <div class="cpt-row">
                    <h4>
                        <label>
                            <input type="checkbox" name="cpts[<?php echo esc_attr($cpt); ?>]" value="<?php echo esc_attr($cpt); ?>" <?php checked($enabled); ?> />
                            <span><?php echo esc_html(get_post_type_object($cpt)->labels->name); ?></span>
                        </label>
                        <?php if($enabled) { ?>
                            <span class="dashicons dashicons-plus-alt" title="<?php esc_attr_e('Add subpage', 'acf-cpt-options-pages'); ?>"></span>
                        <?php } ?>
                    </h4>
                    <?php if(isset($cpts_enabled[$cpt]) && is_array($cpts_enabled[$cpt])) {
                        foreach($cpts_enabled[$cpt] as $sub) { ?>
                            <p class="sub-line">
                                <span><?php esc_html_e('Subpage Name', 'acf-cpt-options-pages'); ?></span>
                                <input type="text" name="cpts[<?php echo esc_attr($cpt); ?>][]" value="<?php echo esc_attr($sub); ?>">
                                <span><?php esc_html_e('Page ID', 'acf-cpt-options-pages'); ?></span>
                                <input class="regular-text" type="text" readonly value="<?php echo esc_attr('cpt_' . $cpt . self::page_slug($sub, $cpt)); ?>">
                                <span class="dashicons dashicons-trash"></span>
                            </p>
                        <?php }
                    } ?>
                </div>
            <?php } ?>
            <p><a href="<?php echo esc_url(self::DONATE_URL); ?>" target="_blank" rel="noopener"><?php esc_html_e('Support plugin development', 'acf-cpt-options-pages'); ?></a></p>
        <?php } else { ?>
            <p><?php esc_html_e('No Custom Post Types found.', 'acf-cpt-options-pages'); ?></p>
        <?php } ?>

        <input type="hidden" name="cpts[0]" value="0" />

        <?php submit_button(); ?>

    </form>

</div><!-- /.wrap -->

<?php
// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct script access denied.' );
}
/*---------------------------------------------------
/* CUSTOM HEADER CSS
/*---------------------------------------------------*/
add_action('wp_enqueue_scripts', 'g5plus_framework_enqueue_custom_page_styles',12);
function g5plus_framework_enqueue_custom_page_styles() {
	if (is_singular()) {
		$custom_page_css = g5plus_framework_get_custom_page_css(get_the_ID());
		wp_add_inline_style('g5plus_framework_vc_customize_css', $custom_page_css);
	}
}

if (!function_exists('g5plus_framework_save_custom_page_css')) {
	function g5plus_framework_save_custom_page_css($post_id) {
		if (empty($_POST) || (!isset($_POST['_wpnonce']))) {
			return;
		}
		$wpnonceKey = "update-post_{$post_id}";
		if (!wp_verify_nonce($_POST['_wpnonce'],$wpnonceKey)) return;

		$prefix = 'g5plus_';
		$enable_page_color = g5plus_rwmb_meta($prefix . 'enable_page_color', array(), $post_id);
		$css_variable = g5plus_custom_css_variable($post_id);
		$css_variable_key = md5(json_encode($css_variable) . ($enable_page_color == '1'));
		g5plus_framework_update_custom_page_css($enable_page_color, $css_variable,$css_variable_key);
	}
	add_action('save_post','g5plus_framework_save_custom_page_css');
}

if (!function_exists('g5plus_framework_get_custom_page_css')) {
	function g5plus_framework_get_custom_page_css($page_id) {
		$prefix = 'g5plus_';
		$enable_page_color = g5plus_rwmb_meta($prefix . 'enable_page_color', array(), $page_id);
		$css_variable = g5plus_custom_css_variable($page_id);
		$css_variable_key = md5(json_encode($css_variable) . ($enable_page_color == '1'));
		$css = get_option('g5plus_custom_page_css_'. $css_variable_key);
		if (!$css) {
			$css = g5plus_framework_update_custom_page_css($enable_page_color, $css_variable,$css_variable_key);
		}
		return $css;
	}
}

if (!function_exists('g5plus_framework_update_custom_page_css')) {
	function g5plus_framework_update_custom_page_css($enable_page_color,$css_variable,$css_variable_key) {
		$css = '';
		if (function_exists('g5plus_custom_css_variable')) {
			if (!class_exists('Less_Parser')) {
				require_once PLUGIN_G5PLUS_FRAMEWORK_DIR . 'g5plus-framework/less/Less.php';
			}
			$parser = new Less_Parser(array( 'compress'=>true ));
			$parser->parse($css_variable, G5PLUS_FRAMEWORK_THEME_URL);
			$parser->parseFile( G5PLUS_FRAMEWORK_THEME_DIR . 'assets/css/less/variable.less', G5PLUS_FRAMEWORK_THEME_URL );
			$parser->parseFile( G5PLUS_FRAMEWORK_THEME_DIR . 'assets/css/less/header-customize.less', G5PLUS_FRAMEWORK_THEME_URL );
			$parser->parseFile( G5PLUS_FRAMEWORK_THEME_DIR . 'assets/css/less/footer-customize.less', G5PLUS_FRAMEWORK_THEME_URL );
			if ($enable_page_color == '1') {
				$parser->parseFile( G5PLUS_FRAMEWORK_THEME_DIR . 'assets/css/less/color.less' );
			}

			$css = $parser->getCss();
		}
		update_option('g5plus_custom_page_css_' . $css_variable_key,$css);
		return $css;
	}
}
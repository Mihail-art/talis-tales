<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 8/31/2015
 * Time: 3:20 PM
 */
if ( ! defined( 'ABSPATH' ) ) die( '-1' );
if (!class_exists('g5plusFramework_Shortcode_Google_Map')) {
	class g5plusFramework_Shortcode_Google_Map{
		function __construct() {
			add_shortcode('handmade_google_map', array($this, 'google_map' ));
		}
		function google_map($atts) {
			$location_x = '';
			$location_y = '';
			$marker_title = '';
			$map_height = '';
			$map_zoom = '';
			$map_style = '';
			$el_class='';
			$css_animation = $duration = $delay = '';
			$atts = vc_map_get_attributes( 'handmade_google_map', $atts );
			extract( $atts );
			global $g5plus_handmade_options;
			$min_suffix = (isset($g5plus_handmade_options['enable_minifile_js']) && $g5plus_handmade_options['enable_minifile_js'] == 1) ? '.min' : '';


			$googlemap_base_url = (isset($g5plus_handmade_options['enable_googlemap_ssl']) && $g5plus_handmade_options['enable_googlemap_ssl'] == 1) ? 'https://maps-api-ssl.google.com/maps/api/js' : 'http://maps.googleapis.com/maps/api/js';
			$googlemap_api_key = isset($g5plus_handmade_options['googlemap_api_key']) ? $g5plus_handmade_options['googlemap_api_key'] : '';
			$googlemap_url = sprintf('%s?libraries=places&language=%s&key=%s',$googlemap_base_url,get_locale(),$googlemap_api_key);
			wp_enqueue_script('google-map', $googlemap_url, array(), false, true);
			wp_enqueue_script('handmade-google-maps', plugins_url('handmade-framework/includes/shortcodes/google-map/assets/js/google-map' . $min_suffix . '.js'), array('google-map'), false, true);
			$g5plus_animation = ' ' . esc_attr($el_class) . g5plusFramework_Shortcodes::g5plus_get_css_animation($css_animation);
			ob_start();
			?>
			<div class="handmade-google-map<?php echo esc_attr($g5plus_animation) ?>"  data-location-x="<?php echo esc_attr($location_x) ?>" data-location-y="<?php echo esc_attr($location_y) ?>"
			     data-marker-title="<?php echo esc_attr($marker_title) ?>" style="height:<?php echo esc_attr($map_height) ?>"
				 data-map-zoom="<?php echo esc_attr($map_zoom) ?>" data-map-style="<?php echo esc_attr($map_style) ?>" <?php echo g5plusFramework_Shortcodes::g5plus_get_style_animation($duration,$delay); ?>></div>
			<?php
			$content = ob_get_clean();
			return $content;
		}
	}
	new g5plusFramework_Shortcode_Google_Map();
}
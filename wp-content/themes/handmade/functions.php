<?php
define( 'HOME_URL', trailingslashit( home_url() ) );
define( 'THEME_DIR', trailingslashit( get_template_directory() ) );
define( 'THEME_URL', trailingslashit( get_template_directory_uri() ) );
if (!function_exists('g5plus_get_option')) {
	function g5plus_get_option($key,$default = '') {
		global $g5plus_handmade_options;
		return (isset($g5plus_handmade_options) && isset($g5plus_handmade_options[$key])) ? $g5plus_handmade_options[$key] : $default;
	}
}

if (!function_exists('g5plus_include_theme_options')) {
	function g5plus_include_theme_options() {
		require_once( THEME_DIR . 'includes/options-config.php' );
	}
	g5plus_include_theme_options();
}

if (!function_exists('g5plus_include_library')) {
	function g5plus_include_library() {
        require_once(THEME_DIR . 'g5plus-framework/g5plus-framework.php');
		require_once(THEME_DIR . 'includes/register-require-plugin.php');
		require_once(THEME_DIR . 'includes/theme-setup.php');
		require_once(THEME_DIR . 'includes/sidebar.php');
		require_once(THEME_DIR . 'includes/meta-boxes.php');
		require_once(THEME_DIR . 'includes/admin-enqueue.php');
		require_once(THEME_DIR . 'includes/theme-functions.php');
		require_once(THEME_DIR . 'includes/theme-action.php');
		require_once(THEME_DIR . 'includes/theme-filter.php');
		require_once(THEME_DIR . 'includes/frontend-enqueue.php');
		if( class_exists('Vc_Manager')) {
			require_once(THEME_DIR . 'includes/vc-functions.php');
		}
    }
	g5plus_include_library();
}
add_action( 'wp_enqueue_scripts', 'child_theme_enqueue_styles', 1000 );
function child_theme_enqueue_styles() {
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'g5plus_framework_style' ) );
}

add_action( 'after_setup_theme', 'g5plus_child_theme_setup');
function g5plus_child_theme_setup(){
    $language_path = get_stylesheet_directory() .'/languages';
    if(is_dir($language_path)){
        load_child_theme_textdomain('g5plus-handmade', $language_path );
    }
}

add_action( 'after_switch_theme', 'g5plus_child_after_switch_theme',1 );
function g5plus_child_after_switch_theme() {
	$sidebars_widgets =  get_theme_mod('sidebars_widgets');
	foreach ($sidebars_widgets['data'] as $k => $v) {
		if (!is_array($v)) {
			unset($sidebars_widgets['data'][$k]);
		}
	}
	set_theme_mod('sidebars_widgets', $sidebars_widgets);
}
// if you want to add some custom function

function register_load_fragments_script() {
	// Register the script
	wp_register_script( 'load-fragments-script', get_template_directory_uri() . '/js/load-fragments.js', array(), '20170121', true  );

	// Substitustions in script
	$translation_array = array(
		 'cart_hash_key' => WC()->ajax_url() . '-wc_cart_hash'
	);
	wp_localize_script( 'load-fragments-script', 'substitutions', $translation_array );

	wp_enqueue_script( 'load-fragments-script' );
}


function estimated_reading_time(){
	$post = get_post();
	$postcnt = strip_tags( $post->post_content );
	$words = count(preg_split('/\s+/', $postcnt));
	$minutes = floor( $words / 120 );
	$seconds = floor( $words % 120 / ( 120 / 60 ) );
	if (1 <= $minutes){$estimated_time = $minutes . ($minutes == 1 ? '' : '');}
	else{$estimated_time = $seconds . ' ' . ($seconds == 1 ? '' : 's');}
	echo $estimated_time;
	}
	
	
	
	
/**
 * Новый таб для продуктов 
 */
add_filter( 'woocommerce_product_tabs', 'rmn_woo_custom_tabs' );
function rmn_woo_custom_tabs($tabs) {
	$tabs_title = $tabs_name;
	if (pll_current_language() == 'en') {
		$tabs_name = __( 'Delivery & Returns', 'mytheme' );
	}
	if (pll_current_language() == 'lt') {
		$tabs_name = __( 'Pristatymas ir grąžinimas', 'mytheme' );
	}
  $tabs['product_custom_tab'] = array(
    'title'    => __( $tabs_name, 'mytheme' ), 
    'priority' => 20,                               
    'callback' => 'rmn_custom_product_tab'          
  );

  return $tabs;
}

function rmn_custom_product_tab() {
	if(pll_current_language() == 'en') {
		echo '
		
			<div class="delivery-tab-content">
				<h2>
					Delivery & Returns
				</h2>
				<p>The Tali’s Tales e-Store page is currently being prepared and refined.</p>	
				<p>Today we deliver the purchased goods through OMNIVA LT. If you wish to purchase by courier or mail, please contact us by e-mail bearshut@gmail.com</p>
				<p>For shipping to other countries of the world, please  contact us by e-mail bearshut@gmail.comImportant: Delivery terms don’t include the day of transfer of a parcel to the post or to the courier and the time of custom procedures which, as a rule, don’t exceed 24 hours. Delivery terms are preliminary therefore in exceptional cases (for example, the holiday periods) delivery of goods can be late on circumstances, unforeseen and independent of us. Accepting a parcel, check whether there are no visible damages of packing and/or goods. If you have noticed damage of packing and/or goods,  inform  in writing the postman or the courier . If you don’t do it, the claim for damages will be rejected.</p>	
			</div>

		';
	}
	if(pll_current_language() == 'lt') {
		echo '

			<div class="delivery-tab-content">
				<h2>
					Pristatymas ir grąžinimas
				</h2> 
				<p>Šiuo metu yra ruošiamas ir tobulinamas Tali’s Tales e-parduotuvės puslapis.</p>
				<p>Šiandien įsigytas prekes pristatome per OMNIVA LT. Norintys įsigyti per kurjerį ar paštu susisiekite el.paštu bearshut@gmail.com</p>
				<p>Dėl siuntimo į kitas pasaulio šalis susisiekite su mumis el. paštu bearshut@gmail.comSvarbu: į pristatymo terminus neįeina siuntos perdavimo paštui ar kurjeriui diena ir muitinės procedūrų, kurios, kaip taisyklė, ne ilgiau kaip 24 valandas. Pristatymo terminai yra preliminarūs, todėl išskirtiniais atvejais (pvz., švenčių laikotarpiais) prekių pristatymas gali vėluoti dėl aplinkybių, nenumatytų ir nuo mūsų nepriklausomų. Priimdami siuntą patikrinkite, ar nėra matomų pakuotės ir/ar prekių pažeidimų. Jei pastebėjote pakuotės ir/ar prekių pažeidimus, apie tai raštu informuokite paštininką arba kurjerį. Jei to nepadarysite, reikalavimas atlyginti žalą bus atmestas.</p>
			</div>

		';
	}
}


/**
 * Hide shipping rates when free shipping is available.
 * Updated to support WooCommerce 2.6 Shipping Zones.
 *
 * @param array $rates Array of rates found for the package.
 * @return array
 */
function my_hide_shipping_when_free_is_available( $rates ) {
	$free = array();
	foreach ( $rates as $rate_id => $rate ) {
		if ( 'free_shipping' === $rate->method_id ) {
			$free[ $rate_id ] = $rate;
			break;
		}
	}
	return ! empty( $free ) ? $free : $rates;
}
add_filter( 'woocommerce_package_rates', 'my_hide_shipping_when_free_is_available', 100 );


























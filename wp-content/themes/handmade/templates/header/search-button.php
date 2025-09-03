<?php
	global  $g5plus_header_customize_current;

	$prefix = 'g5plus_';

	$search_box_type = g5plus_get_option('search_box_type','standard') ;
	$search_box_submit = $search_box_type == 'standard' ? 'submit' : 'button';

	$header_customize_nav_search_button_style = 'default';
	switch ($g5plus_header_customize_current) {
		case 'nav':
			$enable_header_customize_nav = g5plus_rwmb_meta($prefix . 'enable_header_customize_nav');
			if ($enable_header_customize_nav == '1') {
				$header_customize_nav_search_button_style = g5plus_rwmb_meta($prefix . 'header_customize_nav_search_button_style');
			}
			else {
				$header_customize_nav_search_button_style = g5plus_get_option('header_customize_nav_search_button_style','default');
			}

			break;
		case 'left':
			$enable_header_customize_left = g5plus_rwmb_meta($prefix . 'enable_header_customize_left');
			if ($enable_header_customize_left == '1') {
				$header_customize_nav_search_button_style = g5plus_rwmb_meta($prefix . 'header_customize_left_search_button_style');
			}
			else {
				$header_customize_nav_search_button_style = g5plus_get_option('header_customize_left_search_button_style','default');
			}
			break;
		case 'right':
			$enable_header_customize_right = g5plus_rwmb_meta($prefix . 'enable_header_customize_right');
			if ($enable_header_customize_right == '1') {
				$header_customize_nav_search_button_style = g5plus_rwmb_meta($prefix . 'header_customize_right_search_button_style');
			}
			else {
				$header_customize_nav_search_button_style = g5plus_get_option('header_customize_right_search_button_style','default');
			}
			break;
	}

	$search_button_wrapper_class = array(
		'search-button-wrapper',
		'header-customize-item',
		'style-' . esc_attr($header_customize_nav_search_button_style)
	);
?>
<div class="<?php echo join(' ', $search_button_wrapper_class) ?>">
	<a class="icon-search-menu" href="#" data-search-type="<?php echo esc_attr($search_box_type) ?>"><i class="wicon fa fa-search"></i></a>
</div>
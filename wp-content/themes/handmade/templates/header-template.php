<?php
global $g5plus_header_layout;
// SHOW HEADER
$header_show_hide = '1';
$prefix = 'g5plus_';
if (!is_search()) {
	$header_show_hide = g5plus_rwmb_meta($prefix . 'header_show_hide');
}
if (($header_show_hide === '')) {
	$header_show_hide = '1';
}
?>
<?php if (($header_show_hide == '1')): ?>
	<?php g5plus_get_template('header/header-mobile-template' ); ?>
	<?php g5plus_get_template('header/' . $g5plus_header_layout ); ?>
	<?php g5plus_get_template('header/search','popup'); ?>
<?php endif; ?>
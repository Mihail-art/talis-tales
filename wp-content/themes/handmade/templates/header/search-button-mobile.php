<?php
	$opt_search_box_type = g5plus_get_option('search_box_type','standard');
?>
<div class="search-button-wrapper header-customize-item">
	<a class="icon-search-menu" href="#" data-search-type="<?php echo esc_attr($opt_search_box_type) ?>"><i class="wicon fa fa-search"></i></a>
</div>
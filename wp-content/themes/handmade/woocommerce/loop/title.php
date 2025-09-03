<?php
/**
 * Product loop title
 *
 * @author  WooThemes
 * @package WooCommerce/Templates
 * @version 2.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

?>
<div class="product-name-h3">
    <h3 class="product-name p-font"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
</div>



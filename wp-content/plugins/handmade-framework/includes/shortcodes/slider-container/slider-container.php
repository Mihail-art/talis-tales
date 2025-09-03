<?php
// don't load directly
if (!defined('ABSPATH')) die('-1');
if (!class_exists('g5plusFramework_Shortcode_Slider_Container')) {
	class g5plusFramework_Shortcode_Slider_Container
	{
		function __construct()
		{
			add_shortcode('handmade_slider_container', array($this, 'slider_container_shortcode'));
		}

		function slider_container_shortcode($atts, $content)
		{
			/**
			 * Shortcode attributes
			 * @var $navigation
			 * @var $pagination
			 * @var $margin
			 * @var $singleitem
			 * @var $stoponhover
			 * @var $autoplay
			 * @var $itemsdesktop
			 * @var $itemsdesktopsmall
			 * @var $itemstablet
			 * @var $itemstabletsmall
			 * @var $itemsmobile
			 * @var $autoheight
			 * @var $slidespeed
			 * @var $paginationspeed
			 * @var $rewindspeed
			 * @var $el_class
			 * @var $css_animation
			 * @var $duration
			 * @var $delay
			 */
			$atts = vc_map_get_attributes( 'handmade_slider_container', $atts );
			extract( $atts );
			$g5plus_animation = ' ' . esc_attr($el_class) . g5plusFramework_Shortcodes::g5plus_get_css_animation($css_animation);
            $data_carousel='';

			$slidespeed = is_numeric($slidespeed) ? absint($slidespeed) : 200;
			$paginationspeed = is_numeric($paginationspeed) ? absint($paginationspeed) : 800;
			$itemsdesktop = is_numeric($itemsdesktop) ?  absint($itemsdesktop) : 4;
			$itemsdesktopsmall = is_numeric($itemsdesktopsmall) ?  absint($itemsdesktopsmall) : 3;
			$itemstablet = is_numeric($itemstablet) ?  absint($itemstablet) : 2;
			$itemstabletsmall = is_numeric($itemstabletsmall) ?  absint($itemstabletsmall) : 2;
			$itemsmobile = is_numeric($itemsmobile) ?  absint($itemsmobile) : 1;
			$margin = is_numeric($margin) ? absint($margin) : 30;



			$owl_wrap_args = array(
				'autoHeight' => $autoheight == 'yes',
				'nav' =>  $navigation === 'yes',
				'dots' => $pagination === 'yes',
				'autoplayHoverPause' => $stoponhover === 'yes',
				'loop' => true,
				'autoplay' => $autoplay !== '',
				'autoplayTimeout' => $autoplay,
				'dotsSpeed' => $paginationspeed,
				'smartSpeed' => $slidespeed,
				'responsive' => array(
					0 => array(
						'items' => $itemsmobile,
						'margin' => $itemsmobile == 1 ? 0 : $margin
					),
					480 => array(
						'items' => $itemstabletsmall,
						'margin' => $itemstabletsmall == 1 ? 0 : $margin
					),
					768 => array(
						'items' => $itemstablet,
						'margin' => $itemstablet == 1 ? 0 : $margin
					),
					992 => array(
						'items' => $itemsdesktopsmall,
						'margin' => $itemsdesktopsmall == 1 ? 0 : $margin
					),
					1200 => array(
						'items' => $itemsdesktop,
						'margin' => $itemsdesktop == 1 ? 0 : $margin
					),
				),
			);

            ob_start();?>
            <div data-toggle="carousel" data-plugin-options='<?php echo json_encode($owl_wrap_args); ?>' class="handmade-slider-container owl-carousel <?php echo esc_attr($g5plus_animation) ?>" <?php echo g5plusFramework_Shortcodes::g5plus_get_style_animation($duration,$delay); ?>>
            <?php echo do_shortcode($content) ?>
            </div>
            <?php
            $output = ob_get_clean();
            return $output;
		}
	}
    new g5plusFramework_Shortcode_Slider_Container();
}
if ( class_exists( 'WPBakeryShortCodesContainer' ) ) {
    class WPBakeryShortCode_handmade_slider_container extends WPBakeryShortCodesContainer {
    }
}
?>
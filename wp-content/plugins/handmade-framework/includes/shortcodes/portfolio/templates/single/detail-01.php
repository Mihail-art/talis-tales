<?php

do_action( 'g5plus_before_page' );

$data_section_id = uniqid();
$cat             = $cat_filter = '';
$terms           = wp_get_post_terms( get_the_ID(), array( G5PLUS_PORTFOLIO_CATEGORY_TAXONOMY ) );
foreach ( $terms as $term ) {
	$cat_filter .= preg_replace( '/\s+/', '', $term->name ) . ' ';
	$cat        .= '<span><a href="' . get_category_link( $term->term_id ) . '">' . $term->name . '</a></span> , ';
}
?>
<div class="portfolio-full detail-01" id="content">
	<div class="fullwidth">
		<div class="container">
			<div class="portfolio-title-wrap">
				<h2 class="portfolio-title p-font"><?php the_title() ?></h2>
			</div>
			<div class="post-slideshow owl-carousel owl-theme manual"
			     id="post_slideshow_<?php echo esc_attr( $data_section_id ) ?>">
				<?php if ( is_array($meta_values) && count( $meta_values ) > 0 ) {
					$index = 0;
					foreach ( $meta_values as $image ) {
						$img = '';
						if ( function_exists( 'matthewruddy_image_resize_id' ) ) {
							$img = matthewruddy_image_resize_id( $image, 970, 747 );
						}
						?>
						<div class="item">
							<a class="nav-post-slideshow" href="javascript:;"
							   data-section-id="<?php echo esc_attr( $data_section_id ) ?>"
							   data-index="<?php echo esc_attr( $index ++ ) ?>">
								<img alt="portfolio" src="<?php echo esc_url( $img ) ?>"/>
							</a>
						</div>
					<?php }
				} else {
					if ( is_array($imgThumbs) && count( $imgThumbs ) > 0 ) { ?>
						<div class="item"><img alt="portfolio" src="<?php echo esc_url( $imgThumbs[0] ) ?>"/>
						</div>
					<?php }
				}
				?>
			</div>
		</div>
		<div class="paging-wrap">
			<div class="container">
				<div class="slideshow-paging owl-carousel owl-theme manual" data-current-index="0"
				     data-total-items="<?php echo esc_attr( count( $meta_values ) ) ?>"
				     id="slideshow_paging_<?php echo esc_attr( $data_section_id ) ?>">
					<?php if ( is_array($meta_values) &&  count( $meta_values ) > 0 ) {
						$index = 0;
						foreach ( $meta_values as $image ) {
							$img = '';
							if ( function_exists( 'matthewruddy_image_resize_id' ) ) {
								$img = matthewruddy_image_resize_id( $image, 170, 129 );
							}
							?>
							<div class="item">
								<a href="javascript:;" class="nav-slideshow"
								   data-section-id="<?php echo esc_attr( $data_section_id ) ?>"
								   data-index="<?php echo esc_attr( $index ++ ) ?>">
									<img alt="portfolio" src="<?php echo esc_url( $img ) ?>"/>
								</a>
							</div>
						<?php }
					} else {
						if ( is_array($imgThumbs) && count( $imgThumbs ) > 0 ) { ?>
							<div class="item">
								<img alt="portfolio" src="<?php echo esc_url( $imgThumbs[0] ) ?>"/>
							</div>
						<?php }
					}
					?>
				</div>
			</div>
		</div>

		<div class="container">
			<div class="row portfolio-content-wrap">
				<div class="col-md-12">
					<div class="portfolio-info">
						<h5 class="clear-top title s-font line-height-1"><?php echo esc_html__( 'About Project', 'g5plus-handmade' ) ?></h5>
					</div>
				</div>
				<div class="col-md-9">
					<div class="portfolio-info">
						<?php the_content() ?>
					</div>
				</div>
				<div class="col-md-3">
					<div class="portfolio-info spec">
						<?php
						$meta = get_post_meta( get_the_ID(), 'portfolio_custom_fields', true );
						if ( isset( $meta ) && is_array( $meta ) && isset($meta['portfolio_custom_fields']) && is_array($meta['portfolio_custom_fields']) && count( $meta['portfolio_custom_fields'] ) > 0 ) {
							for ( $i = 0; $i < count( $meta['portfolio_custom_fields'] ); $i ++ ) {
								?>
								<div class="portfolio-info-box">
									<h6 class="p-color p-font"><?php echo wp_kses_post( $meta['portfolio_custom_fields'][ $i ]['custom-field-title'] ) ?>
										: </h6>
									<div class="portfolio-term line-height-1"><?php echo wp_kses_post( $meta['portfolio_custom_fields'][ $i ]['custom-field-description'] ) ?></div>
								</div>
							<?php }
						}
						?>
						<div class="portfolio-info-box">
							<h6 class="p-color p-font"><?php echo esc_html__( 'Date', 'g5plus-handmade' ) ?>: </h6>
							<div class="portfolio-term line-height-1"><?php echo date( get_option( 'date_format' ), strtotime( $post->post_date ) ) ?></div>
						</div>
						<div class="portfolio-info-box">
							<h6 class="p-color p-font"><?php echo esc_html__( 'Category', 'g5plus-handmade' ) ?>: </h6>
							<div class="portfolio-term line-height-1"><?php echo rtrim( $cat, ',' ); ?></div>
						</div>
						<div class="portfolio-info-box">
							<h6 class="p-color p-font"><?php echo esc_html__( 'Client', 'g5plus-handmade' ) ?>: </h6>
							<div class="portfolio-term line-height-1"><?php echo esc_html( $client ) ?></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>

<script type="text/javascript">
	(function ($) {
		"use strict";
		$(window).load(function () {

			var slider_main = $('.post-slideshow', '#content'),
				slider_thumb = $('.slideshow-paging', '#content');

			slider_main.owlCarousel({
				items: 1,
				smartSpeed: 600,
				navText: ['<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>'],
				nav: true,
				navElement: 'div',
				dots: false
			}).on('changed.owl.carousel', syncPosition);


			slider_thumb.on('initialized.owl.carousel', function (event) {
				slider_thumb.find(".owl-item").eq(0).addClass("current");
			}).owlCarousel({
				nav: false,
				dots: false,
				margin : 30,
				responsive: {
					// breakpoint from 0 up
					0: {
						items: 2,
						margin : 10
					},
					// breakpoint from 480 up
					480: {
						items: 3
					},
					// breakpoint from 768 up
					768: {
						items: 4
					},
					992: {
						items: 5
					},
					1200: {
						items: 6
					}
				}
			});


			function syncPosition(el) {
				//if you set loop to false, you have to restore this next line
				var current = el.item.index;

				slider_thumb
					.find(".owl-item")
					.removeClass("current")
					.eq(current)
					.addClass("current");
				var onscreen = slider_thumb.find('.owl-item.active').length - 1;
				var start = slider_thumb.find('.owl-item.active').first().index();
				var end = slider_thumb.find('.owl-item.active').last().index();

				if (current > end) {
					slider_thumb.data('owl.carousel').to(current, 100, true);
				}
				if (current < start) {
					slider_thumb.data('owl.carousel').to(current - onscreen, 100, true);
				}
			}

			slider_thumb.on("click", ".owl-item", function (e) {
				e.preventDefault();
				if ($(this).hasClass('current')) return;
				var number = $(this).index();
				slider_main.data('owl.carousel').to(number, 300, true);
			});



		})


	})(jQuery);
</script>


<!DOCTYPE html>
<!-- Open Html -->
<html <?php language_attributes(); ?>>
	<!-- Open Head -->
	<head>
		<?php wp_head(); ?>
		<script type='application/ld+json'> 
{
  "@context": "http://www.schema.org",
  "@type": "Organization",
  "name": "MB Clavus",
  "url": "https://www.test.vakulenko.fun/contacts-us/",
  "logo": "https://www.test.vakulenko.fun/wp-content/uploads/2023/04/logo.png",
  "description": "Talis Tales Atelier Įmonės pavadinimas MB Clavus",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Kaštonų g. 10, Pakonys, LT-14211 Vilniaus r.",
    "addressLocality": "Vilniaus",
    "postalCode": "01100",
    "addressCountry": "Lietuviškai"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": "54.68897785040637",
    "longitude": "25.26058680076074"
  },
  "hasMap": "https://goo.gl/maps/LqBSe2ahBbnEoVz48",
  "openingHours": "Mo, Tu, We, Th, Fr 09:00-18:00 Sa -",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+37061266879"
  }
}
 </script>
	</head>
	<!-- Close Head -->
	<body <?php body_class(); ?>>

		<?php
		if (function_exists('wp_body_open')) {
			wp_body_open();
		}
			/**
			 * @hooked - g5plus_site_loading - 5
			 **/
			do_action('g5plus_before_page_wrapper');
		?>

		<!-- Open Wrapper -->
		<div id="wrapper">

		<?php
		/**
		 * @hooked - g5plus_page_above_header - 5
		 * @hooked - g5plus_page_top_bar - 10
		 * @hooked - g5plus_page_header - 15
		 **/
		do_action('g5plus_before_page_wrapper_content');
		?>

			<!-- Open Wrapper Content -->
			<div id="wrapper-content" class="clearfix">

			<?php
			/**
			 **/
			do_action('g5plus_main_wrapper_content_start');
			?>

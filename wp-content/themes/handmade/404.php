<?php
get_header();
do_action('g5plus_before_page');
$title_404 = g5plus_get_option('title_404',esc_html__('404 Page','g5plus-handmade'));
$subtitle_404 = g5plus_get_option('subtitle_404',esc_html__('The page you are looking for does not exist.','g5plus-handmade'));
$go_back_url_404 = g5plus_get_option('go_back_url_404');
$go_back_404 = g5plus_get_option('go_back_404',esc_html__('home page','g5plus-handmade'));
if ($go_back_url_404 == '') {
	$go_back_url_404 = get_home_url();
}
?>

<div class="page404 ">
    <div class="container">
        <div class=" content-wrap p-color-bg">
            <h2 class="p-font"><?php echo wp_kses_post($title_404); ?></h2>
            <h4  class="description p-font"><?php echo wp_kses_post($subtitle_404); ?></h4>
            <div class="return">
                <?php echo esc_html__('Return to the ','g5plus-handmade')?>
                <a href="<?php echo esc_url($go_back_url_404) ?>"><?php echo wp_kses_post($go_back_404); ?></a>
            </div>
        </div>

    </div>
</div>
<?php get_footer(); ?>



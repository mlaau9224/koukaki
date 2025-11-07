<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Fleurs_d\'oranger_&_Chats_errants
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'foce' ); ?></a>

	<header id="masthead" class="site-header">
		<nav id="site-navigation" class="main-navigation">
            <div class="site-title">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
            </div>

            <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                <span class="line"></span>
                <span class="line"></span>
                <span class="line"></span>
            </button>
        </nav>

        <div id="primary-menu" class="fullscreen-menu">
            <div class="menu-deco">
                <img src="<?= get_template_directory_uri() . '/assets/images/Sunflower.png' ?>" alt="" class="deco deco-1">
                <img src="<?= get_template_directory_uri() . '/assets/images/orchid.png' ?>" alt="" class="deco deco-2">
                <img src="<?= get_template_directory_uri() . '/assets/images/flower.png' ?>" alt="" class="deco deco-3">
                <img src="<?= get_template_directory_uri() . '/assets/images/random_flower.png' ?>" alt="" class="deco deco-4">
                <img src="<?= get_template_directory_uri() . '/assets/images/hibiscus_footer.png' ?>" alt="" class="deco deco-5">
                <img src="<?= get_stylesheet_directory_uri() . '/images/cat.png' ?>" alt="" class="deco deco-6">
                <img src="<?= get_stylesheet_directory_uri() . '/images/cat2.png' ?>" alt="" class="deco deco-7">
                <img src="<?= get_stylesheet_directory_uri() . '/images/cat3.png' ?>" alt="" class="deco deco-8">
            </div>

            <ul>
                <li class="menu-logo"><img src="<?= get_template_directory_uri() . '/assets/images/logo.png' ?>" alt=""></li>
                <li><a href="#story">Histoire</a></li>
                <li><a href="#characters">Personnages</a></li>
                <li><a href="#place">Lieu</a></li>
                <li><a href="#studio">Studio Koukaki</a></li>
            </ul>

            <div class="menu-footer">Studio Koukaki</div>
        </div>

	</header><!-- #masthead -->
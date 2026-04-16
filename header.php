<?php
/**
 * Site header.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
        <nav class="main-nav" aria-label="<?php esc_attr_e('Main menu', 'euro-maticc'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'fallback_cb' => 'euromaticc_default_menu',
            ]);
            ?>
        </nav>
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/book-a-service')); ?>"><?php esc_html_e('Book a Service', 'euro-maticc'); ?></a>
    </div>
</header>
<main>
<?php
function euromaticc_default_menu(): void
{
    echo '<ul>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
    echo '<li><a href="' . esc_url(home_url('/about')) . '">About</a></li>';
    echo '<li><a href="' . esc_url(home_url('/services')) . '">Services</a></li>';
    echo '<li><a href="' . esc_url(home_url('/pick-and-drop')) . '">Pick and Drop</a></li>';
    echo '<li><a href="' . esc_url(home_url('/shop')) . '">Shop</a></li>';
    echo '<li><a href="' . esc_url(home_url('/catalog')) . '">Catalog</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contact')) . '">Contact</a></li>';
    echo '</ul>';
}

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title( '|', true, 'right' ); ?></title>

    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>"> <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header>
    <h1 id="logo">yes.</h1>
    <nav>
        <navigation-pill>Sun</navigation-pill>
        <navigation-pill>Optical</navigation-pill>
        <navigation-pill>Fit guide</navigation-pill>
        <navigation-pill>Customer care</navigation-pill>
    </nav>
    <button class="nav-toggle" aria-label="toggle navigation">
        <i class="fas fa-bars"></i>
    </button>
</header>
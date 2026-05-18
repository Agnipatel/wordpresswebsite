<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <!-- Premium Fonts & Icons Integration -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Premium WordPress Admin Bar Simulation -->
<?php if ( is_user_logged_in() || true ) : // Always display for preview purposes ?>
<div class="wp-admin-bar-sim">
    <div class="admin-bar-left">
        <a href="<?php echo esc_url( home_url( '/wp-admin/' ) ); ?>" class="admin-bar-item"><i class="fa-brands fa-wordpress"></i></a>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="admin-bar-item font-weight-bold"><i class="fa-solid fa-house"></i> <?php bloginfo( 'name' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/wp-admin/' ) ); ?>" class="admin-bar-item"><i class="fa-solid fa-paintbrush"></i> Customize</a>
        <a href="<?php echo esc_url( home_url( '/wp-admin/' ) ); ?>" class="admin-bar-item"><i class="fa-solid fa-plus"></i> New Product</a>
    </div>
    <div class="admin-bar-right">
        <span class="admin-bar-user">Howdy, <strong>admin</strong> <img src="https://secure.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=26&d=mm&r=g" alt="Avatar" class="avatar-img"></span>
    </div>
</div>
<?php endif; ?>

<div id="page" class="site">
    <!-- Navbar Template Part Integration -->
    <?php get_template_part( 'template-parts/navbar' ); ?>

    <div id="content" class="site-content container py-4">

<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Bỏ qua và tới nội dung chính</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
            <?php mdt_brand(); ?>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Mở menu">
            <span class="menu-toggle-lines"></span>
        </button>
        <nav class="main-navigation" id="primary-navigation" aria-label="Điều hướng chính">
            <?php wp_nav_menu(array(
                'theme_location' => 'primary',
                'container' => false,
                'fallback_cb' => 'mdt_menu_fallback',
            )); ?>
        </nav>
        <a class="button button-primary header-cta" href="<?php echo esc_url(home_url('/lien-he/')); ?>">Liên hệ tư vấn</a>
    </div>
</header>

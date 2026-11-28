<?php

if (!defined('ABSPATH')) {
    exit;
}

function mdt_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    register_nav_menus(array(
        'primary' => __('Menu chính', 'manh-dung-tech'),
        'footer' => __('Menu chân trang', 'manh-dung-tech'),
    ));
}
add_action('after_setup_theme', 'mdt_setup');

function mdt_enqueue_assets()
{
    wp_enqueue_style('mdt-font', 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap', array(), null);
    wp_enqueue_style('mdt-theme', get_stylesheet_uri(), array('mdt-font'), wp_get_theme()->get('Version'));
    wp_enqueue_script('mdt-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), wp_get_theme()->get('Version'), true);
    wp_localize_script('mdt-theme', 'mdtTheme', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('mdt_contact_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'mdt_enqueue_assets');

function mdt_contact_seo()
{
    if (!is_page('lien-he')) {
        return;
    }

    $description = 'Liên hệ MANH DUNG TECH tại Tòa S1.12 – Vinhomes Ocean Park 1, Gia Lâm, Hà Nội. Hotline 0966 628 838.';
    ?>
    <meta name="description" content="<?php echo esc_attr($description); ?>">
    <script type="application/ld+json">
    <?php
    echo wp_json_encode(array(
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => 'MANH DUNG TECH',
        'telephone' => '0966628838',
        'address' => array(
            '@type' => 'PostalAddress',
            'streetAddress' => 'Tòa S1.12, Khu đô thị Vinhomes Ocean Park 1, xã Đa Tốn',
            'addressLocality' => 'Gia Lâm',
            'addressRegion' => 'Hà Nội',
            'addressCountry' => 'VN',
        ),
    ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    ?>
    </script>
    <?php
}
add_action('wp_head', 'mdt_contact_seo', 5);

function mdt_contact_document_title($title)
{
    if (is_page('lien-he')) {
        return 'Liên hệ MANH DUNG TECH | Địa chỉ & Hotline';
    }
    return $title;
}
add_filter('pre_get_document_title', 'mdt_contact_document_title');

function mdt_brand()
{
    ?>
    <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none">
            <path d="M5 18V8l7-4 7 4v10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M9 18v-6h6v6M8 8h8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>
    <span>MANH DUNG <strong class="brand-accent">TECH</strong></span>
    <?php
}

function mdt_primary_menu_items($items, $args)
{
    if (empty($args->theme_location) || $args->theme_location !== 'primary') {
        return $items;
    }

    $hidden_paths = array('/ve-chung-toi', '/tin-tuc');
    $items = array_values(array_filter($items, function ($item) use ($hidden_paths) {
        $path = untrailingslashit((string) wp_parse_url($item->url, PHP_URL_PATH));
        return !in_array($path, $hidden_paths, true);
    }));

    $project_url = home_url('/#du-an');
    foreach ($items as $item) {
        if (isset($item->url) && $item->url === $project_url) {
            return $items;
        }
    }

    $project_item = (object) array(
        'ID' => 0,
        'db_id' => 0,
        'menu_item_parent' => 0,
        'object_id' => 0,
        'object' => 'custom',
        'type' => 'custom',
        'type_label' => __('Custom Link', 'manh-dung-tech'),
        'title' => __('Dự án', 'manh-dung-tech'),
        'url' => $project_url,
        'target' => '',
        'attr_title' => '',
        'description' => '',
        'classes' => array('menu-item', 'menu-item-type-custom', 'menu-item-object-custom', 'menu-item-project'),
        'xfn' => '',
        'current' => false,
        'current_item_ancestor' => false,
        'current_item_parent' => false,
        'menu_order' => 1,
    );

    array_splice($items, 1, 0, array($project_item));
    return $items;
}
add_filter('wp_nav_menu_objects', 'mdt_primary_menu_items', 10, 2);

function mdt_menu_fallback()
{
    ?>
    <ul class="menu">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a></li>
        <li><a href="<?php echo esc_url(home_url('/#du-an')); ?>">Dự án</a></li>
        <li><a href="<?php echo esc_url(home_url('/website-templates/')); ?>">Mẫu website</a></li>
        <li><a href="<?php echo esc_url(home_url('/thiet-ke-website-theo-yeu-cau/')); ?>">Thiết kế website</a></li>
        <li class="menu-item-has-children">
            <a href="<?php echo esc_url(home_url('/bang-gia/')); ?>" aria-expanded="false" aria-haspopup="true">Bảng giá</a>
            <ul class="sub-menu">
                <li><a href="<?php echo esc_url(home_url('/bang-gia/')); ?>">Bảng giá thiết kế website</a></li>
                <li><a href="<?php echo esc_url(home_url('/bang-gia-dich-vu-cham-soc/')); ?>">Bảng giá chăm sóc website</a></li>
            </ul>
        </li>
        <li><a href="<?php echo esc_url(home_url('/lien-he/')); ?>">Liên hệ</a></li>
    </ul>
    <?php
}

function mdt_footer_menu_fallback()
{
    ?>
    <ul class="menu">
        <li><a href="<?php echo esc_url(home_url('/website-templates/')); ?>">Mẫu website</a></li>
        <li><a href="<?php echo esc_url(home_url('/thiet-ke-website-theo-yeu-cau/')); ?>">Thiết kế theo yêu cầu</a></li>
        <li><a href="<?php echo esc_url(home_url('/bang-gia/')); ?>">Bảng giá</a></li>
        <li><a href="<?php echo esc_url(home_url('/bang-gia-dich-vu-cham-soc/')); ?>">Chăm sóc website</a></li>
        <li><a href="<?php echo esc_url(home_url('/ve-chung-toi/')); ?>">Giới thiệu</a></li>
        <li><a href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Tin tức</a></li>
        <li><a href="<?php echo esc_url(home_url('/lien-he/')); ?>">Liên hệ</a></li>
    </ul>
    <?php
}

function mdt_handle_lead()
{
    check_ajax_referer('mdt_contact_nonce', 'nonce');

    $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $service = isset($_POST['service']) ? sanitize_text_field(wp_unslash($_POST['service'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';
    $consent = isset($_POST['consent']) ? sanitize_text_field(wp_unslash($_POST['consent'])) : '';

    if ($name === '' || $service === '' || $consent !== '1' || ($email === '' && $phone === '')) {
        wp_send_json_error(array('message' => 'Vui lòng điền họ tên, nhu cầu, ít nhất một kênh liên hệ và đồng ý sử dụng dữ liệu.'));
    }

    $to = sanitize_email(get_option('admin_email'));
    $subject = sprintf('[Manh Dung Tech] Yêu cầu tư vấn: %s', $service);
    $body = "Họ tên: {$name}\nEmail: {$email}\nĐiện thoại: {$phone}\nNhu cầu: {$service}\n\nNội dung:\n{$message}";

    $sent = wp_mail($to, $subject, $body);
    if (!$sent) {
        wp_send_json_error(array('message' => 'Yêu cầu chưa thể gửi. Vui lòng thử lại hoặc liên hệ trực tiếp với chúng tôi.'));
    }

    wp_send_json_success(array('message' => 'Đã nhận yêu cầu. Chúng tôi sẽ phản hồi theo kênh liên hệ bạn đã cung cấp.'));
}
add_action('wp_ajax_mdt_lead', 'mdt_handle_lead');
add_action('wp_ajax_nopriv_mdt_lead', 'mdt_handle_lead');

function mdt_create_default_pages()
{
    $pages = array(
        'website-templates' => 'Mẫu website',
        'thiet-ke-website-theo-yeu-cau' => 'Thiết kế website theo yêu cầu',
        'bang-gia' => 'Bảng giá',
        'bang-gia-dich-vu-cham-soc' => 'Bảng giá dịch vụ chăm sóc',
        've-chung-toi' => 'Giới thiệu',
        'tin-tuc' => 'Tin tức',
        'lien-he' => 'Liên hệ',
        'faq' => 'Câu hỏi thường gặp',
        'chinh-sach-bao-mat' => 'Chính sách bảo mật',
        'dieu-khoan-su-dung' => 'Điều khoản sử dụng',
    );

    foreach ($pages as $slug => $title) {
        $existing = get_page_by_path($slug);
        if (!$existing) {
            wp_insert_post(array(
                'post_title' => $title,
                'post_name' => $slug,
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_content' => '',
            ));
        }
    }

    $front = get_page_by_path('home');
    if (!$front) {
        $front_id = wp_insert_post(array(
            'post_title' => 'Trang chủ',
            'post_name' => 'home',
            'post_status' => 'publish',
            'post_type' => 'page',
        ));
    } else {
        $front_id = $front->ID;
    }

    update_option('page_on_front', $front_id);
    update_option('show_on_front', 'page');
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'mdt_create_default_pages');

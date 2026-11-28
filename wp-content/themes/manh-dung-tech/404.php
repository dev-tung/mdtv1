<?php get_header(); ?>
<main id="main-content" class="section">
    <div class="container" style="min-height:420px;display:grid;place-content:center;text-align:center">
        <p class="eyebrow" style="justify-content:center">404 — Không tìm thấy trang</p>
        <h1>Trang không tồn tại hoặc đã được chuyển</h1>
        <p class="lead" style="margin:16px auto 24px">Quay về trang chủ hoặc xem danh mục dịch vụ.</p>
        <div class="hero-actions" style="justify-content:center">
            <a class="button button-primary" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="button button-outline" href="<?php echo esc_url(home_url('/website-templates/')); ?>">Xem mẫu website</a>
        </div>
    </div>
</main>
<?php get_footer(); ?>

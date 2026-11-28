<footer class="site-footer">
    <div class="container footer-main">
        <div class="footer-brand">
            <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Về trang chủ">
                <?php mdt_brand(); ?>
            </a>
            <p>Dịch vụ thiết kế website, phát triển phần mềm, chăm sóc website và tối ưu SEO theo nhu cầu thực tế.</p>
        </div>
        <div class="footer-column">
            <h3>Dịch vụ</h3>
            <?php mdt_footer_menu_fallback(); ?>
        </div>
        <div class="footer-column">
            <h3>Thông tin</h3>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/faq/')); ?>">Câu hỏi thường gặp</a></li>
                <li><a href="<?php echo esc_url(home_url('/chinh-sach-bao-mat/')); ?>">Chính sách bảo mật</a></li>
                <li><a href="<?php echo esc_url(home_url('/dieu-khoan-su-dung/')); ?>">Điều khoản sử dụng</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h3>Liên hệ</h3>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/lien-he/')); ?>">Gửi yêu cầu tư vấn</a></li>
                <li><span>Địa chỉ và hotline sẽ được cập nhật khi xác nhận</span></li>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>&copy; <?php echo esc_html(wp_date('Y')); ?> MANH DUNG TECH.</span>
        <span>Website &amp; Software Services</span>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

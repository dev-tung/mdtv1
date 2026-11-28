<?php
get_header();
$slug = get_post_field('post_name', get_queried_object_id());
$is_custom = $slug === 'thiet-ke-website-theo-yeu-cau';
$is_contact = $slug === 'lien-he';
$is_pricing = $slug === 'bang-gia';
$is_care_pricing = $slug === 'bang-gia-dich-vu-cham-soc';
?>

<main id="main-content">
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
                <span aria-hidden="true">/</span>
                <span><?php the_title(); ?></span>
            </nav>
            <h1><?php the_title(); ?></h1>
            <?php if ($is_custom): ?>
                <p class="lead">Thiết kế và phát triển website hoặc phần mềm theo mô hình kinh doanh, quy trình hoạt động và nhu cầu quản lý riêng.</p>
            <?php elseif ($is_contact): ?>
                <p class="lead">Cho chúng tôi biết nhu cầu của bạn để xác định phạm vi giải pháp phù hợp.</p>
            <?php elseif ($is_pricing): ?>
                <p class="lead">Tham khảo các gói thiết kế website trọn gói và chọn giải pháp phù hợp với quy mô, tính năng và ngân sách.</p>
            <?php elseif ($is_care_pricing): ?>
                <p class="lead">Tham khảo các gói chăm sóc website định kỳ để duy trì nội dung, bảo mật, hiệu suất và thứ hạng tìm kiếm.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php if ($is_care_pricing): ?>
        <section class="section care-pricing-section">
            <div class="container">
                <div class="pricing-toolbar">
                    <div class="section-heading">
                        <p class="eyebrow">Chăm sóc website</p>
                        <h2>Chọn thời hạn sử dụng dịch vụ</h2>
                    </div>
                </div>
                <div class="care-plan-grid">
                    <article class="care-plan-card">
                        <span class="care-discount">Tiết kiệm 5%</span>
                        <p class="pricing-tier">Gói linh hoạt</p>
                        <h3>3 tháng</h3>
                        <p>Phù hợp để thử nghiệm dịch vụ và duy trì website theo lịch trình ngắn hạn.</p>
                        <ul class="pricing-features">
                            <li>Tối ưu nội dung SEO</li>
                            <li>Cập nhật website định kỳ</li>
                            <li>Báo cáo hiệu quả</li>
                            <li>Sao lưu dữ liệu</li>
                        </ul>
                        <a class="button button-outline pricing-button" href="<?php echo esc_url(home_url('/lien-he/?service=care-3-month')); ?>">Đăng ký tư vấn</a>
                    </article>
                    <article class="care-plan-card care-plan-featured">
                        <span class="care-discount">Tiết kiệm 10%</span>
                        <p class="pricing-tier">Gói phổ biến</p>
                        <h3>6 tháng</h3>
                        <p>Duy trì đều đặn để website luôn mới, an toàn và hiệu quả với chi phí cân đối.</p>
                        <ul class="pricing-features">
                            <li>Tất cả nội dung gói 3 tháng</li>
                            <li>Tối ưu kỹ thuật định kỳ</li>
                            <li>Đăng bài và cập nhật hình ảnh</li>
                            <li>Hỗ trợ xử lý nội dung nhanh</li>
                        </ul>
                        <a class="button button-primary pricing-button" href="<?php echo esc_url(home_url('/lien-he/?service=care-6-month')); ?>">Đăng ký tư vấn</a>
                    </article>
                    <article class="care-plan-card">
                        <span class="care-discount">Tiết kiệm 15%</span>
                        <p class="pricing-tier">Gói tối ưu</p>
                        <h3>12 tháng</h3>
                        <p>Lựa chọn dài hạn cho doanh nghiệp cần vận hành và phát triển website ổn định.</p>
                        <ul class="pricing-features">
                            <li>Tất cả nội dung gói 6 tháng</li>
                            <li>Theo dõi SEO và hiệu suất</li>
                            <li>Ưu tiên hỗ trợ yêu cầu</li>
                            <li>Báo cáo tổng hợp dài hạn</li>
                        </ul>
                        <a class="button button-primary pricing-button" href="<?php echo esc_url(home_url('/lien-he/?service=care-12-month')); ?>">Đăng ký tư vấn</a>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section-muted">
            <div class="container">
                <div class="section-heading center">
                    <p class="eyebrow">Chi tiết dịch vụ</p>
                    <h2>Bảng chi phí chăm sóc website</h2>
                </div>
                <div class="pricing-table-wrap">
                    <table class="pricing-table care-table">
                        <thead><tr><th>Dịch vụ</th><th>Tần suất</th><th>Đơn vị áp dụng</th><th>Chi phí tham khảo</th></tr></thead>
                        <tbody>
                            <tr><td>Viết bài content chuẩn SEO, tối thiểu 1200 chữ</td><td>1 tháng</td><td>Bài viết</td><td>250.000đ/bài; 220.000đ/bài từ 20 bài</td></tr>
                            <tr><td>Sửa bài có sẵn chuẩn SEO và upload hình ảnh</td><td>1 tháng</td><td>12 bài</td><td>2.100.000đ</td></tr>
                            <tr><td>Tăng tốc website theo Google PageSpeed</td><td>1 lần</td><td>1 website</td><td>3.000.000đ</td></tr>
                            <tr><td>Phân tích chỉ số và công cụ đo chuyển đổi</td><td>1 lần</td><td>1 website</td><td>Báo giá theo phạm vi</td></tr>
                            <tr><td>Khai báo Google Search Console và Analytics</td><td>1 lần</td><td>1 website</td><td>Liên hệ tư vấn</td></tr>
                            <tr><td>Hỗ trợ index nhanh và tối ưu thẻ SEO</td><td>1 lần</td><td>60 link</td><td>Liên hệ tư vấn</td></tr>
                            <tr><td>Xây dựng 30 liên kết nội bộ</td><td>1 lần</td><td>30 link</td><td>Liên hệ tư vấn</td></tr>
                            <tr><td>Đăng bài viết lên fanpage</td><td>1 lần</td><td>12 bài</td><td>100.000đ/bài</td></tr>
                            <tr><td>Tăng like cho fanpage</td><td>1 lần</td><td>1.000 like</td><td>400.000đ</td></tr>
                            <tr><td>Upload hình ảnh sản phẩm</td><td>1 lần</td><td>1 sản phẩm</td><td>8.000đ</td></tr>
                            <tr><td>Upload video lên website và YouTube</td><td>1 lần</td><td>1 video</td><td>100.000đ</td></tr>
                            <tr><td>Cập nhật thông tin và chương trình khuyến mãi</td><td>1 lần</td><td>1 nội dung</td><td>30.000đ</td></tr>
                            <tr><td>Thiết kế banner</td><td>1 lần</td><td>1 banner</td><td>300.000đ</td></tr>
                            <tr><td>Sao lưu dữ liệu định kỳ</td><td>Hàng tuần</td><td>1 lần</td><td>75.000đ/lần</td></tr>
                            <tr><td>Lập báo cáo vận hành hàng tuần</td><td>Hàng tuần</td><td>1 báo cáo</td><td>25.000đ/báo cáo</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="section"><div class="container pricing-cta">
            <div><p class="eyebrow">Tư vấn gói phù hợp</p><h2>Cần chăm sóc website theo phạm vi riêng?</h2></div>
            <a class="button button-accent" href="<?php echo esc_url(home_url('/lien-he/?service=website-care')); ?>">Yêu cầu tư vấn</a>
        </div></section>
    <?php endif; ?>

    <?php if ($is_pricing): ?>
        <section class="section pricing-section">
            <div class="container">
                <div class="pricing-toolbar">
                    <div class="section-heading">
                        <p class="eyebrow">Chi phí trọn gói</p>
                        <h2>Chọn gói website phù hợp</h2>
                    </div>
                    <div class="pricing-switch" role="group" aria-label="Chọn thời hạn thanh toán">
                        <button type="button" class="pricing-switch-button active" data-period="1" aria-pressed="true">1 năm</button>
                        <button type="button" class="pricing-switch-button" data-period="3" aria-pressed="false">3 năm <span>Tiết kiệm</span></button>
                    </div>
                </div>
                <div class="pricing-grid">
                    <article class="pricing-card">
                        <p class="pricing-tier">Gói Khởi đầu</p><h3>1 GB</h3>
                        <p class="pricing-description">Phù hợp với website giới thiệu cá nhân hoặc doanh nghiệp nhỏ.</p>
                        <div class="pricing-setup">Chi phí khởi tạo <strong>1.000.000đ</strong></div>
                        <div class="pricing-price"><strong data-one="199.000" data-three="129.000">199.000đ</strong><span>/ tháng</span></div>
                        <ul class="pricing-features"><li>Dung lượng 1 GB</li><li>Mẫu giao diện có sẵn</li><li>Tiếng Việt</li><li>Tương thích desktop và mobile</li><li>Quản lý bài viết cơ bản</li></ul>
                        <a class="button button-outline pricing-button" href="<?php echo esc_url(home_url('/lien-he/?service=khoi-dau')); ?>">Đăng ký tư vấn</a>
                    </article>
                    <article class="pricing-card">
                        <p class="pricing-tier">Gói Linh hoạt</p><h3>2 GB</h3>
                        <p class="pricing-description">Cho doanh nghiệp cần tùy chỉnh giao diện và nội dung chuyên nghiệp.</p>
                        <div class="pricing-setup">Chi phí khởi tạo <strong>1.500.000đ</strong></div>
                        <div class="pricing-price"><strong data-one="299.000" data-three="194.000">299.000đ</strong><span>/ tháng</span></div>
                        <ul class="pricing-features"><li>Dung lượng 2 GB</li><li>Tùy chỉnh mẫu cơ bản</li><li>Tiếng Việt và Tiếng Anh</li><li>2 banner thiết kế</li><li>15–20 bài viết nhập liệu</li></ul>
                        <a class="button button-primary pricing-button" href="<?php echo esc_url(home_url('/lien-he/?service=linh-hoat')); ?>">Đăng ký tư vấn</a>
                    </article>
                    <article class="pricing-card">
                        <p class="pricing-tier">Gói Chuyên nghiệp</p><h3>6 GB</h3>
                        <p class="pricing-description">Tối ưu cho thương hiệu cần tốc độ, SEO và nhiều ngôn ngữ.</p>
                        <div class="pricing-setup">Chi phí khởi tạo <strong>2.000.000đ</strong></div>
                        <div class="pricing-price"><strong data-one="499.000" data-three="324.000">499.000đ</strong><span>/ tháng</span></div>
                        <ul class="pricing-features"><li>Dung lượng 6 GB</li><li>Tối ưu bố cục và màu sắc</li><li>Đến 3 ngôn ngữ</li><li>4 banner và 25–30 bài viết</li><li>SEO, mobile và bảo mật cơ bản</li></ul>
                        <a class="button button-primary pricing-button" href="<?php echo esc_url(home_url('/lien-he/?service=chuyen-nghiep')); ?>">Đăng ký tư vấn</a>
                    </article>
                </div>
            </div>
        </section>
        <section class="section section-muted">
            <div class="container">
                <div class="section-heading center"><p class="eyebrow">So sánh tính năng</p><h2>Những khác biệt quan trọng giữa các gói</h2></div>
                <div class="pricing-table-wrap">
                    <table class="pricing-table"><thead><tr><th>Tính năng</th><th>Khởi đầu</th><th>Linh hoạt</th><th>Chuyên nghiệp</th></tr></thead>
                    <tbody>
                        <tr><td>Dung lượng lưu trữ</td><td>1 GB</td><td>2 GB</td><td>6 GB</td></tr>
                        <tr><td>Ngôn ngữ</td><td>Tiếng Việt</td><td>2 ngôn ngữ</td><td>3 ngôn ngữ</td></tr>
                        <tr><td>Tùy chỉnh giao diện</td><td>Cơ bản</td><td>Có</td><td>Nâng cao</td></tr>
                        <tr><td>Thiết kế banner</td><td>—</td><td>2 banner</td><td>4 banner</td></tr>
                        <tr><td>Nhập liệu ban đầu</td><td>Trao đổi</td><td>15–20 bài</td><td>25–30 bài</td></tr>
                        <tr><td>Tối ưu SEO cơ bản</td><td>Có</td><td>Có</td><td>Có</td></tr>
                        <tr><td>Tương thích mobile</td><td>Có</td><td>Có</td><td>Có</td></tr>
                    </tbody></table>
                </div>
            </div>
        </section>
        <section class="section"><div class="container pricing-cta">
            <div><p class="eyebrow">Cần giải pháp riêng?</p><h2>Thiết kế website theo đúng quy trình kinh doanh</h2></div>
            <a class="button button-accent" href="<?php echo esc_url(home_url('/thiet-ke-website-theo-yeu-cau/')); ?>">Xem giải pháp tùy chỉnh</a>
        </div></section>
        <script>
        document.querySelectorAll('.pricing-switch-button').forEach(function(button) {
            button.addEventListener('click', function() {
                var period = button.dataset.period;
                document.querySelectorAll('.pricing-switch-button').forEach(function(item) {
                    var active = item === button;
                    item.classList.toggle('active', active);
                    item.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                document.querySelectorAll('.pricing-price strong').forEach(function(price) {
                    price.textContent = (period === '3' ? price.dataset.three : price.dataset.one) + 'đ';
                });
            });
        });
        </script>
    <?php endif; ?>

    <?php if ($is_custom): ?>
        <section class="section">
            <div class="container split-layout">
                <div>
                    <p class="eyebrow">Custom Website</p>
                    <h2>Giao diện và chức năng được xây dựng đúng quy trình</h2>
                    <p class="lead" style="margin-top:16px">Website theo yêu cầu phù hợp cho doanh nghiệp cần nhiều chi nhánh, quản lý riêng, thương mại điện tử, đặt lịch và đặt chỗ.</p>
                </div>
                <div class="service-panel">
                    <h3>Loại website triển khai</h3>
                    <ul>
                        <li>Corporate Website — đa công ty, nhiều chi nhánh</li>
                        <li>E-commerce — nhiều nhà bán, đơn hàng, giao hàng, thanh toán</li>
                        <li>Booking — sân thể thao, khách sạn, lịch khám</li>
                    </ul>
                </div>
            </div>
        </section>
        <section class="section section-muted">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Custom Software</p>
                    <h2>Phần mềm theo yêu cầu và quy trình quản lý</h2>
                </div>
                <div class="service-grid">
                    <article class="service-card"><div class="service-icon">01</div><h3>Web Application</h3><p>Quản lý bán hàng, kho hàng, nhân sự và quy trình vận hành.</p></article>
                    <article class="service-card"><div class="service-icon">02</div><h3>CRM System</h3><p>Thông tin khách hàng, lịch sử mua hàng, chăm sóc và cơ hội bán hàng.</p></article>
                    <article class="service-card"><div class="service-icon">03</div><h3>ERP System</h3><p>Tài chính, nhân sự, kho, bán hàng và mua hàng trong một hệ thống tổng thể.</p></article>
                    <article class="service-card"><div class="service-icon">04</div><h3>Membership System</h3><p>Quản lý thành viên phòng gym, câu lạc bộ thể thao và trung tâm đào tạo.</p></article>
                    <article class="service-card"><div class="service-icon">05</div><h3>Third-party Integration</h3><p>Kết nối cổng thanh toán, đơn vị vận chuyển và phần mềm kế toán.</p></article>
                    <article class="service-card"><div class="service-icon">06</div><h3>Website Care</h3><p>Cập nhật, bảo trì, nâng cấp, bảo mật, sao lưu và tối ưu hiệu suất.</p></article>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($slug === 'website-templates'): ?>
        <section class="section">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Mẫu website</p>
                    <h2>Danh mục mẫu theo lĩnh vực</h2>
                    <p class="lead">Chọn loại hình phù hợp để tìm layout, tính năng và hướng tùy chỉnh.</p>
                </div>
                <div class="category-grid">
                    <article class="category-card"><div class="card-icon">01</div><h3>Business Website</h3><p>Công ty, xây dựng, nội thất, du lịch.</p><a class="card-link" href="#lien-he">Yêu cầu tư vấn</a></article>
                    <article class="category-card"><div class="card-icon">02</div><h3>E-commerce Website</h3><p>Bán quần áo, giày, thể thao, mỹ phẩm.</p><a class="card-link" href="#lien-he">Yêu cầu tư vấn</a></article>
                    <article class="category-card"><div class="card-icon">03</div><h3>Personal / Portfolio</h3><p>Hồ sơ cá nhân và portfolio chuyên gia.</p><a class="card-link" href="#lien-he">Yêu cầu tư vấn</a></article>
                    <article class="category-card"><div class="card-icon">04</div><h3>News &amp; Magazine</h3><p>Tin tức thể thao, tạp chí, tin doanh nghiệp.</p><a class="card-link" href="#lien-he">Yêu cầu tư vấn</a></article>
                    <article class="category-card"><div class="card-icon">05</div><h3>Landing Page</h3><p>Khóa học, quảng cáo sản phẩm và đăng ký tư vấn.</p><a class="card-link" href="#lien-he">Yêu cầu tư vấn</a></article>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($is_contact): ?>
        <section class="section">
            <div class="container contact-grid">
                <form class="lead-form" id="lead-form" novalidate>
                    <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('mdt_contact_nonce')); ?>">
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="lead-name">Họ tên <span aria-hidden="true">*</span></label>
                            <input id="lead-name" name="name" type="text" autocomplete="name" required>
                            <span class="error-text" data-error-for="name"></span>
                        </div>
                        <div class="form-field">
                            <label for="lead-email">Email</label>
                            <input id="lead-email" name="email" type="email" autocomplete="email">
                            <span class="error-text" data-error-for="email"></span>
                        </div>
                        <div class="form-field">
                            <label for="lead-phone">Số điện thoại</label>
                            <input id="lead-phone" name="phone" type="tel" autocomplete="tel">
                            <span class="error-text" data-error-for="phone"></span>
                        </div>
                        <div class="form-field">
                            <label for="lead-service">Nhu cầu <span aria-hidden="true">*</span></label>
                            <select id="lead-service" name="service" required>
                                <option value="">Chọn dịch vụ</option>
                                <option>Template Website</option>
                                <option>Custom Website</option>
                                <option>Custom Software</option>
                                <option>Website Care</option>
                                <option>SEO Services</option>
                                <option>Tích hợp dịch vụ bên thứ ba</option>
                            </select>
                            <span class="error-text" data-error-for="service"></span>
                        </div>
                        <div class="form-field form-field-full">
                            <label for="lead-message">Mô tả yêu cầu</label>
                            <textarea id="lead-message" name="message" placeholder="Mục tiêu, lĩnh vực, tính năng hoặc thắc mắc cần tư vấn"></textarea>
                        </div>
                        <div class="form-field-full">
                            <label class="consent-label">
                                <input type="checkbox" name="consent" value="1" required>
                                <span>Tôi đồng ý để MANH DUNG TECH sử dụng thông tin đã cung cấp để liên hệ và tư vấn về yêu cầu này.</span>
                            </label>
                            <span class="error-text" data-error-for="consent"></span>
                        </div>
                    </div>
                    <button class="button button-primary" type="submit">Gửi yêu cầu tư vấn</button>
                    <div class="form-status" role="status" aria-live="polite"></div>
                </form>
                <aside class="contact-sidebar">
                    <p class="eyebrow">Thông tin liên hệ chính thức</p>
                    <h2>Tòa S1.12 – Vinhomes Ocean Park 1</h2>
                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <span class="contact-info-label">Địa chỉ</span>
                            <address>Tòa S1.12, Khu đô thị Vinhomes Ocean Park 1, xã Đa Tốn, huyện Gia Lâm, thành phố Hà Nội, Việt Nam</address>
                            <button class="text-action copy-action" type="button" data-copy="Tòa S1.12, Khu đô thị Vinhomes Ocean Park 1, xã Đa Tốn, huyện Gia Lâm, thành phố Hà Nội, Việt Nam">
                                Sao chép địa chỉ
                            </button>
                        </div>
                        <div class="contact-info-item">
                            <span class="contact-info-label">Điện thoại</span>
                            <a class="contact-phone" href="tel:0966628838">0966 628 838</a>
                            <button class="text-action copy-action" type="button" data-copy="0966628838">
                                Sao chép số điện thoại
                            </button>
                        </div>
                    </div>
                    <div class="contact-actions">
                        <a class="button button-primary" href="tel:0966628838">Gọi ngay</a>
                        <a class="button button-outline" href="https://www.google.com/maps/search/?api=1&amp;query=T%C3%B2a%20S1.12%20Vinhomes%20Ocean%20Park%201%20Gia%20L%C3%A2m%20H%C3%A0%20N%E1%BB%99i" target="_blank" rel="noopener noreferrer">Chỉ đường</a>
                    </div>
                    <div class="contact-map">
                        <iframe
                            title="Bản đồ Tòa S1.12 – Vinhomes Ocean Park 1"
                            src="https://www.google.com/maps?q=T%C3%B2a%20S1.12%20Vinhomes%20Ocean%20Park%201%20Gia%20L%C3%A2m%20H%C3%A0%20N%E1%BB%99i&amp;output=embed"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen>
                        </iframe>
                    </div>
                    <p class="copy-status" role="status" aria-live="polite"></p>
                </aside>
            </div>
        </section>
    <?php elseif ($slug !== 'thiet-ke-website-theo-yeu-cau' && $slug !== 'website-templates' && $slug !== 'bang-gia' && $slug !== 'bang-gia-dich-vu-cham-soc'): ?>
        <section class="section">
            <div class="container content-layout">
                <article class="page-content">
                    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                        <?php the_content(); ?>
                    <?php endwhile; endif; ?>
                    <?php if (!trim((string) get_the_content())): ?>
                        <p>Nội dung trang đang được cập nhật. Vui lòng liên hệ để nhận thông tin chi tiết.</p>
                        <a class="button button-primary" href="<?php echo esc_url(home_url('/lien-he/')); ?>" style="margin-top:24px">Liên hệ tư vấn</a>
                    <?php endif; ?>
                </article>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($is_custom): ?>
        <section class="section">
            <div class="container">
                <div class="section-heading center">
                    <p class="eyebrow">Yêu cầu báo giá</p>
                    <h2>Mô tả nhu cầu để chúng tôi đề xuất phạm vi phù hợp</h2>
                </div>
                <div class="contact-grid custom-lead-grid">
                    <?php include get_template_directory() . '/template-parts/lead-form.php'; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php get_footer(); ?>

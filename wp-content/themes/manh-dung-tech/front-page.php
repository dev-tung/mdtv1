<?php get_header(); ?>

<main id="main-content">
    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-copy">
                <p class="eyebrow">Website &amp; Software Services</p>
                <h1>Website chuyên nghiệp.<br>Phần mềm đúng nhu cầu.</h1>
                <p class="lead">MANH DUNG TECH đồng hành cùng doanh nghiệp bằng giải pháp website, ứng dụng phần mềm, bảo trì và SEO được thiết kế cho mục tiêu kinh doanh thực tế.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="<?php echo esc_url(home_url('/website-templates/')); ?>">Khám phá mẫu website</a>
                    <a class="button button-outline" href="<?php echo esc_url(home_url('/lien-he/')); ?>">Tư vấn website</a>
                </div>
                <div class="hero-proof">
                    <span>Tư vấn theo nhu cầu</span>
                    <span>Triển khai rõ phạm vi</span>
                    <span>Chú trọng hiệu suất</span>
                </div>
            </div>
            <div class="hero-visual" aria-hidden="true">
                <div class="browser-frame">
                    <div class="mock-header"><div class="mock-logo"></div><div class="mock-nav"></div></div>
                    <div class="mock-hero"><h3>Giải pháp số cho doanh nghiệp</h3><p></p></div>
                    <div class="mock-grid"><div class="mock-card"></div><div class="mock-card"></div><div class="mock-card"></div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section project-showcase" id="du-an">
        <div class="container">
            <div class="section-heading center">
                <p class="eyebrow">Dự án tiêu biểu</p>
                <h2>Một số dự án đã thực hiện</h2>
                <p class="lead">Khám phá các website thuộc nhiều lĩnh vực, từ giáo dục và ô tô đến du lịch, trang trí sự kiện và thể thao.</p>
            </div>
            <div class="project-slider">
                <div class="project-grid" id="project-track" role="region" aria-label="Danh sách dự án tiêu biểu" tabindex="0">
                    <article class="project-card">
                        <span class="project-type">Giáo dục</span>
                        <h3>British University Vietnam</h3>
                        <p>Website trường đại học giới thiệu chương trình đào tạo, thông tin tuyển sinh và các hoạt động của BUV.</p>
                        <a class="card-link" href="<?php echo esc_url('https://buv.edu.vn/vi'); ?>" target="_blank" rel="noopener noreferrer">Truy cập website</a>
                    </article>
                    <article class="project-card">
                        <span class="project-type">Ô tô</span>
                        <h3>VinFast</h3>
                        <p>Website thương hiệu ô tô, cung cấp thông tin về các dòng xe và sản phẩm của VinFast.</p>
                        <a class="card-link" href="<?php echo esc_url('https://vinfastauto.com/'); ?>" target="_blank" rel="noopener noreferrer">Truy cập website</a>
                    </article>
                    <article class="project-card">
                        <span class="project-type">Du lịch</span>
                        <h3>Victory Era Travel</h3>
                        <p>Website du lịch giới thiệu các điểm đến và nội dung khám phá những vùng miền tại Việt Nam.</p>
                        <a class="card-link" href="<?php echo esc_url('https://victoryeratravel.com/'); ?>" target="_blank" rel="noopener noreferrer">Truy cập website</a>
                    </article>
                    <article class="project-card">
                        <span class="project-type">Trang trí sự kiện</span>
                        <h3>EMSUNDECOR</h3>
                        <p>Website giới thiệu các mẫu trang trí sinh nhật và sản phẩm decor cho những dịp đặc biệt.</p>
                        <a class="card-link" href="<?php echo esc_url('https://emsundecor.com/'); ?>" target="_blank" rel="noopener noreferrer">Truy cập website</a>
                    </article>
                    <article class="project-card">
                        <span class="project-type">Thể thao</span>
                        <h3>Manh Dung Badminton Shop</h3>
                        <p>Cửa hàng trực tuyến chuyên vợt, giày, túi và phụ kiện cầu lông từ các thương hiệu Yonex, Victor và Li-Ning.</p>
                        <a class="card-link" href="<?php echo esc_url('https://manhdungsports.com/'); ?>" target="_blank" rel="noopener noreferrer">Truy cập website</a>
                    </article>
                </div>
                <div class="project-slider-controls" role="group" aria-label="Điều khiển dự án">
                    <button class="project-slider-arrow" type="button" data-project-direction="prev" aria-label="Dự án trước" aria-controls="project-track" disabled><span aria-hidden="true">←</span></button>
                    <button class="project-slider-arrow project-slider-toggle" type="button" data-project-toggle aria-label="Tạm dừng tự động chuyển dự án" aria-controls="project-track" aria-pressed="false"><span aria-hidden="true">Ⅱ</span></button>
                    <button class="project-slider-arrow" type="button" data-project-direction="next" aria-label="Dự án tiếp theo" aria-controls="project-track"><span aria-hidden="true">→</span></button>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="danh-muc">
        <div class="container">
            <div class="section-heading center">
                <p class="eyebrow">Danh mục mẫu</p>
                <h2>Chọn website phù hợp với mô hình kinh doanh</h2>
            </div>
            <div class="category-grid">
                <article class="category-card">
                    <div class="card-icon" aria-hidden="true">01</div>
                    <h3>Business Website</h3>
                    <p>Website giới thiệu công ty, xây dựng, nội thất, du lịch và thương hiệu.</p>
                    <a class="card-link" href="<?php echo esc_url(home_url('/website-templates/?category=business')); ?>">Xem mẫu doanh nghiệp</a>
                </article>
                <article class="category-card">
                    <div class="card-icon" aria-hidden="true">02</div>
                    <h3>E-commerce Website</h3>
                    <p>Mẫu website bán quần áo, giày dép, thiết bị thể thao, mỹ phẩm và nhiều ngành hàng.</p>
                    <a class="card-link" href="<?php echo esc_url(home_url('/website-templates/?category=ecommerce')); ?>">Xem mẫu thương mại</a>
                </article>
                <article class="category-card">
                    <div class="card-icon" aria-hidden="true">03</div>
                    <h3>Personal / Portfolio</h3>
                    <p>Trang cá nhân, hồ sơ năng lực và portfolio lập trình viên hoặc chuyên gia.</p>
                    <a class="card-link" href="<?php echo esc_url(home_url('/website-templates/?category=portfolio')); ?>">Xem mẫu cá nhân</a>
                </article>
                <article class="category-card">
                    <div class="card-icon" aria-hidden="true">04</div>
                    <h3>News &amp; Magazine</h3>
                    <p>Website tin tức thể thao, tạp chí và nội dung doanh nghiệp có hệ thống bài viết.</p>
                    <a class="card-link" href="<?php echo esc_url(home_url('/website-templates/?category=news')); ?>">Xem mẫu tin tức</a>
                </article>
                <article class="category-card">
                    <div class="card-icon" aria-hidden="true">05</div>
                    <h3>Landing Page</h3>
                    <p>Trang giới thiệu khóa học, quảng cáo sản phẩm và thu thập đăng ký tư vấn.</p>
                    <a class="card-link" href="<?php echo esc_url(home_url('/website-templates/?category=landing')); ?>">Xem landing page</a>
                </article>
                <article class="category-card">
                    <div class="card-icon" aria-hidden="true">+</div>
                    <h3>Thiết kế riêng</h3>
                    <p>Giao diện và chức năng được xây dựng theo quy trình, dữ liệu và mục tiêu của bạn.</p>
                    <a class="card-link" href="<?php echo esc_url(home_url('/thiet-ke-website-theo-yeu-cau/')); ?>">Tìm hiểu giải pháp riêng</a>
                </article>
            </div>
        </div>
    </section>

    <section class="section section-muted" id="dich-vu">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Dịch vụ trọn chiều</p>
                <h2>Giải pháp phù hợp cho từng giai đoạn phát triển</h2>
                <p class="lead">Từ website theo mẫu đến hệ thống quản lý, MANH DUNG TECH phân tách rõ phạm vi để dễ lựa chọn và đánh giá.</p>
            </div>
            <div class="service-grid">
                <article class="service-card">
                    <div class="service-icon" aria-hidden="true">01</div>
                    <h3>Template-based Website</h3>
                    <p>Lựa chọn giao diện có sẵn và tùy chỉnh theo lĩnh vực kinh doanh.</p>
                    <ul>
                        <li>Business, E-commerce, Personal</li>
                        <li>News &amp; Magazine, Landing Page</li>
                    </ul>
                </article>
                <article class="service-card">
                    <div class="service-icon" aria-hidden="true">02</div>
                    <h3>Custom Website</h3>
                    <p>Thiết kế và xây dựng chức năng riêng theo mô hình vận hành.</p>
                    <ul>
                        <li>Corporate Website</li>
                        <li>E-commerce &amp; Booking System</li>
                    </ul>
                </article>
                <article class="service-card">
                    <div class="service-icon" aria-hidden="true">03</div>
                    <h3>Custom Software</h3>
                    <p>Phần mềm web phục vụ quản lý và tự động hóa quy trình.</p>
                    <ul>
                        <li>Web App, CRM, ERP</li>
                        <li>Membership System</li>
                    </ul>
                </article>
                <article class="service-card">
                    <div class="service-icon" aria-hidden="true">04</div>
                    <h3>Website Care</h3>
                    <p>Duy trì hoạt động ổn định và cải thiện website trong quá trình sử dụng.</p>
                    <ul>
                        <li>Cập nhật, bảo trì, nâng cấp</li>
                        <li>Bảo mật, sao lưu, tối ưu tốc độ</li>
                    </ul>
                </article>
                <article class="service-card">
                    <div class="service-icon" aria-hidden="true">05</div>
                    <h3>SEO Services</h3>
                    <p>Tối ưu khả năng xuất hiện trên Google và tiếp cận khách hàng tiềm năng.</p>
                    <ul>
                        <li>SEO kỹ thuật, On-page, Content</li>
                        <li>Local, E-commerce, báo cáo SEO</li>
                    </ul>
                </article>
                <article class="service-card">
                    <div class="service-icon" aria-hidden="true">+</div>
                    <h3>Tư vấn tích hợp</h3>
                    <p>Kết nối thanh toán, vận chuyển, kế toán và dịch vụ bên thứ ba.</p>
                    <ul>
                        <li>Đánh giá nhu cầu tích hợp</li>
                        <li>Thử nghiệm luồng dữ liệu</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <section class="section" id="ly-do">
        <div class="container split-layout">
            <div>
                <p class="eyebrow">Giải pháp website riêng</p>
                <h2>Xây dựng theo quy trình vận hành của doanh nghiệp</h2>
                <p class="lead" style="margin-top:16px">Corporate, thương mại điện tử, đặt lịch và các nền tảng quản lý có thể được thiết kế theo đặc thù ngành nghề.</p>
                <ul class="feature-list">
                    <li>Phân tích yêu cầu</li>
                    <li>Thiết kế giao diện</li>
                    <li>Phát triển chức năng</li>
                    <li>Kiểm thử và bàn giao</li>
                </ul>
                <div class="hero-actions">
                    <a class="button button-primary" href="<?php echo esc_url(home_url('/thiet-ke-website-theo-yeu-cau/')); ?>">Tìm hiểu dịch vụ riêng</a>
                    <a class="button button-outline" href="<?php echo esc_url(home_url('/lien-he/')); ?>">Gửi yêu cầu</a>
                </div>
            </div>
            <aside class="service-panel" aria-label="Phạm vi phát triển phần mềm">
                <h3>Custom Software Development</h3>
                <p>Phân tích, thiết kế và lập trình phần mềm riêng phục vụ quản lý và tự động hóa hoạt động kinh doanh.</p>
                <ul>
                    <li>Web Application — quản lý bán hàng, kho, nhân sự</li>
                    <li>CRM — khách hàng, lịch sử mua hàng, cơ hội bán hàng</li>
                    <li>ERP — tài chính, nhân sự, kho, bán hàng, mua hàng</li>
                    <li>Membership — thành viên gym, câu lạc bộ, đào tạo</li>
                </ul>
            </aside>
        </div>
    </section>

    <section class="section section-muted" id="quy-trinh">
        <div class="container">
            <div class="section-heading center">
                <p class="eyebrow">Quy trình làm việc</p>
                <h2>Từ nhu cầu đến giải pháp được bàn giao</h2>
            </div>
            <div class="process-grid">
                <article class="process-card">
                    <div class="process-number">01</div>
                    <h3>Tìm hiểu</h3>
                    <p>Trao đổi mục tiêu, đối tượng khách hàng, nội dung và các chức năng cần thiết.</p>
                </article>
                <article class="process-card">
                    <div class="process-number">02</div>
                    <h3>Thiết kế &amp; đề xuất</h3>
                    <p>Đề xuất cấu trúc, giao diện và phạm vi triển khai phù hợp với yêu cầu.</p>
                </article>
                <article class="process-card">
                    <div class="process-number">03</div>
                    <h3>Triển khai</h3>
                    <p>Thiết kế, phát triển, nhập dữ liệu và kiểm thử theo từng hạng mục đã thống nhất.</p>
                </article>
                <article class="process-card">
                    <div class="process-number">04</div>
                    <h3>Kiểm tra</h3>
                    <p>Rà soát giao diện, chức năng, thiết bị, dữ liệu và luồng liên hệ trước bàn giao.</p>
                </article>
                <article class="process-card">
                    <div class="process-number">05</div>
                    <h3>Bàn giao</h3>
                    <p>Hướng dẫn sử dụng và thống nhất tài liệu, quyền quản lý hoặc bảo trì nếu có.</p>
                </article>
                <article class="process-card">
                    <div class="process-number">06</div>
                    <h3>Hỗ trợ</h3>
                    <p>Chăm sóc, cập nhật và nâng cấp website theo nhu cầu và chính sách đã xác nhận.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section" id="faq">
        <div class="container faq-grid">
            <div class="section-heading">
                <p class="eyebrow">Câu hỏi thường gặp</p>
                <h2>Thông tin trước khi bắt đầu</h2>
            </div>
            <div class="accordion">
                <div class="accordion-item">
                    <button class="accordion-trigger" type="button" aria-expanded="true">MANH DUNG TECH có thể hỗ trợ loại website nào?</button>
                    <div class="accordion-panel open">Chúng tôi hỗ trợ website theo mẫu, website doanh nghiệp, thương mại điện tử, đặt lịch, landing page, tin tức, portfolio và hệ thống phần mềm theo yêu cầu.</div>
                </div>
                <div class="accordion-item">
                    <button class="accordion-trigger" type="button" aria-expanded="false">Chi phí và thời gian được xác định khi nào?</button>
                    <div class="accordion-panel">Chi phí và thời gian phụ thuộc phạm vi công việc. Chúng tôi sẽ xác nhận yêu cầu, nội dung, chức năng và hạng mục bàn giao trước khi báo giá.</div>
                </div>
                <div class="accordion-item">
                    <button class="accordion-trigger" type="button" aria-expanded="false">Tôi có thể yêu cầu thay đổi giao diện và chức năng không?</button>
                    <div class="accordion-panel">Có. Với mẫu website, phạm vi tùy chỉnh có thể được đề xuất theo nhu cầu. Với website hoặc phần mềm riêng, giao diện và chức năng được thiết kế theo yêu cầu đã thống nhất.</div>
                </div>
                <div class="accordion-item">
                    <button class="accordion-trigger" type="button" aria-expanded="false">Website sau bàn giao có được bảo trì không?</button>
                    <div class="accordion-panel">Có thể đăng ký Website Care để được cập nhật nội dung, bảo trì, nâng cấp, sao lưu, tối ưu hiệu suất và hỗ trợ tích hợp dịch vụ bên thứ ba.</div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container cta-inner">
            <div>
                <h2>Bắt đầu với nhu cầu website hoặc phần mềm của bạn</h2>
                <p>Chia sẻ mục tiêu, lĩnh vực kinh doanh và các chức năng mong muốn để nhận định hướng phù hợp.</p>
            </div>
            <a class="button button-accent" href="<?php echo esc_url(home_url('/lien-he/')); ?>">Yêu cầu tư vấn</a>
        </div>
    </section>
</main>

<?php get_footer(); ?>

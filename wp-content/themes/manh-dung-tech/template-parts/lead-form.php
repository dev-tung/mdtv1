<form class="lead-form" id="lead-form" novalidate>
    <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('mdt_contact_nonce')); ?>">
    <div class="form-grid">
        <div class="form-field">
            <label for="lead-name">Họ tên *</label>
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
            <label for="lead-service">Nhu cầu *</label>
            <select id="lead-service" name="service" required>
                <option value="">Chọn dịch vụ</option>
                <option>Custom Website</option>
                <option>Custom Software — Web App</option>
                <option>Custom Software — CRM</option>
                <option>Custom Software — ERP</option>
                <option>Custom Software — Membership</option>
            </select>
            <span class="error-text" data-error-for="service"></span>
        </div>
        <div class="form-field form-field-full">
            <label for="lead-message">Mô tả yêu cầu</label>
            <textarea id="lead-message" name="message" placeholder="Quy mô, quy trình, dữ liệu và chức năng cần triển khai"></textarea>
        </div>
        <div class="form-field-full">
            <label class="consent-label">
                <input type="checkbox" name="consent" value="1" required>
                <span>Tôi đồng ý để MANH DUNG TECH sử dụng thông tin đã cung cấp để tư vấn yêu cầu này.</span>
            </label>
            <span class="error-text" data-error-for="consent"></span>
        </div>
    </div>
    <button class="button button-primary" type="submit">Gửi yêu cầu tư vấn</button>
    <div class="form-status" role="status" aria-live="polite"></div>
</form>

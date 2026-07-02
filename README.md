# HueCarTour - Website Dịch Vụ Xe Du Lịch & Auto Spa Cao Cấp

Chào mừng bạn đến với dự án **HueCarTour**, website giới thiệu dịch vụ thuê xe du lịch chuyên nghiệp tại khu vực Huế, Đà Nẵng, Hội An, Quảng Trị, kết hợp dịch vụ chăm sóc xe hơi cao cấp **Tiến Quốc Auto Spa**.

Website được thiết kế theo triết lý **Mobile-First**, giao diện sáng sủa, cao cấp (Bright White & Premium), tối ưu hóa SEO tối đa và tích hợp nhiều ngôn ngữ, tiền tệ.

---

## 🚀 Công Nghệ Sử Dụng

* **Backend**: Laravel 12 (PHP 8.3+)
* **Frontend**: Blade Components, Tailwind CSS, Alpine.js, Vanilla JavaScript, GSAP (Animations), AOS (Scroll Reveal), Swiper.js (Sliders)
* **Build tool**: Laravel Vite
* **Cơ sở dữ liệu**: MySQL 8+
* **Localization**: Laravel Localization (Hỗ trợ 6 ngôn ngữ: vi, en, ko, ja, zh-cn, zh-tw)

---

## 🌟 Tính Năng Nổi Bật

1. **Giao Diện Premium Mobile-First**:
   - Tối ưu hóa trải nghiệm vuốt chạm trên điện thoại di động.
   - Thanh Contact Bar cố định ở cạnh dưới điện thoại (Gọi điện, Zalo, Messenger, WhatsApp, Google Maps).
   - Thiết kế tone sáng sang trọng với hiệu ứng kính mờ (glassmorphism) và chuyển động mượt mà bằng GSAP.

2. **Thanh Tính Giá Nhanh (Quick Quotation Bar)**:
   - Cho phép khách hàng chọn điểm đón, điểm đến và dòng xe.
   - Nhấn "Liên hệ báo giá" sẽ tự động kích hoạt form gửi trực tiếp sang các cổng chat với nội dung tùy chọn.

3. **Bảng Giá & Dòng Xe Thực Tế**:
   - Dữ liệu chuẩn xác về 3 dòng xe: **VinFast VF5 (4 chỗ)**, **VinFast Limo Green (7 chỗ cao cấp)** và **Ford Transit (16 chỗ)**.
   - Chuyển đổi tỷ giá thời gian thực (VND, USD, EUR, KRW, JPY, CNY, THB) thông qua API tỷ giá được lưu trữ đệm (cached client-side).

4. **Tiến Quốc Auto Spa**:
   - Danh sách chi tiết các dịch vụ (rửa xe, phủ ceramic, bọc da, dán phim cách nhiệt, cứu hộ lốp/ắc quy 24/24).
   - Module so sánh ảnh trước/sau khi thi công dọn xe.

5. **Trang Tin Tức & Cẩm Nang Du Lịch**:
   - Chia sẻ kinh nghiệm thuê xe và các địa điểm tham quan hấp dẫn tại miền Trung.

6. **Admin CMS Panel**:
   - Giao diện quản lý nội dung đội xe, các chuyến đi, đặt chỗ, quản lý đánh giá của khách hàng, câu hỏi thường gặp (FAQ) và cấu hình SEO chi tiết cho từng trang.

---

## 🛠️ Hướng Dẫn Cài Đặt & Chạy Dự Án

### 1. Yêu cầu hệ thống
* PHP 8.3 trở lên
* Composer
* Node.js & NPM
* MySQL 8.0 trở lên

### 2. Cài đặt các thư viện Backend
```bash
composer install
```

### 3. Cài đặt các thư viện Frontend
```bash
npm install
```

### 4. Cấu hình môi trường (`.env`)
Sao chép tệp cấu hình mẫu và tạo khóa bảo mật:
```bash
cp .env.example .env
php artisan key:generate
```
Mở tệp `.env` lên và chỉnh sửa thông tin kết nối Cơ sở dữ liệu:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=huecartour
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Tạo Cơ sở dữ liệu & Chạy Seeds dữ liệu mẫu
Lệnh này sẽ chạy lại toàn bộ migration của các bảng và nạp dữ liệu chuẩn (Bao gồm xe VinFast, Spa dịch vụ, FAQ, Tours...):
```bash
php artisan migrate:fresh --seed
```

### 6. Biên dịch Assets (Vite)
Biên dịch các tệp Javascript/CSS:
* **Môi trường Phát triển (Dev)**:
  ```bash
  npm run dev
  ```
* **Môi trường Sản phẩm (Production)**:
  ```bash
  npm run build
  ```

### 7. Khởi động Server nội bộ
```bash
php artisan serve
```
Truy cập ứng dụng tại địa chỉ: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 🔑 Thông Tin Đăng Nhập Trang Admin CMS

Trang quản trị CMS nằm tại đường dẫn: `/admin/login` hoặc `/admin/dashboard`

* **Email**: `admin@huecartour.vn`
* **Mật khẩu**: `admin123`

---

## 📂 Cấu Trúc Các Thư Mục Chính

* `app/Http/Controllers/Frontend`: Điều hướng luồng trang web chính cho khách hàng.
* `app/Http/Controllers/Admin`: Xử lý bảng điều khiển CMS cho người quản trị.
* `app/Models`: Các Model kết nối Cơ sở dữ liệu (Vehicle, Tour, PopularRoute, SpaService, Setting...).
* `resources/views/components`: Các Blade Component tái sử dụng cao (`navbar.blade.php`, `footer.blade.php`, `quick-quote.blade.php`, `contact-modal.blade.php`, `mobile-bottom-nav.blade.php`).
* `resources/views/frontend`: Giao diện khách hàng được phân theo thư mục cụ thể (home, vehicles, tours, spa, blog...).
* `resources/css/app.css`: Nơi chứa hệ thống token, font chữ và các biến thiết kế theme sáng của toàn bộ website.
* `lang/`: Chứa các bản dịch ngôn ngữ chính (vi, en, ko, ja, zh-cn, zh-tw).

# SHOP LARAVEL – MÃ NGUỒN THỰC HÀNH

Gói mã nguồn triển khai các nội dung trong tài liệu Bài 1–8:
- Giao diện trang chủ và layout frontend.
- Đăng nhập/đăng xuất quản trị.
- Quản lý danh mục sản phẩm: thêm, liệt kê, sửa, xóa, ẩn/hiện.
- Quản lý thương hiệu: thêm, liệt kê, sửa, xóa, ẩn/hiện.
- Hiển thị danh mục và thương hiệu đang hoạt động ở trang chủ.

## Lưu ý quan trọng
Đây là **gói mã nguồn để chép vào một dự án Laravel**, không bao gồm thư mục `vendor` của Laravel. Các tài liệu PDF cung cấp mã Blade, controller, route và cấu trúc bảng, nhưng không đính kèm template HTML/CSS gốc (E-Shopper/Visitors); gói này dùng giao diện CSS tự viết, gọn nhẹ, để chạy được ngay sau khi cài Laravel.

Mã nguồn viết theo Laravel 10. Dùng MySQL/MariaDB. Nếu bạn đang có dự án Laravel cũ theo bài giảng, hãy sao lưu trước khi chép đè `routes/web.php` hoặc các file trùng tên.

## 1. Tạo dự án Laravel
Mở Terminal/CMD tại thư mục muốn lưu dự án:

```bash
composer create-project laravel/laravel shoplaravel "^10.0"
```

Chép toàn bộ nội dung trong thư mục `laravel_shop_source` vào thư mục `shoplaravel` vừa tạo, giữ nguyên cấu trúc thư mục và cho phép ghi đè khi được hỏi.

## 2. Tạo database
Tạo database tên `laravel` trong phpMyAdmin. Mở file `.env` của dự án và sửa:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

## 3. Đăng ký middleware quản trị
Mở `app/Http/Kernel.php`, tìm mảng `$middlewareAliases` và thêm alias sau (nếu chưa có):

```php
'admin.auth' => \\App\\Http\\Middleware\\AdminAuth::class,
```

File gợi ý nằm tại `app/Http/Kernel.php.fragment.txt`.

## 4. Chạy migration và tạo tài khoản quản trị
```bash
php artisan key:generate
php artisan migrate
php artisan db:seed --class=AdminSeeder
```

Tài khoản quản trị mẫu do Seeder tạo:
- Email: `admin@example.com`
- Mật khẩu: `password123`

Hãy đổi mật khẩu sau khi đăng nhập lần đầu. Tài khoản này chỉ phục vụ chạy thử ở máy cá nhân.

## 5. Chạy website
```bash
php artisan serve
```
Mở:
- Trang chủ: http://127.0.0.1:8000
- Đăng nhập quản trị: http://127.0.0.1:8000/admin
- Dashboard: http://127.0.0.1:8000/dashboard

## 6. Cấu trúc chính
```text
app/
  Http/Controllers/
    AdminController.php
    CategoryProductController.php
    BrandProductController.php
    HomeController.php
  Models/
    Admin.php
    CategoryProduct.php
    Brand.php
database/
  migrations/
  seeders/AdminSeeder.php
resources/views/
  layouts/
  elements/
  pages/
  admin/
routes/web.php
public/css/shop.css
```

## 7. Ghi chú về bảng dữ liệu
Tên bảng/cột chính được giữ theo bài giảng:
- `tbl_admin`: `admin_id`, `admin_email`, `admin_password`, `admin_name`, `admin_phone`.
- `tbl_category_product`: `category_id`, `category_product_keywords`, `category_name`, `slug_category_product`, `category_desc`, `category_status`.
- `tbl_brand`: `brand_id`, `brand_name`, `brand_slug`, `brand_desc`, `brand_status`.

Mật khẩu quản trị được lưu dạng hash, không lưu mật khẩu thô. Các thao tác thêm/sửa/xóa dùng POST/DELETE và CSRF token. Các route thay đổi trạng thái dùng POST để an toàn hơn so với ví dụ GET trong tài liệu.

## Nếu bạn đã có dự án Laravel
Không chạy `composer create-project` lần nữa. Chỉ chép các thư mục `app`, `database`, `resources`, `routes`, `public` vào dự án hiện tại; kiểm tra các file bị trùng trước khi ghi đè. Sau đó chạy:
```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder
```

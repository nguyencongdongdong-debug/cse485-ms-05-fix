# ARCHITECTURE — MVC Mini Categories

## Sơ đồ tổng quát

```text
Browser
   |
   | GET / POST
   v
public/index.php
   |
   | whitelist controller + action
   v
CategoryController
   |                         |
   | gọi Model               | chọn View
   v                         v
CategoryModel            views/category/*.php
   |                         |
   | PDO + SQL               | HTML + escape
   v                         v
MySQL                    Response HTML
```

## Luồng request “Thêm category”

```text
1. Browser mở:
   /public/index.php?controller=category&action=create

2. Front Controller kiểm tra whitelist:
   controller = category
   action = create

3. Front Controller require CategoryController.php.

4. CategoryController::create() được gọi.

5. GET:
   Controller chuẩn bị errors + old và require create.php.

6. POST:
   Controller đọc input, trim và validate.

7. Controller gọi CategoryModel::create().

8. Model prepare/execute INSERT bằng PDO.

9. Controller lưu flash vào Session.

10. Controller redirect về action index.

11. Index lấy flash một lần, unset, gọi Model::all() và render View.
```

## MVC giải quyết đau gì so với Phiếu 04?

Phiếu 04 thường gom SQL, xử lý POST và HTML vào cùng một file. Khi sửa giao diện,
lập trình viên dễ vô tình chạm vào SQL; khi thêm bảng mới, nhiều đoạn code bị sao
chép.

Phiếu 05 tách rõ ba trách nhiệm:

- Model chỉ xử lý PDO, SQL và trả dữ liệu.
- Controller đọc request, validate, gọi Model, redirect và chọn View.
- View chỉ render HTML và escape dữ liệu.
- Front Controller là một cửa duy nhất và áp dụng whitelist.
- Flash Session + PRG tránh F5 gửi lại POST.
- Cấu trúc này map trực tiếp sang Route, Controller, Model và Blade của Laravel.

## Contract kiến trúc

### Model được làm

- Dùng PDO.
- Viết SQL.
- Trả `array`, `int`, `bool` hoặc `null`.

### Model không được làm

- Echo HTML.
- Redirect.
- Đọc trực tiếp giao diện.

### Controller được làm

- Đọc GET/POST.
- Validate.
- Gọi Model.
- Chọn View.
- Redirect và flash.

### Controller không nên làm

- Viết SQL dài.
- Echo HTML dài.

### View được làm

- HTML.
- Escape dữ liệu.
- Dùng biến Controller truyền vào.

### View không được làm

- `new PDO`.
- Gọi `db()`.
- Viết SQL.

# cse485-ms-05 — MVC Mini cho categories

## Mục tiêu

Chuyển CRUD Categories từ kiểu “một file ôm hết” sang MVC Mini:

```text
Request → Front Controller → Controller → Model → Database
                              └────────→ View → Browser
```

## Cấu trúc repository

```text
cse485-ms-05/
├── config/
│   └── database.php
├── controllers/
│   └── CategoryController.php
├── models/
│   └── CategoryModel.php
├── public/
│   └── index.php
├── views/
│   └── category/
│       ├── index.php
│       ├── create.php
│       └── edit.php
├── ARCHITECTURE.md
├── README.md
└── schema.sql
```

## Cài đặt

1. Copy repository vào:

```text
C:\xampp\htdocs\cse485-ms-05
```

2. Start Apache và MySQL.

3. Import:

```text
schema.sql
```

4. Kiểm tra cấu hình:

```text
config/database.php
```

Mặc định:

```php
host = 127.0.0.1
database = minishop_cse485
username = root
password = rỗng
```

5. Mở:

```text
http://localhost/cse485-ms-05/public/index.php?controller=category&action=index
```

## URL Admin Mini MVC

```text
GET  /public/index.php?controller=category&action=index
GET  /public/index.php?controller=category&action=create
POST /public/index.php?controller=category&action=create
GET  /public/index.php?controller=category&action=edit&id=1
POST /public/index.php?controller=category&action=edit&id=1
POST /public/index.php?controller=category&action=delete
```

Delete dùng form POST + CSRF token + confirm, không dùng link GET.

## Model contract

```php
all(): array
find(int $id): ?array
create(string $name, ?string $description): int
update(int $id, string $name, ?string $description): bool
delete(int $id): bool
```

Model không echo HTML.

## Front Controller và whitelist

`public/index.php` là một cửa duy nhất.

Controller hợp lệ:

```text
category
```

Action hợp lệ:

```text
index
create
edit
delete
```

Không tạo class hoặc gọi method tùy ý trực tiếp từ `$_GET`.

## Flash và PRG

Sau create/update/delete:

```text
POST
→ ghi $_SESSION['flash']
→ redirect
→ GET index
→ hiển thị flash
→ unset flash
```

Nhờ Post/Redirect/Get:

- F5 không insert/update/delete lại.
- URL quay về trang danh sách.
- Flash chỉ hiện một lần.

## Validation

Category name:

```text
required
max 100 ký tự
unique
```

Description:

```text
nullable
max 1000 ký tự
```

Dữ liệu khi hiển thị được escape bằng `htmlspecialchars()`.

## Checklist

```text
[x] CRUD Categories đầy đủ
[x] Index lấy dữ liệu thật từ DB
[x] Model không echo HTML
[x] View không new PDO
[x] View không gọi db()
[x] Controller không chứa SQL dài
[x] Whitelist controller/action
[x] Delete dùng POST
[x] Delete có confirm
[x] Có CSRF cho Delete
[x] Flash Session chỉ hiện một lần
[x] Có PRG sau create/update/delete
[x] Có ARCHITECTURE.md
[x] Có schema.sql
```

## So sánh MVC Mini và Laravel

| MVC Mini | Laravel |
|---|---|
| `public/index.php?controller&action` | `routes/web.php` |
| `CategoryController.php` | `app/Http/Controllers/...` |
| `CategoryModel.php` | `app/Models/Category.php` |
| `views/category/*.php` | Blade templates |
| PDO thủ công | Eloquent ORM |

## Kịch bản video

### 1. Giới thiệu cấu trúc

Chỉ rõ:

```text
config → models → controllers → views → public
```

Nói:

> Front Controller nhận request. Controller điều phối. Model làm việc với MySQL.
> View chỉ hiển thị HTML.

### 2. Index

Mở:

```text
/public/index.php?controller=category&action=index
```

Quay dữ liệu thật từ bảng `categories`.

### 3. Create

Tạo:

```text
Tên: Tai nghe
Mô tả: Danh mục tai nghe
```

Quay:

- Redirect về index.
- Flash thành công.
- F5 không tạo bản ghi mới.

### 4. Update

Sửa `Tai nghe` thành:

```text
Tai nghe Audio
```

Quay flash cập nhật.

### 5. Validation

Thử tạo tên trùng `Chuột`.

Quay lỗi:

```text
Tên danh mục đã tồn tại.
```

### 6. Delete

Bấm Xóa:

- Có confirm.
- Form gửi POST.
- Flash xóa thành công.

### 7. Zoom kiến trúc

Mở Model để chứng minh không có HTML.

Mở View để chứng minh không có PDO hoặc SQL.

Mở Front Controller để chứng minh có whitelist.

## Câu trả lời thuyết trình mẫu

### MVC giải quyết vấn đề gì?

> MVC tách dữ liệu, điều phối và giao diện thành ba trách nhiệm. Khi đổi HTML không
> cần sửa SQL; khi đổi cách truy vấn không cần viết lại toàn bộ giao diện.

### Vì sao cần whitelist?

> Nếu dùng trực tiếp controller/action từ query string để tạo class và gọi method,
> người dùng có thể gọi file hoặc method không được phép. Whitelist chỉ cho các route
> đã định nghĩa chạy.

### Vì sao dùng PRG?

> Sau POST thành công, Controller redirect sang GET. Vì vậy nhấn F5 chỉ tải lại GET
> và không gửi lại lệnh insert, update hoặc delete.

### MVC Mini map sang Laravel thế nào?

> Front Controller và query route chuyển thành `routes/web.php`; Controller chuyển
> sang `app/Http/Controllers`; Model PDO chuyển thành Eloquent Model; View PHP chuyển
> thành Blade.

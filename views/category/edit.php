<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sửa category</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #1f2937;
        }

        .card {
            width: min(650px, calc(100% - 32px));
            margin: 40px auto;
            padding: 24px;
            background: #fff;
            border: 1px solid #dbe2ea;
            border-radius: 12px;
        }

        label {
            display: block;
            margin-top: 16px;
            margin-bottom: 6px;
            font-weight: 700;
        }

        input,
        textarea {
            box-sizing: border-box;
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        textarea {
            min-height: 120px;
        }

        .error {
            margin-top: 6px;
            color: #b91c1c;
        }

        .actions {
            margin-top: 20px;
        }

        button,
        .button {
            display: inline-block;
            padding: 10px 14px;
            color: #fff;
            background: #1d4ed8;
            border: 0;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        .secondary {
            color: #1f2937;
            background: #e2e8f0;
        }
    </style>
</head>
<body>
<section class="card">
    <h1>Sửa category #<?= (int) $category['id'] ?></h1>

    <form
        method="post"
        action="index.php?controller=category&action=edit&id=<?= (int) $category['id'] ?>"
    >
        <label for="name">Tên danh mục</label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="100"
            required
            value="<?= e($old['name']) ?>"
        >

        <?php if (isset($errors['name'])): ?>
            <div class="error"><?= e($errors['name']) ?></div>
        <?php endif; ?>

        <label for="description">Mô tả</label>
        <textarea
            id="description"
            name="description"
        ><?= e($old['description']) ?></textarea>

        <?php if (isset($errors['description'])): ?>
            <div class="error"><?= e($errors['description']) ?></div>
        <?php endif; ?>

        <div class="actions">
            <button type="submit">Cập nhật category</button>

            <a
                class="button secondary"
                href="index.php?controller=category&action=index"
            >
                Hủy
            </a>
        </div>
    </form>
</section>
</body>
</html>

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
    <title>MiniShop — Categories</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #1f2937;
        }

        .container {
            width: min(1000px, calc(100% - 32px));
            margin: 40px auto;
        }

        .card {
            padding: 24px;
            background: #fff;
            border: 1px solid #dbe2ea;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, .06);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .button,
        button {
            display: inline-block;
            padding: 10px 14px;
            color: #fff;
            background: #1d4ed8;
            border: 0;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        .delete-button {
            padding: 0;
            color: #b91c1c;
            background: transparent;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f8fafc;
        }

        .flash {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 8px;
        }

        .flash-success {
            color: #166534;
            background: #dcfce7;
        }

        .flash-error {
            color: #991b1b;
            background: #fee2e2;
        }

        .inline {
            display: inline;
        }

        .muted {
            color: #64748b;
        }
    </style>
</head>
<body>
<main class="container">
    <section class="card">
        <div class="toolbar">
            <div>
                <h1>Categories</h1>
                <p class="muted">MVC Mini + PDO + PRG flash.</p>
            </div>

            <a
                class="button"
                href="index.php?controller=category&action=create"
            >
                Thêm mới
            </a>
        </div>

        <?php if ($flash !== null): ?>
            <div class="flash flash-<?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Mô tả</th>
                <th>Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($categories === []): ?>
                <tr>
                    <td colspan="4">Chưa có danh mục.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= (int) $category['id'] ?></td>
                    <td><?= e((string) $category['name']) ?></td>
                    <td>
                        <?= e((string) ($category['description'] ?? '')) ?>
                    </td>
                    <td>
                        <a
                            href="index.php?controller=category&action=edit&id=<?= (int) $category['id'] ?>"
                        >
                            Sửa
                        </a>

                        |

                        <form
                            class="inline"
                            method="post"
                            action="index.php?controller=category&action=delete"
                        >
                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $category['id'] ?>"
                            >
                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= e($_SESSION['csrf_token']) ?>"
                            >

                            <button
                                class="delete-button"
                                type="submit"
                                onclick="return confirm('Xóa danh mục này?')"
                            >
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>
</body>
</html>

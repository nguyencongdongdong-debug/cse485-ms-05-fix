<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/CategoryModel.php';

final class CategoryController
{
    private CategoryModel $model;

    public function __construct()
    {
        $this->model = new CategoryModel(db());
    }

    public function index(): void
    {
        $categories = $this->model->all();
        $flash = $this->pullFlash();

        require __DIR__ . '/../views/category/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $old = [
            'name' => '',
            'description' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->categoryInput();
            $errors = $this->validateCategory($old);

            if ($errors === []) {
                try {
                    $this->model->create(
                        $old['name'],
                        $this->nullableText($old['description'])
                    );

                    $this->flash('success', 'Thêm danh mục thành công.');
                    $this->redirect('index');
                } catch (PDOException $exception) {
                    if ($this->isDuplicateException($exception)) {
                        $errors['name'] = 'Tên danh mục đã tồn tại.';
                    } else {
                        throw $exception;
                    }
                }
            }
        }

        require __DIR__ . '/../views/category/create.php';
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!is_int($id) || $id < 1) {
            $this->flash('error', 'ID danh mục không hợp lệ.');
            $this->redirect('index');
        }

        $category = $this->model->find($id);

        if ($category === null) {
            $this->flash('error', 'Không tìm thấy danh mục.');
            $this->redirect('index');
        }

        $errors = [];
        $old = [
            'name' => (string) $category['name'],
            'description' => (string) ($category['description'] ?? ''),
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->categoryInput();
            $errors = $this->validateCategory($old, $id);

            if ($errors === []) {
                try {
                    $this->model->update(
                        $id,
                        $old['name'],
                        $this->nullableText($old['description'])
                    );

                    $this->flash('success', 'Cập nhật danh mục thành công.');
                    $this->redirect('index');
                } catch (PDOException $exception) {
                    if ($this->isDuplicateException($exception)) {
                        $errors['name'] = 'Tên danh mục đã tồn tại.';
                    } else {
                        throw $exception;
                    }
                }
            }
        }

        require __DIR__ . '/../views/category/edit.php';
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method Not Allowed';
            return;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!is_int($id) || $id < 1) {
            $this->flash('error', 'ID danh mục không hợp lệ.');
            $this->redirect('index');
        }

        if (!$this->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token không hợp lệ.';
            return;
        }

        $category = $this->model->find($id);

        if ($category === null) {
            $this->flash('error', 'Không tìm thấy danh mục.');
            $this->redirect('index');
        }

        try {
            $this->model->delete($id);
            $this->flash('success', 'Xóa danh mục thành công.');
        } catch (PDOException $exception) {
            $this->flash(
                'error',
                'Không thể xóa danh mục vì đang được dữ liệu khác sử dụng.'
            );
        }

        $this->redirect('index');
    }

    private function validateCategory(
        array $input,
        ?int $ignoreId = null
    ): array {
        $errors = [];

        if ($input['name'] === '') {
            $errors['name'] = 'Tên danh mục là bắt buộc.';
        } elseif (mb_strlen($input['name']) > 100) {
            $errors['name'] = 'Tên danh mục tối đa 100 ký tự.';
        } elseif ($this->model->nameExists($input['name'], $ignoreId)) {
            $errors['name'] = 'Tên danh mục đã tồn tại.';
        }

        if (mb_strlen($input['description']) > 1000) {
            $errors['description'] = 'Mô tả tối đa 1000 ký tự.';
        }

        return $errors;
    }

    private function categoryInput(): array
    {
        return [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim(
                (string) ($_POST['description'] ?? '')
            ),
        ];
    }

    private function nullableText(string $value): ?string
    {
        return $value === '' ? null : $value;
    }

    private function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    private function pullFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return is_array($flash) ? $flash : null;
    }

    private function redirect(string $action): never
    {
        header(
            'Location: index.php?controller=category&action='
            . rawurlencode($action)
        );
        exit;
    }

    private function isDuplicateException(PDOException $exception): bool
    {
        return $exception->getCode() === '23000';
    }

    private function verifyCsrfToken(mixed $token): bool
    {
        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}

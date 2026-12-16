<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php
    $formAction = $isEdit
        ? 'index.php?action=user-edit&id=' . urlencode($user['username'])
        : 'index.php?action=user-create';
?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header <?= $isEdit ? 'bg-warning text-dark' : 'bg-success text-white' ?>">
            <h4 class="mb-0"><?= $isEdit ? 'CẬP NHẬT' : 'THÊM MỚI' ?> NGƯỜI DÙNG</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= htmlspecialchars($formAction) ?>">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" maxlength="50" <?= $isEdit ? 'disabled' : 'required' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu <?= $isEdit ? '(để trống nếu không đổi)' : '' ?></label>
                    <input type="password" name="password" class="form-control" minlength="6" autocomplete="new-password" <?= $isEdit ? '' : 'required' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vai trò</label>
                    <select name="role" class="form-select" <?= !empty($isSelf) ? 'disabled' : '' ?>>
                        <?php foreach (['user', 'admin'] as $role): ?>
                            <option value="<?= $role ?>" <?= $user['role'] === $role ? 'selected' : '' ?>><?= $role ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn <?= $isEdit ? 'btn-warning' : 'btn-success' ?>"><?= $isEdit ? 'Cập nhật' : 'Lưu người dùng' ?></button>
                <a href="index.php?action=users" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

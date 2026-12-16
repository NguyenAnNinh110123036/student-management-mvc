<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php
    $formAction = $isEdit
        ? 'index.php?action=class-edit&id=' . urlencode($class['class_code'])
        : 'index.php?action=class-create';
?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header <?= $isEdit ? 'bg-warning text-dark' : 'bg-success text-white' ?>">
            <h4 class="mb-0"><?= $isEdit ? 'CẬP NHẬT' : 'THÊM MỚI' ?> LỚP HỌC</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= htmlspecialchars($formAction) ?>">
                <div class="mb-3">
                    <label class="form-label">Mã lớp</label>
                    <input type="text" name="class_code" class="form-control" value="<?= htmlspecialchars($class['class_code']) ?>" maxlength="15" <?= $isEdit ? 'disabled' : 'required' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên lớp</label>
                    <input type="text" name="class_name" class="form-control" value="<?= htmlspecialchars($class['class_name']) ?>" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ngành</label>
                    <select name="major_code" class="form-select" required>
                        <option value="">-- Chọn Ngành --</option>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?= htmlspecialchars($m['major_code']) ?>" <?= $class['major_code'] === $m['major_code'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['major_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn <?= $isEdit ? 'btn-warning' : 'btn-success' ?>"><?= $isEdit ? 'Cập nhật' : 'Lưu lớp' ?></button>
                <a href="index.php?action=classes" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

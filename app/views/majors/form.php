<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php
    $formAction = $isEdit
        ? 'index.php?action=major-edit&id=' . urlencode($major['major_code'])
        : 'index.php?action=major-create';
?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header <?= $isEdit ? 'bg-warning text-dark' : 'bg-success text-white' ?>">
            <h4 class="mb-0"><?= $isEdit ? 'CẬP NHẬT' : 'THÊM MỚI' ?> NGÀNH</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= htmlspecialchars($formAction) ?>">
                <div class="mb-3">
                    <label class="form-label">Mã ngành</label>
                    <input type="text" name="major_code" class="form-control" value="<?= htmlspecialchars($major['major_code']) ?>" maxlength="5" <?= $isEdit ? 'disabled' : 'required' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên ngành</label>
                    <input type="text" name="major_name" class="form-control" value="<?= htmlspecialchars($major['major_name']) ?>" maxlength="100" required>
                </div>
                <button type="submit" class="btn <?= $isEdit ? 'btn-warning' : 'btn-success' ?>"><?= $isEdit ? 'Cập nhật' : 'Lưu ngành' ?></button>
                <a href="index.php?action=majors" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

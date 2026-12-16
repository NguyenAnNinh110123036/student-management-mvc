<?php // Cần: $editUrl, $deleteUrl, $confirmText ?>
<?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <a href="<?= htmlspecialchars($editUrl) ?>" class="btn btn-warning btn-sm">Sửa</a>
    <form method="POST" action="<?= htmlspecialchars($deleteUrl) ?>" class="d-inline"
          onsubmit="return confirm('<?= htmlspecialchars($confirmText) ?>')">
        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
    </form>
<?php endif; ?>

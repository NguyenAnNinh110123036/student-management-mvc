<?php // Cần: $title, $createUrl, $createLabel ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><?= htmlspecialchars($title) ?></h4>
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <a href="<?= htmlspecialchars($createUrl) ?>" class="btn btn-success">+ <?= htmlspecialchars($createLabel) ?></a>
    <?php endif; ?>
</div>
<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-9">
    <?php
        $title = 'DANH SÁCH NGÀNH';
        $createUrl = 'index.php?action=major-create';
        $createLabel = 'Thêm ngành';
        include __DIR__ . '/../partials/list_header.php';
    ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã ngành</th>
                    <th>Tên ngành</th>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <th class="text-center">Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($majors)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">Chưa có ngành nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($majors as $major): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($major['major_code']) ?></strong></td>
                            <td><?= htmlspecialchars($major['major_name']) ?></td>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <td class="text-center">
                                    <?php
                                        $editUrl = 'index.php?action=major-edit&id=' . urlencode($major['major_code']);
                                        $deleteUrl = 'index.php?action=major-delete&id=' . urlencode($major['major_code']);
                                        $confirmText = 'Bạn có chắc muốn xóa ngành này?';
                                        include __DIR__ . '/../partials/action_buttons.php';
                                    ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

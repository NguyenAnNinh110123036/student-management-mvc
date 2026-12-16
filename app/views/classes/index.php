<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-9">
    <?php
        $title = 'DANH SÁCH LỚP HỌC';
        $createUrl = 'index.php?action=class-create';
        $createLabel = 'Thêm lớp';
        include __DIR__ . '/../partials/list_header.php';
    ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Ngành</th>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <th class="text-center">Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($classes)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Chưa có lớp nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($classes as $class): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($class['class_code']) ?></strong></td>
                            <td><?= htmlspecialchars($class['class_name']) ?></td>
                            <td><?= htmlspecialchars($class['major_name']) ?></td>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <td class="text-center">
                                    <?php
                                        $editUrl = 'index.php?action=class-edit&id=' . urlencode($class['class_code']);
                                        $deleteUrl = 'index.php?action=class-delete&id=' . urlencode($class['class_code']);
                                        $confirmText = 'Bạn có chắc muốn xóa lớp này?';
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

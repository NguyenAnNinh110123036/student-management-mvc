<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-9">
    <?php
        $title = 'DANH SÁCH NGƯỜI DÙNG';
        $createUrl = 'index.php?action=user-create';
        $createLabel = 'Thêm người dùng';
        include __DIR__ . '/../partials/list_header.php';
    ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên đăng nhập</th>
                    <th>Vai trò</th>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <th class="text-center">Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">Chưa có người dùng nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($user['role']) ?></span></td>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <td class="text-center">
                                    <?php
                                        $editUrl = 'index.php?action=user-edit&id=' . urlencode($user['username']);
                                        $deleteUrl = 'index.php?action=user-delete&id=' . urlencode($user['username']);
                                        $confirmText = 'Bạn có chắc muốn xóa người dùng này?';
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

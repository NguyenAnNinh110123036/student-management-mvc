<?php
// app/controllers/UserController.php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/UserModel.php';

class UserController extends BaseController {
    private const ROLES = ['admin', 'user'];
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->requireAdmin(); // Toàn bộ phần quản lý người dùng chỉ dành cho admin
        $this->userModel = new UserModel($this->db);
    }

    public function index() {
        $this->render('users/index', ['users' => $this->userModel->all()]);
    }

    public function create() {
        $user = ['username' => '', 'role' => 'user'];
        $error = '';

        if ($this->isPost()) {
            $user = ['username' => $this->input('username'), 'role' => $this->input('role')];
            $password = $this->input('password');

            if (!$this->isValidCode($user['username'], 50)) {
                $error = "Tên đăng nhập tối đa 50 ký tự, chỉ gồm chữ không dấu, số, - hoặc _.";
            } elseif ($this->userModel->findByUsername($user['username'])) {
                $error = "Tên đăng nhập này đã tồn tại!";
            } elseif (strlen($password) < 6) {
                $error = "Mật khẩu phải có ít nhất 6 ký tự!";
            } elseif (!in_array($user['role'], self::ROLES, true)) {
                $error = "Vai trò không hợp lệ!";
            } else {
                $this->userModel->create($user['username'], $password, $user['role']);
                $this->redirect('users');
            }
        }
        $this->render('users/form', ['user' => $user, 'error' => $error, 'isEdit' => false]);
    }

    public function edit($id = null) {
        $user = $this->userModel->findByUsername($id);
        if (!$user) $this->redirect('users');
        $isSelf = $this->isCurrentUser($user['username']);
        $error = '';

        if ($this->isPost()) {
            // Không cho tự đổi vai trò của chính mình để tránh mất quyền admin
            $user['role'] = $isSelf ? $user['role'] : $this->input('role');
            $password = $this->input('password');

            if ($password !== '' && strlen($password) < 6) {
                $error = "Mật khẩu phải có ít nhất 6 ký tự!";
            } elseif (!in_array($user['role'], self::ROLES, true)) {
                $error = "Vai trò không hợp lệ!";
            } else {
                $this->userModel->update($user['username'], $user['role'], $password);
                $this->redirect('users');
            }
        }
        $this->render('users/form', ['user' => $user, 'error' => $error, 'isEdit' => true, 'isSelf' => $isSelf]);
    }

    public function delete($id = null) {
        if (!$this->isPost()) $this->redirect('users');

        if ($this->isCurrentUser($id)) {
            $this->redirect('users', "Không thể xóa tài khoản đang đăng nhập.");
        }
        $this->userModel->delete($id);
        $this->redirect('users');
    }

    private function isCurrentUser($username) {
        // Cơ sở dữ liệu so sánh không phân biệt hoa thường
        return strcasecmp((string) $username, $_SESSION['user']['username']) === 0;
    }
}

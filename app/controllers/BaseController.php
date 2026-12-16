<?php
// app/controllers/BaseController.php
require_once __DIR__ . '/../../config/DataBase.php';

/* Chứa các xử lý dùng chung: kiểm tra đăng nhập, phân quyền, hiển thị view, chuyển trang */
abstract class BaseController {
    protected $db;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            $this->redirect('login');
        }
        $this->db = new DataBase();
    }

    protected function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }

    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function input($key) {
        return isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }

    /* Mã chỉ gồm chữ không dấu, số, gạch ngang, gạch dưới */
    protected function isValidCode($code, $maxLength) {
        return preg_match('/^[A-Za-z0-9_-]{1,' . $maxLength . '}$/', $code) === 1;
    }

    protected function render($view, array $data = []) {
        extract($data);
        require __DIR__ . "/../views/$view.php";
    }

    protected function redirect($action, $error = null) {
        if ($error !== null) {
            $_SESSION['flash_error'] = $error;
        }
        header("Location: index.php?action=$action");
        exit();
    }
}

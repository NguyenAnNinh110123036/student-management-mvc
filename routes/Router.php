<?php
// routes/Router.php
class Router {
    private $routes = [];

    public function __construct() {
        // --- 1. Nhóm Xác thực (Auth) ---
        $this->addRoute('login',  'AuthController', 'login');
        $this->addRoute('logout', 'AuthController', 'logout');

        // --- 2. Các nhóm quản lý (danh sách, thêm, sửa, xóa) ---
        $this->addResource('students', 'student', 'StudentController');
        $this->addResource('classes',  'class',   'ClassController');
        $this->addResource('majors',   'major',   'MajorController');
        $this->addResource('users',    'user',    'UserController');

        $this->addRoute('student-detail', 'StudentController', 'detail');
    }

    private function addResource($list, $item, $controller) {
        $this->addRoute($list, $controller, 'index');
        foreach (['create', 'edit', 'delete'] as $method) {
            $this->addRoute("$item-$method", $controller, $method);
        }
    }

    private function addRoute($action, $controller, $method) {
        $this->routes[$action] = [
            'controller' => $controller,
            'method'     => $method
        ];
    }

    /* Bộ điều hướng (Router / Dispatcher): Đọc URL, xác định gọi Controller, chạy phương thức (method) và truyền tham số cần thiết */
    public function dispatch() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'students';
        if (!array_key_exists($action, $this->routes)) {
            http_response_code(404);
            echo "<h1 style='text-align:center; margin-top:50px;'>404 - Trang bạn yêu cầu không tồn tại!</h1>";
            return;
        }

        $controllerName = $this->routes[$action]['controller'];
        $methodName     = $this->routes[$action]['method'];
        $controllerFile = __DIR__ . "/../app/controllers/" . $controllerName . ".php";
        if (!file_exists($controllerFile)) {
            die("Lỗi hệ thống: Không tìm thấy file Controller: " . $controllerName);
        }

        require_once $controllerFile;
        $controllerObject = new $controllerName();
        if (isset($_GET['id'])) {
            $controllerObject->$methodName($_GET['id']);
        } else {
            $controllerObject->$methodName();
        }
    }
}

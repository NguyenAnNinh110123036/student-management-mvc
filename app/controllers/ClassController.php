<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';

class ClassController extends BaseController {
    private $classModel;
    private $majorModel;

    public function __construct() {
        parent::__construct();
        $this->classModel = new ClassModel($this->db);
        $this->majorModel = new MajorModel($this->db);
    }

    public function index() {
        $this->render('classes/index', ['classes' => $this->classModel->all()]);
    }

    public function create() {
        $this->requireAdmin();
        $class = ['class_code' => '', 'class_name' => '', 'major_code' => ''];
        $error = '';

        if ($this->isPost()) {
            $class = [
                'class_code' => $this->input('class_code'),
                'class_name' => $this->input('class_name'),
                'major_code' => $this->input('major_code'),
            ];

            if (!$this->isValidCode($class['class_code'], 15)) {
                $error = "Mã lớp tối đa 15 ký tự, chỉ gồm chữ không dấu, số, - hoặc _.";
            } elseif ($this->classModel->findById($class['class_code'])) {
                $error = "Mã lớp này đã tồn tại!";
            } else {
                $error = $this->validate($class);
                if ($error === '') {
                    $this->classModel->create($class);
                    $this->redirect('classes');
                }
            }
        }
        $this->renderForm($class, $error, false);
    }

    public function edit($id = null) {
        $this->requireAdmin();
        $class = $this->classModel->findById($id);
        if (!$class) $this->redirect('classes');
        $error = '';

        if ($this->isPost()) {
            $class['class_name'] = $this->input('class_name');
            $class['major_code'] = $this->input('major_code');

            $error = $this->validate($class);
            if ($error === '') {
                $this->classModel->update($class);
                $this->redirect('classes');
            }
        }
        $this->renderForm($class, $error, true);
    }

    public function delete($id = null) {
        $this->requireAdmin();
        if (!$this->isPost()) $this->redirect('classes');

        if ($this->classModel->hasStudents($id)) {
            $this->redirect('classes', "Không thể xóa: lớp này vẫn còn sinh viên.");
        }
        $this->classModel->delete($id);
        $this->redirect('classes');
    }

    private function validate(array $class) {
        if ($class['class_name'] === '') return "Vui lòng nhập tên lớp!";
        if (!$this->majorModel->findById($class['major_code'])) return "Vui lòng chọn ngành hợp lệ!";
        return '';
    }

    private function renderForm(array $class, $error, $isEdit) {
        $this->render('classes/form', [
            'class'  => $class,
            'majors' => $this->majorModel->all(),
            'error'  => $error,
            'isEdit' => $isEdit,
        ]);
    }
}

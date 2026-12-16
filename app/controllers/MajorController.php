<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/MajorModel.php';

class MajorController extends BaseController {
    private $majorModel;

    public function __construct() {
        parent::__construct();
        $this->majorModel = new MajorModel($this->db);
    }

    public function index() {
        $this->render('majors/index', ['majors' => $this->majorModel->all()]);
    }

    public function create() {
        $this->requireAdmin();
        $major = ['major_code' => '', 'major_name' => ''];
        $error = '';

        if ($this->isPost()) {
            $major = ['major_code' => $this->input('major_code'), 'major_name' => $this->input('major_name')];

            if (!$this->isValidCode($major['major_code'], 5)) {
                $error = "Mã ngành tối đa 5 ký tự, chỉ gồm chữ không dấu, số, - hoặc _.";
            } elseif ($major['major_name'] === '') {
                $error = "Vui lòng nhập tên ngành!";
            } elseif ($this->majorModel->findById($major['major_code'])) {
                $error = "Mã ngành này đã tồn tại!";
            } else {
                $this->majorModel->create($major);
                $this->redirect('majors');
            }
        }
        $this->render('majors/form', ['major' => $major, 'error' => $error, 'isEdit' => false]);
    }

    public function edit($id = null) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if (!$major) $this->redirect('majors');
        $error = '';

        if ($this->isPost()) {
            $major['major_name'] = $this->input('major_name');

            if ($major['major_name'] === '') {
                $error = "Vui lòng nhập tên ngành!";
            } else {
                $this->majorModel->update($major);
                $this->redirect('majors');
            }
        }
        $this->render('majors/form', ['major' => $major, 'error' => $error, 'isEdit' => true]);
    }

    public function delete($id = null) {
        $this->requireAdmin();
        if (!$this->isPost()) $this->redirect('majors');

        if ($this->majorModel->hasClasses($id)) {
            $this->redirect('majors', "Không thể xóa: ngành này vẫn còn lớp học.");
        }
        $this->majorModel->delete($id);
        $this->redirect('majors');
    }
}

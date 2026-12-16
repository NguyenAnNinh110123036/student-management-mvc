<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors ORDER BY major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($major_code) {
        $stmt = $this->run("SELECT * FROM majors WHERE major_code = :code LIMIT 1", [':code' => $major_code]);
        return $stmt->fetch();
    }

    public function create(array $major) {
        $this->run("INSERT INTO majors (major_code, major_name) VALUES (:major_code, :major_name)", $major);
    }

    public function update(array $major) {
        $this->run("UPDATE majors SET major_name = :major_name WHERE major_code = :major_code", $major);
    }

    public function delete($major_code) {
        $this->run("DELETE FROM majors WHERE major_code = :code", [':code' => $major_code]);
    }

    public function hasClasses($major_code) {
        $stmt = $this->run("SELECT COUNT(*) FROM classes WHERE major_code = :code", [':code' => $major_code]);
        return $stmt->fetchColumn() > 0;
    }

    private function run($sql, array $params = []) {
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}

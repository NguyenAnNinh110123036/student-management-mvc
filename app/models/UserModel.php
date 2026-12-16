<?php
// app/models/UserModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class UserModel {
    public $username;
    public $password;
    public $role;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function authenticate($username, $password) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function all() {
        return $this->run("SELECT username, role FROM users ORDER BY username ASC")->fetchAll();
    }

    public function findByUsername($username) {
        $stmt = $this->run("SELECT username, role FROM users WHERE username = :username LIMIT 1", [':username' => $username]);
        return $stmt->fetch();
    }

    public function create($username, $password, $role) {
        $this->run("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)", [
            ':username' => $username,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':role'     => $role,
        ]);
    }

    /* Để trống $password nghĩa là giữ nguyên mật khẩu cũ */
    public function update($username, $role, $password = '') {
        $this->run("UPDATE users SET role = :role WHERE username = :username", [':role' => $role, ':username' => $username]);
        if ($password !== '') {
            $this->run("UPDATE users SET password = :password WHERE username = :username", [
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':username' => $username,
            ]);
        }
    }

    public function delete($username) {
        $this->run("DELETE FROM users WHERE username = :username", [':username' => $username]);
    }

    private function run($sql, array $params = []) {
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}

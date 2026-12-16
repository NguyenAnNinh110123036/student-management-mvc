<?php
// Danh sách phân hệ quản lý, dùng chung cho thanh menu và sidebar
$modules = [
    'student' => ['menu' => 'Quản lý sinh viên',  'title' => 'Tất cả Sinh viên',   'action' => 'students'],
    'class'   => ['menu' => 'Quản lý lớp',        'title' => 'Tất cả Lớp học',     'action' => 'classes'],
    'major'   => ['menu' => 'Quản lý ngành',      'title' => 'Tất cả Ngành',       'action' => 'majors'],
    'user'    => ['menu' => 'Quản lý người dùng', 'title' => 'Tất cả Người dùng',  'action' => 'users'],
];
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    unset($modules['user']);
}

$currentAction = isset($_GET['action']) ? $_GET['action'] : 'students';
$currentKey = 'student';
foreach (array_keys($modules) as $key) {
    if (strpos($currentAction, $key) === 0) $currentKey = $key;
}

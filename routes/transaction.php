<?php
require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/../controllers/Admin.php';

$admin = new Admin();
$action = $_GET['action'] ?? "";

switch ($action) {
    case 'getUsers':
        $admin->getUsers();
        break;
    case 'getTransactions':
        $admin->getTransaction();
        break;
}

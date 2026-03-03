<?php
require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/../controllers/User.php';

$user = new User();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        $user->register($_POST, $_FILES);
        break;
    case 'login':
        $data = json_decode(file_get_contents("php://input"), true);
        $user->signIn($data);
        
        break;
    case 'getProfile':
        $id = $_GET['id'] ?? null;
        if ($id) $user->getProfile($id);
        break;
    case 'update':
        $id = $_POST['id'] ?? null;
        if ($id) $user->update($id, $_POST, $_FILES);
        break;
    case 'delete':
        $id = $_GET['id'] ?? null;
        if ($id) $user->delete($id);
        break;
    default:
        echo json_encode(["status" => false, 
        "message" => "Invalid action"]);
        break;
}
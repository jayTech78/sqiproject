<?php
require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/../controllers/Account.php';

$account = new Account();
$action = $_GET['action'] ?? "";

switch ($action) {
    case 'createAccount':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            echo json_encode(["status" => false, "message" => "Invalid or missing data"]);
            exit;
        }
        $account->createAccount($data);
        break;
    case 'getAccountByUser':
        $user_Id = $_GET['user_Id'] ?? null;
        if ($user_Id) $account->getAccountByUser($user_Id);
        break;
    case 'getAccountDetails':
        $id = $_GET["id"] ?? null;
        if ($id) $account->getAccountDetails($id);
        break;
    case 'updateAccountStatus':
        $id = $_GET["id"] ?? null;
        $status = $_GET["status"] ?? null;
        if ($id) $account->updateAccountStatus($id, $status);
}

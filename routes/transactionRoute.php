<?php
require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/../controllers/Transaction.php';

$transaction = new Transaction();
$action = $_GET['action'] ?? "";

switch ($action) {
    case 'deposit':
        $data = json_decode(file_get_contents('php://input'), true);
        $transaction->deposit($data);
        break;
    case 'withdraw':
        $data = json_decode(file_get_contents('php://input'), true);
        $transaction->withdraw($data);
        break;
    case 'transfer':
        $data = json_decode(file_get_contents('php://input'), true);
        $transaction->transfer($data);
        break;
    case 'getTransactions':
        $data =json_decode(file_get_contents('php://input'), true);
        $accountId = $data['id'];
        if ($accountId) $transaction->getTransactions($accountId);
}

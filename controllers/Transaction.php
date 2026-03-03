<?php
// require_once __DIR__ . '/../connection.php';
require_once __DIR__ . '/../header.php';

class Transaction extends Connection
{
    private $conn;

    public function __construct()
    {
        $this->conn = $this->connect();
    }

    public function deposit($data)
    {
        $id = $data['id'] ?? null;
        $amount = $data['amount'] ?? 0;

        if (!$id || $amount <= 0) {
            echo json_encode([
                "status" => false,
                "message" => "Invalid account ID or amount"
            ]);
            return;
        }

        $connection = $this->connect();

        // 1️⃣ Fetch current balance
        $stmt = $connection->prepare("SELECT accountBalance FROM accounts WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $account = $result->fetch_assoc();
            $currentBalance = (float)$account['accountBalance'];
            $newBalance = $currentBalance + (float)$amount;

            // 2️⃣ Update balance
            $update = $connection->prepare("UPDATE accounts SET accountBalance = ? WHERE id = ?");
            $update->bind_param("di", $newBalance, $id);

            if ($update->execute()) {
                // 3️⃣ Insert transaction record
                $transactionType = 'deposit';
                $description = 'Deposit to account';
                $status = 'success';

                $insertTransaction = $connection->prepare("
                INSERT INTO transactions (sender_account_id, receiver_account_id, amount, transactionType, description, status)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
                $insertTransaction->bind_param("iidsss", $id, $id, $amount, $transactionType, $description, $status);
                $insertTransaction->execute();

                echo json_encode([
                    "status" => true,
                    "message" => "Deposit successful!",
                    "newBalance" => number_format($newBalance, 2)
                ]);
            } else {
                echo json_encode([
                    "status" => false,
                    "message" => "Failed to update account balance"
                ]);
            }
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Account not found!"
            ]);
        }
    }

    public function withdraw($data)
    {
        $id = $data['id'] ?? null;
        $amount = $data['amount'] ?? 0;

        if(!$id && !$amount)
        {
            echo json_encode([
                "status"=> false,
                "messsage"=> "Invalid account ID or amount"
            ]);
            // return
        }

        $connection = $this->connect();

        $stmt = $this->conn->prepare("SELECT accountBalance FROM accounts WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result(); 

        if ($result->num_rows > 0) {
            $account = $result->fetch_assoc();

            if ($account['accountBalance'] < $amount) {
                echo json_encode([
                    "status" => false,
                    "message" => "Insufficient Balance"
                ]);
                return;
            }

            $newBalance = $account['accountBalance'] - $amount;

            $newBalanceQuery = $this->conn->prepare("UPDATE accounts SET accountBalance = ? WHERE id = ?");
            $newBalanceQuery->bind_param("di", $newBalance, $id);

            if ($newBalanceQuery->execute()) {

            $transactionType ='withdraw';
            $description = 'Withdrawal from account';
            $status = 'success';

            $insertTransaction = $connection->prepare("
            INSERT INTO transactions (sender_account_id, receiver_account_id, amount, transactionType, description, status) 
            VALUES (?,?,?,?,?,?)
            ");
            $insertTransaction->bind_param('iidsss', $id, $id, $amount, $transactionType, $description, $status);
            $insertTransaction->execute();

            echo json_encode([
                "status" => true,
                "message" => "Withdrawal Successful!",
                "newBalance" => $newBalance
            ]);
            } else {
                echo json_encode([
                    "status" => false,
                    "message" => "Withdrawal Not Successful"
                ]);
            }
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Account Not Found!",
                $id
            ]);
        }
    }

    public function transfer($data)
{
    $senderId = $data['senderId'];
    $receiverAccountNumber = $data['receiverAccountNumber'];
    $amount = $data['amount'];
    $description = $data['description'] ?? 'Transfer';

    $this->conn->begin_transaction();

    try {
        // 1️⃣ Check sender balance
        $stmt = $this->conn->prepare(
            "SELECT accountBalance FROM accounts WHERE id = ?"
        );
        $stmt->bind_param("i", $senderId);
        $stmt->execute();
        $senderResult = $stmt->get_result();

        if ($senderResult->num_rows === 0) {
            throw new Exception("Sender account not found");
        }

        $sender = $senderResult->fetch_assoc();
        if ($sender['accountBalance'] < $amount) {
            throw new Exception("Insufficient funds");
        }

        // 2️⃣ Get receiver ID using account number
        $stmt = $this->conn->prepare(
            "SELECT id FROM accounts WHERE accountNumber = ?"
        );
        $stmt->bind_param("i", $receiverAccountNumber);
        $stmt->execute();
        $receiverResult = $stmt->get_result();

        if ($receiverResult->num_rows === 0) {
            throw new Exception("Receiver account not found");
        }

        $receiver = $receiverResult->fetch_assoc();
        $receiverId = $receiver['id'];

        // 3️⃣ Deduct sender
        $stmt = $this->conn->prepare(
            "UPDATE accounts SET accountBalance = accountBalance - ? WHERE id = ?"
        );
        $stmt->bind_param("di", $amount, $senderId);
        $stmt->execute();

        // 4️⃣ Credit receiver
        $stmt = $this->conn->prepare(
            "UPDATE accounts SET accountBalance = accountBalance + ? WHERE id = ?"
        );
        $stmt->bind_param("di", $amount, $receiverId);
        $stmt->execute();

        // 5️⃣ Record ONE transaction
        $transactionType = 'transfer';
        $status = 'credit';

        $stmt = $this->conn->prepare("
            INSERT INTO transactions 
            (sender_account_id, receiver_account_id, amount, transactionType, description, status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "iidsss",
            $senderId,
            $receiverId,
            $amount,
            $transactionType,
            $description,
            $status
        );
        $stmt->execute();

        $this->conn->commit();

        echo json_encode([
            "status" => true,
            "message" => "Transfer successful"
        ]);

    } catch (Exception $e) {
        $this->conn->rollback();

        echo json_encode([
            "status" => false,
            "message" => $e->getMessage()
        ]);
    }
}

public function getTransactions($accountId)
{
    $sql = "
        SELECT
            t.id AS transaction_id,
            t.amount,
            t.transactionType,
            t.description,
            t.status,
            t.created_at,

            t.sender_account_id,
            t.receiver_account_id,

            senderAcc.accountNumber AS sender_account,
            receiverAcc.accountNumber AS receiver_account,

            CASE
                WHEN t.sender_account_id = ? THEN 'debit'
                WHEN t.receiver_account_id = ? THEN 'credit'
            END AS dc_type

        FROM transactions t

        LEFT JOIN accounts senderAcc 
            ON senderAcc.id = t.sender_account_id

        LEFT JOIN accounts receiverAcc 
            ON receiverAcc.id = t.receiver_account_id

        WHERE 
            t.sender_account_id = ?
            OR t.receiver_account_id = ?

        ORDER BY t.created_at DESC
    ";

    $stmt = $this->conn->prepare($sql);

    if (!$stmt) {
        echo json_encode([
            "status" => false,
            "error" => $this->conn->error
        ]);
        return;
    }


    // echo json_encode(['id' => $accountId]);

    $stmt->bind_param("iiii", 
        $accountId, 
        $accountId, 
        $accountId, 
        $accountId
    );

    $stmt->execute();

    $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        "status" => true,
        "transactions" => $result
    ]);
}




} 

// $transactions = new Transaction();
// $transactions->getTransactions();

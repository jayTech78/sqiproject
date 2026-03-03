<?php
require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/../connection.php';

class Account extends Connection
{
    public function createAccount($data)
    {
        $user_Id = $data['user_Id'];
        $accountType = $data['accountType'];
        $status = 'active';

        // Generate 10-digit random account number (numeric)
        $accountNumber = '';
        for ($i = 0; $i < 10; $i++) {
            $accountNumber .= rand(0, 9);
        }
        $accountNumber = (float)$accountNumber; // cast to decimal
 
        $connection = $this->connect();

        // ✅ Check if user already has this type of account
        $checkAccountQuery = "SELECT * FROM `accounts` WHERE user_Id = ? AND accountType = ?";
        $prepare = $connection->prepare($checkAccountQuery);
        $prepare->bind_param("is", $user_Id, $accountType);
        $prepare->execute();
        $result = $prepare->get_result();

        if ($result->num_rows > 0) {
            echo json_encode([
                "status" => false,
                "message" => "Account already exists"
            ]);
            return; // stop execution here
        }

        // ✅ Insert new account
        $addAccountQuery = "INSERT INTO `accounts` (`user_Id`, `accountNumber`, `accountType`, `status`) VALUES (?, ?, ?, ?)";
        $prepare = $connection->prepare($addAccountQuery);
        $prepare->bind_param("idss", $user_Id, $accountNumber, $accountType, $status);

        if ($prepare->execute()) {
            echo json_encode([
                "status" => true,
                "message" => "Account created successfully!",
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Failed to create account"
            ]);
        }

        exit;
    }
    public function getAccountByUser($user_Id)
    {
        $connection = $this->connect();
        $getAccountQuery = "SELECT * FROM accounts WHERE user_Id = ?";
        $prepare = $connection->prepare($getAccountQuery);
        $prepare->bind_param("i", $user_Id);
        $prepare->execute();
        $result = $prepare->get_result();
        if ($result->num_rows > 0) {
            $accounts = $result->fetch_assoc();
            echo json_encode(
                [
                    "status" => true,
                    "accounts" => $accounts
                ]
            );
        } else {
            echo json_encode(
                [
                    "status" => false,
                    "message" => "Account Not Found"
                ]
            );
        }
    }
    public function getAccountDetails($id)
    {
        $connection = $this->connect();
        $stmt = $connection->prepare("SELECT * FROM accounts WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            echo json_encode(
                [
                    "status" => true,
                    "account" => $result->fetch_assoc(),
                    $id
                ]
            );
        } else {
            echo json_encode(
                [
                    "status" => false,
                    "message" => "Account not found"
                ]
            );
        }
    }
    public function updateAccountStatus($id, $status)
    {
        $connection = $this->connect();
        switch ($status) {
            case 'blocked':
                $stmt = $connection->prepare("UPDATE accounts SET status = ? WHERE id = ? ");
                $stmt->bind_param('si', $status, $id);
                if ($stmt->execute()) {
                    echo json_encode(
                        [
                            "status" => true,
                            "message" => "Account Blocked Successfully"
                        ]
                    );
                }
                echo json_encode(
                    [
                        "status" => false,
                        "message" => "Unable to Block Account"
                    ]
                );

                break;
            case 'closed':
                $stmt = $connection->prepare("DELETE FROM accounts WHERE id=?");

                $stmt->bind_param('i', $id);
                if ($stmt->execute()) {
                    echo json_encode(
                        [
                            "status" => true,
                            "message" => "Account Closed Successfully"
                        ]
                    );
                }
                echo json_encode(
                    [
                        "status" => false,
                        "message" => "Unable to Close Account"
                    ]
                );
        }
    }
}

<?php
require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/../connection.php';

class User extends Connection
{
    private $conn;

    public function __construct()
    {
        $this->conn = $this->connect();
    }

    // ✅ Register user with optional image
    public function register($data, $files)
    {
        $fullName     = $data['fullName'] ?? null;
        $email        = $data['email'] ?? null;
        $phoneNumber  = $data['phoneNumber'] ?? null;
        $password     = $data['password'] ?? null;
        $role = 'customer'; // Default role

        if (!$fullName || !$email || !$phoneNumber || !$password) {
            echo json_encode([
                "status" => false,
                "message" => "All fields are required"
            ]);
            return;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $imagePath = null;
        if (isset($files['profilePicture']) && !empty($files['profilePicture']['name'])) {
            $targetDir = __DIR__ . '/../uploads/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $imagePath = 'uploads/' . time() . '_' . basename($files['profilePicture']['name']);
            if (!move_uploaded_file($files['profilePicture']['tmp_name'], __DIR__ . '/../' . $imagePath)) {
                echo json_encode([
                    "status" => false,
                    "message" => "Failed to upload image"
                ]);
                return;
            }
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO users (fullName, email, phoneNumber, password,role, profile_picture) VALUES (?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            echo json_encode([
                "status" => false,
                "message" => "Prepare failed: " . $this->conn->error
                
            ]);
            return;
        } 
        //  print_r ($fullName, $email, $phoneNumber, $hashedPassword, $role, $imagePath);

        $stmt->bind_param("ssssss", $fullName, $email, $phoneNumber, $hashedPassword, $role, $imagePath);
       
        if ($stmt->execute()) {
            echo json_encode([
                "status" => true,
                "message" => "User registered successfully"
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Registration failed: " . $stmt->error,
            ]);
        }
    }
    
    // ✅ Login
    public function signIn($data)
    {
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;

        if (!$email || !$password) {
            echo json_encode(["status" => false, "message" => "Email and password required"]);
            return;
        }

        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                echo json_encode([
                    "status" => true,
                    "message" => "Login successful",
                    "user" => [
                        "id" => $user['id'],
                        "email" => $user['email'],
                        "role" => $user['role'],
                        "fullName" => $user['fullName']
                    ]
                ]);
            } else {
                echo json_encode(["status" => false, "message" => "Invalid password", $user]);
            }
        } else {
            echo json_encode(["status" => false, "message" => "User not found",
             $email]);
        }
    }

    // ✅ Get profile by id
    public function getProfile($id)
    {
        $stmt = $this->conn->prepare("SELECT id, email, role, image FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo json_encode(["status" => true, "user" => $result->fetch_assoc()]);
        } else {
            echo json_encode(["status" => false, "message" => "User not found"]);
        }
    }

    // ✅ Update user
    public function update($id, $data, $files)
    {
        $email = $data['email'] ?? null;
        $fullName = $data['fullName'] ?? null;
        $phoneNumber = $data['phoneNumber'] ?? null;
        $password = isset($data['password']) && !empty($data['password'])
            ? password_hash($data['password'], PASSWORD_DEFAULT)
            : null;

        // Handle image upload
        $imagePath = null;
        if (!empty($files['image']['name'])) {
            $targetDir = __DIR__ . '/../uploads/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $imagePath = 'uploads/' . time() . '_' . basename($files["image"]["name"]);
            move_uploaded_file($files["image"]["tmp_name"], __DIR__ . '/../' . $imagePath);
        }

        // Build dynamic query
        $fields = [];
        $params = [];
        $types = "";

        if ($email) {
            $fields[] = "email=?";
            $params[] = $email;
            $types .= "s";
        }
        if ($fullName) {
            $fields[] = "fullName=?";
            $params[] = $fullName;
            $types .= "s";
        }
        if ($phoneNumber) {
            $fields[] = "phoneNumber=?";
            $params[] = $phoneNumber;
            $types .= "s";
        }
        if ($password) {
            $fields[] = "password=?";
            $params[] = $password;
            $types .= "s";
        }
        if ($imagePath) {
            $fields[] = "image=?";
            $params[] = $imagePath;
            $types .= "s";
        }

        if (empty($fields)) {
            echo json_encode(["status" => false, "message" => "No fields to update"]);
            return;
        }

        $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id=?";
        $stmt = $this->conn->prepare($sql);

        $types .= "i";
        $params[] = $id;

        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            echo json_encode(["status" => true, "message" => "User updated successfully"]);
        } else {
            echo json_encode(["status" => false, "message" => "Update failed"]);
        }
    }

    // ✅ Delete user
    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(["status" => true, "message" => "User deleted successfully"]);
        } else {
            echo json_encode(["status" => false, "message" => "Delete failed"]);
        }
    }
}

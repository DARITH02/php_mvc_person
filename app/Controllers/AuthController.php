<?php

namespace App\Controllers;

use App\Core\Controller;
use PDO;

class AuthController extends Controller
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
    }

    // ---------------- LOGIN ----------------
    public function index()
    {
        $content = __DIR__ . '/../Views/auth/login.php';
        require __DIR__ . '/../Views/layouts/auth.php';
    }

    public function login()
    {
        header('Content-Type: application/json');

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            echo json_encode(['success' => false, 'message' => 'Email and password are required.']);
            return;
        }

        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($password, $user['password'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
                return;
            }

            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['profile_image'] = $user['profile_image'];

            echo json_encode([
                'success' => true,
                'message' => 'Login successful!',
                'redirect' => '/'
            ]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // ---------------- REGISTER ----------------
    public function showRegister()
    {
        $content = __DIR__ . '/../Views/auth/register.php';
        require __DIR__ . '/../Views/layouts/auth.php';
    }

    public function register()
    {
        header('Content-Type: application/json');

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirmPassword'] ?? '';

        // if (!$name || !$email || !$password || !$confirmPassword) {
        //     echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        //     return;
        // }

        // if ($password !== $confirmPassword) {
        //     echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
        //     return;
        // }

        // Handle profile image upload
        $profileImage = null;
        if (!empty($_FILES['profile_image']['name'])) {
            $folder = __DIR__ . '/../../public/assets/profile/';
            if (!is_dir($folder)) mkdir($folder, 0777, true);

            $filename = uniqid('profile_') . '_' . basename($_FILES['profile_image']['name']);
            $target = $folder . $filename;

            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
                $profileImage = $filename;
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to upload profile image.']);
                return;
            }
        }

        try {
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch(PDO::FETCH_ASSOC)) {
                echo json_encode(['success' => false, 'message' => 'Email already registered.']);
                return;
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $this->pdo->prepare("
                INSERT INTO users (name, email, password, profile_image, created_at, updated_at)
                VALUES (:name, :email, :password, :profile_image, NOW(), NOW())
            ");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashedPassword,
                ':profile_image' => $profileImage
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Registration successful!',
                'redirect' => '/login'
            ]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // ---------------- LOGOUT ----------------
    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_unset();
        session_destroy();
        header("Location: /login");
        exit;
    }

    // ---------------- PROFILE ----------------
    public function showProfile()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        $userId = $_SESSION['user_id'];
        $stmt = $this->pdo->prepare("SELECT name, email, profile_image FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->view("auth/setting", [
            "user" => $user,
            "errors" => [],
            "success" => ""
        ]);
    }

 public function setting()
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: /login");
        exit;
    }

    $userId = $_SESSION['user_id'];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        header('Content-Type: application/json');

        $errors = [];
        $name     = trim($_POST["name"]);
        $email    = trim($_POST["email"]);
        $password = trim($_POST["password"]);
        $confirm  = trim($_POST["confirmPassword"]);

        if ($name === "") $errors[] = "Name is required.";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format.";
        } else {
            $check = $this->pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $check->execute([$email, $userId]);
            if ($check->fetch()) $errors[] = "Email already exists.";
        }

        if ($password !== "") {
            if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
            if ($password !== $confirm) $errors[] = "Passwords do not match.";
        }

        // Get current profile image
        $stmt = $this->pdo->prepare("SELECT profile_image FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $profileImage = $user['profile_image'];

        // Handle image upload
        if (!empty($_FILES["profileImage"]["name"])) {
            $file = $_FILES["profileImage"];
            $allowed = ["image/jpeg", "image/png", "image/gif"];
            if (!in_array($file["type"], $allowed)) {
                $errors[] = "Only JPG, PNG, GIF allowed.";
            } else {
                $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
                $newName = uniqid() . "_" . time() . ".$ext";
             $uploadDir = __DIR__ . '/../../public/assets/profile/';

                if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
                if (move_uploaded_file($file["tmp_name"], $uploadDir . $newName)) {
                    if ($profileImage && file_exists($uploadDir . $profileImage)) {
                        unlink($uploadDir . $profileImage);
                    }
                    $profileImage = $newName;
                } else {
                    $errors[] = "Image upload failed.";
                }
            }
        }

        if (!empty($errors)) {
            echo json_encode(["success" => false, "message" => implode(" ", $errors)]);
            exit;
        }

        // Update user
        if ($password !== "") {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET name=?, email=?, password=?, profile_image=? WHERE id=?";
            $params = [$name, $email, $hashed, $profileImage, $userId];
        } else {
            $sql = "UPDATE users SET name=?, email=?, profile_image=? WHERE id=?";
            $params = [$name, $email, $profileImage, $userId];
        }

        $update = $this->pdo->prepare($sql);
        $update->execute($params);

        $_SESSION["user_name"] = $name;
        $_SESSION["user_email"] = $email;
        $_SESSION["profile_image"] = $profileImage;

        echo json_encode([
            "success" => true,
            "message" => "Profile updated successfully!",
            "profile_image" => $profileImage
        ]);
        exit;
    }

    // For GET request, show view
    $stmt = $this->pdo->prepare("SELECT name, email, profile_image FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $this->view("auth/setting", ["user" => $user]);
}

}
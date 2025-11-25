<?php

namespace App\Controllers;

use App\Core\Controller;
use PDO;

class AuthController extends Controller
{
    // PDO is automatically injected via Router
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
    }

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

            // if (!$user || !password_verify($password, $user['password'])) {
            //     echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
            //     return;
            // }

            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name']; // username
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['profile_image'] = $user['profile_image']; // profile image filename
            echo json_encode([
                'success' => true,
                'message' => 'Login successful!',
                'redirect' => '/'
            ]);
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }

        
    }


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
    $profileImage = $_POST['password'] ?? '';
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
        // Check if email already exists
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            echo json_encode(['success' => false, 'message' => 'Email already registered.']);
            return;
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert user with profile image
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


}
<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Please fill in all fields.";
        header('Location: ../signin.php');
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, name, password_hash, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        if ($user['role'] === 'student') {
            header('Location: ../student_dashboard.php');
        } else {
            header('Location: ../company_dashboard.php');
        }
        exit;
    } else {
        $_SESSION['error'] = "Invalid email or password.";
        header('Location: ../signin.php');
        exit;
    }
} else {
    header('Location: ../signin.php');
    exit;
}

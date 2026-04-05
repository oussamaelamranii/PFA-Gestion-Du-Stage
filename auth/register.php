<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $company_name = trim($_POST['company_name'] ?? '');

    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['error'] = "Please fill in all required fields.";
        header('Location: ../signup.php');
        exit;
    }

    if ($role === 'company' && empty($company_name)) {
        $_SESSION['error'] = "Company name is required for companies.";
        header('Location: ../signup.php');
        exit;
    }

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = "Email is already registered.";
        header('Location: ../signup.php');
        exit;
    }

    // Insert user
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role, company_name) VALUES (?, ?, ?, ?, ?)");
    
    try {
        $stmt->execute([$name, $email, $hash, $role, $company_name === '' ? null : $company_name]);
        // Auto login after registration
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['role'] = $role;
        $_SESSION['name'] = $name;

        if ($role === 'student') {
            header('Location: ../student_dashboard.php');
        } else {
            header('Location: ../company_dashboard.php');
        }
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "An error occurred during registration. Please try again.";
        header('Location: ../signup.php');
        exit;
    }
} else {
    header('Location: ../signup.php');
    exit;
}

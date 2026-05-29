<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

 $data = json_decode(file_get_contents('php://input'), true);
 $email = trim(strtolower($data['email'] ?? ''));
 $password = $data['password'] ?? '';

if (!$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Email dan kata sandi wajib diisi!']);
    exit;
}

 $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
 $stmt->execute([$email]);
 $user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => 'Email atau kata sandi salah!']);
    exit;
}

 $_SESSION['user_id'] = $user['id'];
 $_SESSION['user_name'] = $user['nama_lengkap'];
 $_SESSION['user_email'] = $user['email'];
 $_SESSION['user_role'] = $user['role'];

echo json_encode(['success' => true, 'message' => 'Selamat datang, ' . $user['nama_lengkap'] . '!']);
?>
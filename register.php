<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

 $data = json_decode(file_get_contents('php://input'), true);
 $nama_lengkap = trim($data['nama_lengkap'] ?? '');
 $email = trim(strtolower($data['email'] ?? ''));
 $password = $data['password'] ?? '';

if (!$nama_lengkap || !$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi!']);
    exit;
}

if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Kata sandi minimal 8 karakter!']);
    exit;
}

 $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
 $stmt->execute([$email]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Email sudah terdaftar! Silakan gunakan email lain.']);
    exit;
}

 $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
 $stmt = $pdo->prepare("INSERT INTO users (nama_lengkap, email, password) VALUES (?, ?, ?)");
 $stmt->execute([$nama_lengkap, $email, $hashedPassword]);

 $userId = $pdo->lastInsertId();

 $_SESSION['user_id'] = $userId;
 $_SESSION['user_name'] = $nama_lengkap;
 $_SESSION['user_email'] = $email;
 $_SESSION['user_role'] = 'user';

echo json_encode(['success' => true, 'message' => 'Registrasi berhasil! Selamat datang di Web Edukasi Ortopedi.']);
?>
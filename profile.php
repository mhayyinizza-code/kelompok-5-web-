<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require 'db.php';

$user = [
    'id' => $_SESSION['user_id'],
    'nama_lengkap' => $_SESSION['user_name'] ?? 'User',
    'email' => $_SESSION['user_email'] ?? '',
    'role' => $_SESSION['user_role'] ?? 'user',
];

try {
    $stmt = $pdo->prepare("SELECT id, nama_lengkap, email, role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $dbUser = $stmt->fetch();
    if ($dbUser) {
        $user = $dbUser;
        $_SESSION['user_name'] = $user['nama_lengkap'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
    }
} catch (PDOException $e) {
    // Keep session data available even if the database is temporarily unreachable.
}

$userName = htmlspecialchars($user['nama_lengkap']);
$userEmail = htmlspecialchars($user['email']);
$userRole = htmlspecialchars($user['role']);
$userInitial = htmlspecialchars(strtoupper(substr($user['nama_lengkap'], 0, 1)));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Saya - Web Edukasi Ortopedi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{font-family:'Inter',sans-serif}
    .hero-gradient{background:linear-gradient(135deg,#082F49 0%,#0C4A6E 40%,#0369A1 100%)}
    .btn-primary{background:linear-gradient(135deg,#F97316,#EA580C);transition:all .3s}.btn-primary:hover{background:linear-gradient(135deg,#FB923C,#F97316);transform:translateY(-1px);box-shadow:0 8px 20px -4px rgba(249,115,22,.4)}
  </style>
</head>
<body class="bg-slate-50 min-h-screen">
  <header class="sticky top-0 z-20 bg-white/80 backdrop-blur-lg border-b border-slate-200/60">
    <div class="max-w-4xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
      <a href="dashboard.php" class="flex items-center gap-3 text-sky-950 font-semibold">
        <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center shadow-lg"><i data-lucide="bone" class="w-5 h-5 text-white"></i></span>
        <span>OrtoEdu</span>
      </a>
      <div class="flex items-center gap-2">
        <a href="dashboard.php" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 text-sm hover:bg-slate-100 transition-colors flex items-center gap-2"><i data-lucide="layout-dashboard" class="w-4 h-4"></i><span class="hidden sm:inline">Dashboard</span></a>
        <a href="logout.php" class="btn-primary px-4 py-2 rounded-xl text-white text-sm font-medium flex items-center gap-2"><i data-lucide="log-out" class="w-4 h-4"></i><span class="hidden sm:inline">Keluar</span></a>
      </div>
    </div>
  </header>

  <main class="max-w-4xl mx-auto px-6 py-8">
    <section class="hero-gradient rounded-2xl p-8 mb-6 relative overflow-hidden">
      <div class="absolute inset-0" style="background-image:radial-gradient(rgba(255,255,255,.07) 1px,transparent 1px);background-size:24px 24px"></div>
      <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center gap-5">
        <div class="w-20 h-20 rounded-2xl bg-white/10 flex items-center justify-center text-orange-300 text-3xl font-bold"><?php echo $userInitial; ?></div>
        <div>
          <p class="text-sky-200 text-sm mb-1">Profil Pengguna</p>
          <h1 class="text-2xl md:text-3xl font-bold text-white"><?php echo $userName; ?></h1>
          <p class="text-sky-200/80 mt-1"><?php echo $userEmail; ?></p>
        </div>
      </div>
    </section>

    <section class="grid md:grid-cols-3 gap-4 mb-6">
      <div class="bg-white rounded-2xl p-5 border border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center mb-3"><i data-lucide="badge-check" class="w-5 h-5 text-orange-500"></i></div>
        <div class="text-xs text-slate-400 mb-1">Status Akun</div>
        <div class="font-semibold text-sky-950">Aktif</div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-sky-100 flex items-center justify-center mb-3"><i data-lucide="shield" class="w-5 h-5 text-sky-600"></i></div>
        <div class="text-xs text-slate-400 mb-1">Role</div>
        <div class="font-semibold text-sky-950 capitalize"><?php echo $userRole; ?></div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center mb-3"><i data-lucide="book-open" class="w-5 h-5 text-emerald-600"></i></div>
        <div class="text-xs text-slate-400 mb-1">Akses Materi</div>
        <div class="font-semibold text-sky-950">40 Materi</div>
      </div>
    </section>

    <section class="bg-white rounded-2xl border border-slate-100 p-6">
      <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center"><i data-lucide="user" class="w-5 h-5 text-purple-600"></i></div>
        <div>
          <h2 class="text-lg font-bold text-sky-950">Detail Akun</h2>
          <p class="text-slate-400 text-xs">Data akun yang digunakan untuk login</p>
        </div>
      </div>
      <div class="divide-y divide-slate-100">
        <div class="py-3 grid sm:grid-cols-3 gap-1"><span class="text-sm text-slate-400">Nama Lengkap</span><span class="sm:col-span-2 text-sm font-medium text-sky-950"><?php echo $userName; ?></span></div>
        <div class="py-3 grid sm:grid-cols-3 gap-1"><span class="text-sm text-slate-400">Email</span><span class="sm:col-span-2 text-sm font-medium text-sky-950"><?php echo $userEmail; ?></span></div>
        <div class="py-3 grid sm:grid-cols-3 gap-1"><span class="text-sm text-slate-400">Role</span><span class="sm:col-span-2 text-sm font-medium text-sky-950 capitalize"><?php echo $userRole; ?></span></div>
      </div>
    </section>
  </main>

  <script>
    lucide.createIcons();
  </script>
</body>
</html>

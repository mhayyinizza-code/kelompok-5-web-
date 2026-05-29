<?php
session_start();
// Jika belum login, tendang ke halaman awal
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
 $userName = htmlspecialchars($_SESSION['user_name']);
 $userEmail = htmlspecialchars($_SESSION['user_email']);
 $userRole = htmlspecialchars($_SESSION['user_role'] ?? 'user');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Web Edukasi Ortopedi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{font-family:'Inter',sans-serif}
    @keyframes fadeInUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
    .animate-fadeInUp{animation:fadeInUp .6s ease-out forwards}
    .delay-1{animation-delay:.1s}.delay-2{animation-delay:.2s}.delay-3{animation-delay:.3s}.delay-4{animation-delay:.4s}
    .hero-gradient{background:linear-gradient(135deg,#082F49 0%,#0C4A6E 40%,#0369A1 100%)}
    .text-gradient{background:linear-gradient(135deg,#F97316,#FB923C);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
    .sidebar{background:#082F49}.sidebar-link{transition:all .2s}.sidebar-link:hover,.sidebar-link.active{background:rgba(255,255,255,.1);color:#fff}.sidebar-link.active{border-right:3px solid #F97316}
    .content-card{transition:all .3s}.content-card:hover{transform:translateY(-4px);box-shadow:0 20px 40px -12px rgba(0,0,0,.1)}
    .btn-primary{background:linear-gradient(135deg,#F97316,#EA580C);transition:all .3s}.btn-primary:hover{background:linear-gradient(135deg,#FB923C,#F97316);transform:translateY(-1px);box-shadow:0 8px 20px -4px rgba(249,115,22,.4)}
    .accordion-content{max-height:0;overflow:hidden;transition:max-height .4s ease-out}.accordion-content.open{max-height:1000px}
    .accordion-icon{transition:transform .3s}.accordion-icon.rotated{transform:rotate(180deg)}
    .sidebar-overlay{opacity:0;pointer-events:none;transition:opacity .3s}.sidebar-overlay.active{opacity:1;pointer-events:all}
    @media(max-width:1023px){.sidebar-wrapper{transform:translateX(-100%);transition:transform .3s}.sidebar-wrapper.active{transform:translateX(0)}}
    ::-webkit-scrollbar{width:6px}::-webkit-scrollbar-track{background:#F1F5F9}::-webkit-scrollbar-thumb{background:#94A3B8;border-radius:3px}
  </style>
</head>
<body class="bg-slate-50 min-h-screen">

  <!-- SIDEBAR OVERLAY -->
  <div id="sidebarOverlay" class="sidebar-overlay fixed inset-0 z-30 bg-black/50 lg:hidden" onclick="closeSidebar()"></div>

  <!-- SIDEBAR -->
  <aside id="sidebarWrapper" class="sidebar-wrapper fixed top-0 left-0 bottom-0 z-40 w-72 sidebar flex flex-col lg:translate-x-0">
    <div class="p-6 border-b border-white/10">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center shadow-lg"><i data-lucide="bone" class="w-5 h-5 text-white"></i></div>
        <div><span class="text-white font-semibold text-lg">OrtoEdu</span><span class="block text-sky-300/60 text-xs">Dashboard</span></div>
      </div>
    </div>
    <nav class="flex-1 py-4 overflow-y-auto">
      <div class="px-4 mb-2"><span class="text-sky-300/40 text-[10px] font-semibold uppercase tracking-widest">Menu Utama</span></div>
      <a href="#pengertian" onclick="scrollToSection('pengertian')" class="sidebar-link active flex items-center gap-3 px-6 py-3 text-sky-200/70 text-sm"><i data-lucide="book-open" class="w-5 h-5"></i>Pengertian Ortopedi</a>
      <a href="#sejarah" onclick="scrollToSection('sejarah')" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sky-200/70 text-sm"><i data-lucide="clock" class="w-5 h-5"></i>Sejarah Ortopedi</a>
      <a href="#cabang" onclick="scrollToSection('cabang')" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sky-200/70 text-sm"><i data-lucide="git-branch" class="w-5 h-5"></i>Cabang Ilmu</a>
      <a href="#anatomi" onclick="scrollToSection('anatomi')" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sky-200/70 text-sm"><i data-lucide="scan" class="w-5 h-5"></i>Anatomi Tulang</a>
      <a href="#penyakit" onclick="scrollToSection('penyakit')" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sky-200/70 text-sm"><i data-lucide="heart-pulse" class="w-5 h-5"></i>Penyakit Umum</a>
      <a href="#diagnosis" onclick="scrollToSection('diagnosis')" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sky-200/70 text-sm"><i data-lucide="stethoscope" class="w-5 h-5"></i>Diagnosis</a>
      <div class="px-4 mt-6 mb-2"><span class="text-sky-300/40 text-[10px] font-semibold uppercase tracking-widest">Lainnya</span></div>
      <a href="#quiz" onclick="scrollToSection('quiz')" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sky-200/70 text-sm"><i data-lucide="clipboard-check" class="w-5 h-5"></i>Quiz Interaktif</a>
      <a href="#referensi" onclick="scrollToSection('referensi')" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sky-200/70 text-sm"><i data-lucide="library" class="w-5 h-5"></i>Referensi</a>
      <a href="profile.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sky-200/70 text-sm"><i data-lucide="user-circle" class="w-5 h-5"></i>Profil Saya</a>
      <a href="tim.html" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sky-200/70 text-sm"><i data-lucide="users" class="w-5 h-5"></i>Tim Pengembang</a>
      
    </nav>
    <div class="p-4 border-t border-white/10">
      <div class="flex items-center gap-3 px-2 mb-3">
        <div class="w-9 h-9 rounded-full bg-orange-500/20 flex items-center justify-center text-orange-400 font-bold text-sm"><?php echo strtoupper(substr($userName,0,1)); ?></div>
        <div class="flex-1 min-w-0"><div class="text-white text-sm font-medium truncate"><?php echo $userName; ?></div><div class="text-sky-300/50 text-xs truncate"><?php echo $userEmail; ?></div></div>
      </div>
      <div class="grid grid-cols-2 gap-2">
        <a href="profile.php" class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-white/10 text-sky-200/70 text-sm hover:bg-white/5 hover:text-white transition-all"><i data-lucide="user" class="w-4 h-4"></i>Profil</a>
        <a href="logout.php" class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-white/10 text-sky-200/70 text-sm hover:bg-white/5 hover:text-white transition-all"><i data-lucide="log-out" class="w-4 h-4"></i>Keluar</a>
      </div>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="lg:ml-72 min-h-screen">
    <!-- Top Bar -->
    <header class="sticky top-0 z-20 bg-white/80 backdrop-blur-lg border-b border-slate-200/60">
      <div class="flex items-center justify-between px-6 py-4">
        <div class="flex items-center gap-4">
          <button onclick="openSidebar()" class="lg:hidden p-2 rounded-lg hover:bg-slate-100"><i data-lucide="menu" class="w-5 h-5 text-slate-600"></i></button>
          <div><h1 class="text-lg font-semibold text-sky-950">Dashboard Edukasi</h1><p class="text-slate-400 text-xs">Web Edukasi Ortopedi</p></div>
        </div>
        <div class="flex items-center gap-3">
          <a href="profile.php" class="hidden sm:flex items-center gap-2 bg-orange-50 px-4 py-2 rounded-full hover:bg-orange-100 transition-colors"><i data-lucide="user-circle" class="w-4 h-4 text-orange-500"></i><span class="text-orange-700 text-sm font-medium">Lihat Profil</span></a>
          <a href="logout.php" class="btn-primary px-5 py-2 rounded-xl text-white text-sm font-medium flex items-center gap-2"><i data-lucide="log-out" class="w-4 h-4"></i><span class="hidden sm:inline">Keluar</span></a>
        </div>
      </div>
    </header>

    <div class="px-6 py-8 max-w-5xl">

      <!-- Welcome -->
      <div class="hero-gradient rounded-2xl p-8 mb-8 relative overflow-hidden animate-fadeInUp">
        <div class="absolute inset-0" style="background-image:radial-gradient(rgba(255,255,255,.07) 1px,transparent 1px);background-size:24px 24px"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
          <div>
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-2">Selamat Datang, <span class="text-gradient"><?php echo $userName; ?></span>! 👋</h2>
            <p class="text-sky-200/80 text-base max-w-xl">Mulai perjalanan belajarmu di dunia ortopedi. Pilih topik di sidebar atau mulai dari pengertian dasar di bawah.</p>
          </div>
          <div class="flex-shrink-0"><div class="w-20 h-20 rounded-2xl bg-white/10 flex items-center justify-center"><i data-lucide="graduation-cap" class="w-10 h-10 text-orange-400"></i></div></div>
        </div>
      </div>

      <!-- Stats -->
      <div class="grid sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 border border-slate-100 content-card animate-fadeInUp delay-1"><div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center mb-3"><i data-lucide="book-open" class="w-5 h-5 text-orange-500"></i></div><div class="text-2xl font-bold text-sky-950">8</div><div class="text-slate-400 text-xs mt-1">Topik Aktif</div></div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 content-card animate-fadeInUp delay-2"><div class="w-10 h-10 rounded-xl bg-sky-100 flex items-center justify-center mb-3"><i data-lucide="file-text" class="w-5 h-5 text-sky-600"></i></div><div class="text-2xl font-bold text-sky-950">40</div><div class="text-slate-400 text-xs mt-1">Materi Tersedia</div></div>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-slate-100 mb-10 animate-fadeInUp delay-3">
        <div class="flex items-center gap-3 mb-4"><div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center"><i data-lucide="list-checks" class="w-5 h-5 text-emerald-600"></i></div><div><h2 class="text-base font-bold text-sky-950">Ringkasan Materi</h2><p class="text-slate-400 text-xs">Total dihitung dari isi dashboard yang tersedia</p></div></div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
          <div class="rounded-xl bg-slate-50 border border-slate-100 p-3"><span class="font-semibold text-sky-950">Pengertian</span><span class="block text-slate-500 text-xs mt-1">2 materi</span></div>
          <div class="rounded-xl bg-slate-50 border border-slate-100 p-3"><span class="font-semibold text-sky-950">Sejarah</span><span class="block text-slate-500 text-xs mt-1">4 materi</span></div>
          <div class="rounded-xl bg-slate-50 border border-slate-100 p-3"><span class="font-semibold text-sky-950">Cabang Ilmu</span><span class="block text-slate-500 text-xs mt-1">8 materi</span></div>
          <div class="rounded-xl bg-slate-50 border border-slate-100 p-3"><span class="font-semibold text-sky-950">Anatomi</span><span class="block text-slate-500 text-xs mt-1">6 materi</span></div>
          <div class="rounded-xl bg-slate-50 border border-slate-100 p-3"><span class="font-semibold text-sky-950">Penyakit</span><span class="block text-slate-500 text-xs mt-1">6 materi</span></div>
          <div class="rounded-xl bg-slate-50 border border-slate-100 p-3"><span class="font-semibold text-sky-950">Diagnosis</span><span class="block text-slate-500 text-xs mt-1">6 materi</span></div>
          <div class="rounded-xl bg-slate-50 border border-slate-100 p-3"><span class="font-semibold text-sky-950">Quiz</span><span class="block text-slate-500 text-xs mt-1">5 soal</span></div>
          <div class="rounded-xl bg-slate-50 border border-slate-100 p-3"><span class="font-semibold text-sky-950">Referensi</span><span class="block text-slate-500 text-xs mt-1">3 sumber</span></div>
        </div>
      </div>

      <!-- PENGERTIAN -->
      <section id="pengertian" class="mb-12 animate-fadeInUp">
        <div class="bg-white rounded-2xl border border-slate-100 p-8">
          <div class="flex items-center gap-3 mb-6"><div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center"><i data-lucide="book-open" class="w-5 h-5 text-orange-500"></i></div><div><h2 class="text-xl font-bold text-sky-950">Pengertian Ortopedi</h2><p class="text-slate-400 text-xs">Modul 1 • Dasar-Dasar Ortopedi</p></div></div>
          <div class="text-slate-600 leading-relaxed space-y-4">
            <p class="text-lg"><strong class="text-sky-950">Ortopedi</strong> (dari bahasa Yunani: <em>orthos</em> = lurus, <em>paidion</em> = anak) adalah cabang ilmu kedokteran yang berfokus pada diagnosis, perawatan, pencegahan, dan rehabilitasi gangguan serta cedera pada sistem muskuloskeletal.</p>
            <div class="bg-sky-50 border-l-4 border-sky-500 rounded-r-xl p-5 my-6"><div class="flex items-start gap-3"><i data-lucide="info" class="w-5 h-5 text-sky-500 mt-0.5 flex-shrink-0"></i><div><p class="font-semibold text-sky-900 text-sm mb-1">Tahukah Kamu?</p><p class="text-sky-700 text-sm">Kata "ortopedi" pertama kali dicetuskan oleh Nicolas Andry pada tahun 1741 dalam bukunya <em>L'Orthopédie</em>.</p></div></div></div>
            <p>Dokter yang spesialis di bidang ini disebut <strong class="text-sky-950">Ahli Bedah Ortopedi</strong>. Mereka menangani berbagai kondisi mulai dari cedera olahraga hingga tumor tulang.</p>
            <h3 class="text-lg font-semibold text-sky-950 mt-8 mb-3">Ruang Lingkup Ortopedi</h3>
            <div class="grid md:grid-cols-2 gap-4">
              <div class="bg-slate-50 rounded-xl p-4 border border-slate-100"><div class="flex items-center gap-2 mb-2"><div class="w-2 h-2 rounded-full bg-orange-400"></div><span class="font-semibold text-sky-950 text-sm">Trauma Muskuloskeletal</span></div><p class="text-slate-500 text-sm">Patah tulang, dislokasi sendi, cedera jaringan lunak</p></div>
              <div class="bg-slate-50 rounded-xl p-4 border border-slate-100"><div class="flex items-center gap-2 mb-2"><div class="w-2 h-2 rounded-full bg-sky-400"></div><span class="font-semibold text-sky-950 text-sm">Kelainan Bawaan</span></div><p class="text-slate-500 text-sm">Clubfoot, DDH, scoliosis kongenital</p></div>
              <div class="bg-slate-50 rounded-xl p-4 border border-slate-100"><div class="flex items-center gap-2 mb-2"><div class="w-2 h-2 rounded-full bg-emerald-400"></div><span class="font-semibold text-sky-950 text-sm">Penyakit Degeneratif</span></div><p class="text-slate-500 text-sm">Osteoarthritis, osteoporosis, HNP</p></div>
              <div class="bg-slate-50 rounded-xl p-4 border border-slate-100"><div class="flex items-center gap-2 mb-2"><div class="w-2 h-2 rounded-full bg-purple-400"></div><span class="font-semibold text-sky-950 text-sm">Onkologi Ortopedi</span></div><p class="text-slate-500 text-sm">Tumor tulang primer dan metastasis</p></div>
            </div>
          </div>
        </div>
      </section>

      <!-- SEJARAH -->
      <section id="sejarah" class="mb-12">
        <div class="bg-white rounded-2xl border border-slate-100 p-8">
          <div class="flex items-center gap-3 mb-6"><div class="w-10 h-10 rounded-xl bg-sky-100 flex items-center justify-center"><i data-lucide="clock" class="w-5 h-5 text-sky-600"></i></div><div><h2 class="text-xl font-bold text-sky-950">Sejarah Ortopedi</h2><p class="text-slate-400 text-xs">Perjalanan ilmu ortopedi dari masa ke masa</p></div></div>
          <div class="relative border-l-2 border-orange-200 ml-4 space-y-8">
            <div class="relative pl-8"><div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-orange-400 border-4 border-orange-100"></div><div class="bg-slate-50 rounded-xl p-5 border border-slate-100"><span class="text-orange-500 text-xs font-bold">1741</span><h4 class="font-semibold text-sky-950 mt-1">Nicolas Andry — L'Orthopédie</h4><p class="text-slate-500 text-sm mt-1">Istilah "ortopedi" pertama kali digunakan. Logo pohon melengkung yang diikat pada tiang menjadi simbol ortopedi hingga kini.</p></div></div>
            <div class="relative pl-8"><div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-sky-400 border-4 border-sky-100"></div><div class="bg-slate-50 rounded-xl p-5 border border-slate-100"><span class="text-sky-500 text-xs font-bold">1890s</span><h4 class="font-semibold text-sky-950 mt-1">Era Operasi Modern</h4><p class="text-slate-500 text-sm mt-1">Penemuan anestesi, antisepsis, dan sinar-X oleh Wilhelm Röntgen merevolusi diagnosis tulang.</p></div></div>
            <div class="relative pl-8"><div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-emerald-400 border-4 border-emerald-100"></div><div class="bg-slate-50 rounded-xl p-5 border border-slate-100"><span class="text-emerald-500 text-xs font-bold">1960s</span><h4 class="font-semibold text-sky-950 mt-1">Arthroplasti Total</h4><p class="text-slate-500 text-sm mt-1">Sir John Charnley mempelopori penggantian sendi pinggul total, mengubah kehidupan jutaan pasien.</p></div></div>
            <div class="relative pl-8"><div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-purple-400 border-4 border-purple-100"></div><div class="bg-slate-50 rounded-xl p-5 border border-slate-100"><span class="text-purple-500 text-xs font-bold">2000an — Sekarang</span><h4 class="font-semibold text-sky-950 mt-1">Era Digital & Minimally Invasive</h4><p class="text-slate-500 text-sm mt-1">Navigasi komputer, robotik, arthroscopy, dan 3D printing merevolusi presisi pembedahan ortopedi.</p></div></div>
          </div>
        </div>
      </section>

      <!-- CABANG -->
      <section id="cabang" class="mb-12">
        <div class="bg-white rounded-2xl border border-slate-100 p-8">
          <div class="flex items-center gap-3 mb-6"><div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center"><i data-lucide="git-branch" class="w-5 h-5 text-emerald-600"></i></div><div><h2 class="text-xl font-bold text-sky-950">Cabang Ilmu Ortopedi</h2></div></div>
          <div class="grid sm:grid-cols-2 gap-4">
            <div href="traumatologi.html" class="content-card group bg-slate-50 rounded-xl p-5 border border-slate-100 cursor-pointer"><div class="flex items-start gap-3"><div class="w-10 h-10 rounded-lg bg-orange-100 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform"><i data-lucide="bone" class="w-5 h-5 text-orange-500"></i></div><div><h4 class="font-semibold text-sky-950 text-sm">Traumatologi</h4><p class="text-slate-500 text-xs mt-1">Fraktur, dislokasi, cedera akibat trauma</p></div></div></div>
            <div class="content-card group bg-slate-50 rounded-xl p-5 border border-slate-100 cursor-pointer"><div class="flex items-start gap-3"><div class="w-10 h-10 rounded-lg bg-sky-100 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform"><i data-lucide="baby" class="w-5 h-5 text-sky-500"></i></div><div><h4 class="font-semibold text-sky-950 text-sm">Ortopedi Anak</h4><p class="text-slate-500 text-xs mt-1">DDH, clubfoot, scoliosis anak</p></div></div></div>
            <div class="content-card group bg-slate-50 rounded-xl p-5 border border-slate-100 cursor-pointer"><div class="flex items-start gap-3"><div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform"><i data-lucide="activity" class="w-5 h-5 text-emerald-500"></i></div><div><h4 class="font-semibold text-sky-950 text-sm">Ortopedi Olahraga</h4><p class="text-slate-500 text-xs mt-1">Cedera ACL, rotator cuff</p></div></div></div>
            <div class="content-card group bg-slate-50 rounded-xl p-5 border border-slate-100 cursor-pointer"><div class="flex items-start gap-3"><div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform"><i data-lucide="disc" class="w-5 h-5 text-purple-500"></i></div><div><h4 class="font-semibold text-sky-950 text-sm">Spine (Tulang Belakang)</h4><p class="text-slate-500 text-xs mt-1">HNP, spinal stenosis, spondylolisthesis</p></div></div></div>
            <div class="content-card group bg-slate-50 rounded-xl p-5 border border-slate-100 cursor-pointer"><div class="flex items-start gap-3"><div class="w-10 h-10 rounded-lg bg-rose-100 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform"><i data-lucide="circle-dot" class="w-5 h-5 text-rose-500"></i></div><div><h4 class="font-semibold text-sky-950 text-sm">Onkologi Ortopedi</h4><p class="text-slate-500 text-xs mt-1">Tumor tulang primer, metastasis</p></div></div></div>
            <div class="content-card group bg-slate-50 rounded-xl p-5 border border-slate-100 cursor-pointer"><div class="flex items-start gap-3"><div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform"><i data-lucide="hand" class="w-5 h-5 text-amber-600"></i></div><div><h4 class="font-semibold text-sky-950 text-sm">Bedah Tangan</h4><p class="text-slate-500 text-xs mt-1">Carpal tunnel, tendon injury</p></div></div></div>
            <div class="content-card group bg-slate-50 rounded-xl p-5 border border-slate-100 cursor-pointer"><div class="flex items-start gap-3"><div class="w-10 h-10 rounded-lg bg-teal-100 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform"><i data-lucide="footprints" class="w-5 h-5 text-teal-600"></i></div><div><h4 class="font-semibold text-sky-950 text-sm">Bedah Kaki & Pergelangan</h4><p class="text-slate-500 text-xs mt-1">Bunion, ankle instability</p></div></div></div>
            <div class="content-card group bg-slate-50 rounded-xl p-5 border border-slate-100 cursor-pointer"><div class="flex items-start gap-3"><div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform"><i data-lucide="cog" class="w-5 h-5 text-indigo-500"></i></div><div><h4 class="font-semibold text-sky-950 text-sm">Artroplasti (Joint Replacement)</h4><p class="text-slate-500 text-xs mt-1">Penggantian sendi pinggul, lutut, bahu</p></div></div></div>
          </div>
        </div>
      </section>

      <!-- ANATOMI -->
      <section id="anatomi" class="mb-12">
        <div class="bg-white rounded-2xl border border-slate-100 p-8">
          <div class="flex items-center gap-3 mb-6"><div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center"><i data-lucide="scan" class="w-5 h-5 text-purple-600"></i></div><div><h2 class="text-xl font-bold text-sky-950">Anatomi Tulang Manusia</h2></div></div>
          <div class="text-slate-600 leading-relaxed space-y-4">
            <p>Tubuh manusia dewasa memiliki <strong class="text-sky-950">206 tulang</strong> yang membentuk sistem rangka. Tulang berfungsi sebagai penopang tubuh, pelindung organ vital, tempat melekatnya otot, dan reservoir mineral.</p>
            <div class="space-y-3">
              <div class="border border-slate-200 rounded-xl overflow-hidden"><button onclick="toggleAccordion(this)" class="w-full flex items-center justify-between p-4 text-left hover:bg-slate-50"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center"><span class="text-orange-500 font-bold text-xs">1</span></div><span class="font-semibold text-sky-950 text-sm">Tulang Panjang (Long Bones)</span></div><i data-lucide="chevron-down" class="w-5 h-5 text-slate-400 accordion-icon"></i></button><div class="accordion-content"><div class="px-4 pb-4 text-sm text-slate-500 space-y-2"><p>Berdiafisis (batang) dan epifisis (ujung).</p><p><strong class="text-slate-700">Contoh:</strong> Femur, tibia, humerus, radius, ulna, falang</p><div class="bg-orange-50 p-3 rounded-lg text-orange-700 text-xs">💡 Femur adalah tulang terpanjang dan terkuat di tubuh manusia.</div></div></div></div>
              <div class="border border-slate-200 rounded-xl overflow-hidden"><button onclick="toggleAccordion(this)" class="w-full flex items-center justify-between p-4 text-left hover:bg-slate-50"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-lg bg-sky-100 flex items-center justify-center"><span class="text-sky-500 font-bold text-xs">2</span></div><span class="font-semibold text-sky-950 text-sm">Tulang Pendek (Short Bones)</span></div><i data-lucide="chevron-down" class="w-5 h-5 text-slate-400 accordion-icon"></i></button><div class="accordion-content"><div class="px-4 pb-4 text-sm text-slate-500 space-y-2"><p>Berukuran hampir sama panjang, lebar, dan tebalnya.</p><p><strong class="text-slate-700">Contoh:</strong> Karpal (pergelangan tangan), tarsal (pergelangan kaki)</p></div></div></div>
              <div class="border border-slate-200 rounded-xl overflow-hidden"><button onclick="toggleAccordion(this)" class="w-full flex items-center justify-between p-4 text-left hover:bg-slate-50"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center"><span class="text-emerald-500 font-bold text-xs">3</span></div><span class="font-semibold text-sky-950 text-sm">Tulang Pipih (Flat Bones)</span></div><i data-lucide="chevron-down" class="w-5 h-5 text-slate-400 accordion-icon"></i></button><div class="accordion-content"><div class="px-4 pb-4 text-sm text-slate-500 space-y-2"><p>Tulang tipis dan melengkung. Pelindung organ vital.</p><p><strong class="text-slate-700">Contoh:</strong> Tengkorak, skapula, sternum, iga, pelvis</p></div></div></div>
              <div class="border border-slate-200 rounded-xl overflow-hidden"><button onclick="toggleAccordion(this)" class="w-full flex items-center justify-between p-4 text-left hover:bg-slate-50"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center"><span class="text-purple-500 font-bold text-xs">4</span></div><span class="font-semibold text-sky-950 text-sm">Tulang Irregular & Sesamoid</span></div><i data-lucide="chevron-down" class="w-5 h-5 text-slate-400 accordion-icon"></i></button><div class="accordion-content"><div class="px-4 pb-4 text-sm text-slate-500 space-y-2"><p><strong class="text-slate-700">Irregular:</strong> Vertebra, sakrum, koksigus</p><p><strong class="text-slate-700">Sesamoid:</strong> Patela (tulang lutut)</p></div></div></div>
            </div>
            <div class="grid md:grid-cols-2 gap-4 mt-6">
              <div class="bg-gradient-to-br from-sky-50 to-white rounded-xl p-5 border border-sky-100"><h4 class="font-semibold text-sky-900 mb-2">🦴 Aksial (80 tulang)</h4><ul class="text-sm text-slate-500 space-y-1.5"><li>• Tengkorak (22)</li><li>• Tulang belakang (26)</li><li>• Thorax (sternum + 24 iga)</li></ul></div>
              <div class="bg-gradient-to-br from-orange-50 to-white rounded-xl p-5 border border-orange-100"><h4 class="font-semibold text-orange-900 mb-2">🦴 Apendikular (126 tulang)</h4><ul class="text-sm text-slate-500 space-y-1.5"><li>• Ekstremitas atas (64)</li><li>• Ekstremitas bawah (62)</li><li>• Gelang bahu & panggul</li></ul></div>
            </div>
          </div>
        </div>
      </section>

      <!-- PENYAKIT -->
      <section id="penyakit" class="mb-12">
        <div class="bg-white rounded-2xl border border-slate-100 p-8">
          <div class="flex items-center gap-3 mb-6"><div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center"><i data-lucide="heart-pulse" class="w-5 h-5 text-rose-500"></i></div><div><h2 class="text-xl font-bold text-sky-950">Penyakit & Gangguan Umum</h2></div></div>
          <div class="grid md:grid-cols-2 gap-4">
            <div class="content-card bg-white rounded-xl p-5 border border-slate-200 hover:border-orange-200"><div class="flex items-center gap-2 mb-3"><span class="w-7 h-7 rounded-full bg-red-100 flex items-center justify-center text-red-500 text-xs font-bold">1</span><h4 class="font-semibold text-sky-950 text-sm">Osteoarthritis</h4></div><p class="text-slate-500 text-xs">Peradangan sendi degeneratif akibat ausnya kartilago. Gejala: nyeri, kaku, pembengkakan.</p><div class="mt-3 flex items-center gap-2"><span class="px-2 py-0.5 rounded-full bg-red-50 text-red-600 text-[10px] font-medium">Degeneratif</span></div></div>
            <div class="content-card bg-white rounded-xl p-5 border border-slate-200 hover:border-orange-200"><div class="flex items-center gap-2 mb-3"><span class="w-7 h-7 rounded-full bg-orange-100 flex items-center justify-center text-orange-500 text-xs font-bold">2</span><h4 class="font-semibold text-sky-950 text-sm">Fraktur (Patah Tulang)</h4></div><p class="text-slate-500 text-xs">Diskontinuitas struktur tulang akibat trauma. Tipe: transversal, oblik, spiral, komunitif.</p><div class="mt-3 flex items-center gap-2"><span class="px-2 py-0.5 rounded-full bg-orange-50 text-orange-600 text-[10px] font-medium">Trauma</span></div></div>
            <div class="content-card bg-white rounded-xl p-5 border border-slate-200 hover:border-sky-200"><div class="flex items-center gap-2 mb-3"><span class="w-7 h-7 rounded-full bg-sky-100 flex items-center justify-center text-sky-500 text-xs font-bold">3</span><h4 class="font-semibold text-sky-950 text-sm">Osteoporosis</h4></div><p class="text-slate-500 text-xs">Penurunan densitas tulang sehingga tulang rapuh. Risiko tinggi wanita pascamenopause.</p><div class="mt-3 flex items-center gap-2"><span class="px-2 py-0.5 rounded-full bg-sky-50 text-sky-600 text-[10px] font-medium">Metabolik</span></div></div>
            <div class="content-card bg-white rounded-xl p-5 border border-slate-200 hover:border-purple-200"><div class="flex items-center gap-2 mb-3"><span class="w-7 h-7 rounded-full bg-purple-100 flex items-center justify-center text-purple-500 text-xs font-bold">4</span><h4 class="font-semibold text-sky-950 text-sm">Hernia Nukleus Pulposus</h4></div><p class="text-slate-500 text-xs">Penjepitan saraf akibat diskus intervertebralis keluar posisinya. Sering di L4-L5.</p><div class="mt-3 flex items-center gap-2"><span class="px-2 py-0.5 rounded-full bg-purple-50 text-purple-600 text-[10px] font-medium">Spine</span></div></div>
            <div class="content-card bg-white rounded-xl p-5 border border-slate-200 hover:border-emerald-200"><div class="flex items-center gap-2 mb-3"><span class="w-7 h-7 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-500 text-xs font-bold">5</span><h4 class="font-semibold text-sky-950 text-sm">Skoliosis</h4></div><p class="text-slate-500 text-xs">Kelainan lengkung lateral tulang belakang >10°. Bisa idiopatik, kongenital, atau neuromuskular.</p><div class="mt-3 flex items-center gap-2"><span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-medium">Deformitas</span></div></div>
            <div class="content-card bg-white rounded-xl p-5 border border-slate-200 hover:border-amber-200"><div class="flex items-center gap-2 mb-3"><span class="w-7 h-7 rounded-full bg-amber-100 flex items-center justify-center text-amber-500 text-xs font-bold">6</span><h4 class="font-semibold text-sky-950 text-sm">Cedera ACL</h4></div><p class="text-slate-500 text-xs">Robekan ligamen cruciatum anterius lutut, umum pada olahragawan.</p><div class="mt-3 flex items-center gap-2"><span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-600 text-[10px] font-medium">Olahraga</span></div></div>
          </div>
        </div>
      </section>

      <!-- DIAGNOSIS -->
      <section id="diagnosis" class="mb-12">
        <div class="bg-white rounded-2xl border border-slate-100 p-8">
          <div class="flex items-center gap-3 mb-6"><div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center"><i data-lucide="stethoscope" class="w-5 h-5 text-indigo-600"></i></div><div><h2 class="text-xl font-bold text-sky-950">Metode Diagnosis Ortopedi</h2></div></div>
          <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="text-center p-6 bg-slate-50 rounded-xl border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-sky-100 flex items-center justify-center mx-auto mb-3"><i data-lucide="scan-line" class="w-7 h-7 text-sky-600"></i></div><h4 class="font-semibold text-sky-950 text-sm">Sinar-X</h4><p class="text-slate-500 text-xs mt-1">Imaging dasar untuk fraktur dan kelainan tulang</p></div>
            <div class="text-center p-6 bg-slate-50 rounded-xl border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-orange-100 flex items-center justify-center mx-auto mb-3"><i data-lucide="monitor" class="w-7 h-7 text-orange-500"></i></div><h4 class="font-semibold text-sky-950 text-sm">MRI</h4><p class="text-slate-500 text-xs mt-1">Detail jaringan lunak: ligamen, tendon, diskus</p></div>
            <div class="text-center p-6 bg-slate-50 rounded-xl border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center mx-auto mb-3"><i data-lucide="cpu" class="w-7 h-7 text-emerald-600"></i></div><h4 class="font-semibold text-sky-950 text-sm">CT Scan</h4><p class="text-slate-500 text-xs mt-1">Visualisasi 3D detail tulang</p></div>
            <div class="text-center p-6 bg-slate-50 rounded-xl border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-purple-100 flex items-center justify-center mx-auto mb-3"><i data-lucide="waves" class="w-7 h-7 text-purple-500"></i></div><h4 class="font-semibold text-sky-950 text-sm">USG</h4><p class="text-slate-500 text-xs mt-1">Real-time assessment tendon dan cairan sendi</p></div>
            <div class="text-center p-6 bg-slate-50 rounded-xl border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-rose-100 flex items-center justify-center mx-auto mb-3"><i data-lucide="flask-conical" class="w-7 h-7 text-rose-500"></i></div><h4 class="font-semibold text-sky-950 text-sm">Pemeriksaan Darah</h4><p class="text-slate-500 text-xs mt-1">CRP, LED, asam urat, ALP, kalsium</p></div>
            <div class="text-center p-6 bg-slate-50 rounded-xl border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-amber-100 flex items-center justify-center mx-auto mb-3"><i data-lucide="hand" class="w-7 h-7 text-amber-600"></i></div><h4 class="font-semibold text-sky-950 text-sm">Pemeriksaan Fisik</h4><p class="text-slate-500 text-xs mt-1">Inspeksi, palpasi, ROM, tes khusus</p></div>
          </div>
        </div>
      </section>

      <!-- QUIZ -->
      <section id="quiz" class="mb-12">
        <div class="bg-white rounded-2xl border border-slate-100 p-8">
          <div class="flex items-center gap-3 mb-6"><div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center"><i data-lucide="clipboard-check" class="w-5 h-5 text-amber-600"></i></div><div><h2 class="text-xl font-bold text-sky-950">Quiz Interaktif</h2><p class="text-slate-400 text-xs">Uji pemahamanmu tentang dasar-dasar ortopedi</p></div></div>
          <div id="quizContainer" class="space-y-6"></div>
          <div id="quizResult" class="hidden mt-6 p-6 rounded-xl text-center"></div>
        </div>
      </section>

      <!-- REFERENSI -->
      <section id="referensi" class="mb-12">
        <div class="bg-white rounded-2xl border border-slate-100 p-8">
          <div class="flex items-center gap-3 mb-6"><div class="w-10 h-10 rounded-xl bg-teal-100 flex items-center justify-center"><i data-lucide="library" class="w-5 h-5 text-teal-600"></i></div><div><h2 class="text-xl font-bold text-sky-950">Referensi & Sumber Belajar</h2></div></div>
          <div class="space-y-3">
            <div class="flex items-start gap-4 p-4 bg-slate-50 rounded-xl border border-slate-100"><div class="w-10 h-10 rounded-lg bg-sky-100 flex items-center justify-center flex-shrink-0 mt-0.5"><i data-lucide="book" class="w-5 h-5 text-sky-600"></i></div><div><h4 class="font-semibold text-sky-950 text-sm">Campbell's Operative Orthopaedics</h4><p class="text-slate-500 text-xs mt-0.5">Campbell, W.C. et al. — Referensi utama bedah ortopedi, 14th Edition</p></div></div>
            <div class="flex items-start gap-4 p-4 bg-slate-50 rounded-xl border border-slate-100"><div class="w-10 h-10 rounded-lg bg-orange-100 flex items-center justify-center flex-shrink-0 mt-0.5"><i data-lucide="book" class="w-5 h-5 text-orange-500"></i></div><div><h4 class="font-semibold text-sky-950 text-sm">Netter's Orthopaedic Anatomy</h4><p class="text-slate-500 text-xs mt-0.5">Thompson, J.C. — Atlas anatomi ortopedi dengan ilustrasi Netter</p></div></div>
            <div class="flex items-start gap-4 p-4 bg-slate-50 rounded-xl border border-slate-100"><div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0 mt-0.5"><i data-lucide="book" class="w-5 h-5 text-emerald-600"></i></div><div><h4 class="font-semibold text-sky-950 text-sm">AAOS Orthopaedic Knowledge Update</h4><p class="text-slate-500 text-xs mt-0.5">American Academy of Orthopaedic Surgeons — Review komprehensif</p></div></div>
          </div>
        </div>
      </section>

    </div>

    <footer class="bg-sky-950 py-8 px-6 text-center">
      <div class="flex items-center justify-center gap-3 mb-3"><div class="w-8 h-8 rounded-lg bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center"><i data-lucide="bone" class="w-4 h-4 text-white"></i></div><span class="text-white font-semibold">OrtoEdu</span></div>
      <p class="text-slate-400 text-sm">&copy; 2025 OrtoEdu. Web Edukasi Ortopedi.</p>
    </footer>
  </main>

  <!-- TOAST -->
  <div id="toast" class="fixed bottom-6 right-6 z-[200] transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
    <div class="bg-sky-950 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 max-w-sm">
      <div id="toastIcon" class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center flex-shrink-0"></div>
      <div><div id="toastTitle" class="font-semibold text-sm">Berhasil!</div><div id="toastMsg" class="text-sky-200 text-xs mt-0.5">Pesan.</div></div>
    </div>
  </div>

  <script>
    lucide.createIcons();

    function openSidebar(){document.getElementById('sidebarWrapper').classList.add('active');document.getElementById('sidebarOverlay').classList.add('active')}
    function closeSidebar(){document.getElementById('sidebarWrapper').classList.remove('active');document.getElementById('sidebarOverlay').classList.remove('active')}

    function scrollToSection(id){document.getElementById(id).scrollIntoView({behavior:'smooth',block:'start'});document.querySelectorAll('.sidebar-link').forEach(l=>l.classList.remove('active'));event.target.closest('.sidebar-link').classList.add('active');closeSidebar()}

    window.addEventListener('scroll',()=>{const s=['pengertian','sejarah','cabang','anatomi','penyakit','diagnosis','quiz','referensi'];let c='';s.forEach(id=>{const el=document.getElementById(id);if(el&&el.getBoundingClientRect().top<=150)c=id});document.querySelectorAll('.sidebar-link').forEach(l=>{l.classList.remove('active');if(l.getAttribute('href')==='#'+c)l.classList.add('active')})});

    function toggleAccordion(btn){const c=btn.nextElementSibling,i=btn.querySelector('.accordion-icon'),o=c.classList.contains('open');document.querySelectorAll('.accordion-content').forEach(x=>x.classList.remove('open'));document.querySelectorAll('.accordion-icon').forEach(x=>x.classList.remove('rotated'));if(!o){c.classList.add('open');i.classList.add('rotated')}}

    function showToast(t,m,type='success'){const toast=document.getElementById('toast');document.getElementById('toastTitle').textContent=t;document.getElementById('toastMsg').textContent=m;const i=document.getElementById('toastIcon');i.className='w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 '+(type==='success'?'bg-green-500/20':'bg-orange-500/20');i.innerHTML=type==='success'?'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>':'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fb923c" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';toast.classList.remove('translate-y-20','opacity-0','pointer-events-none');toast.classList.add('translate-y-0','opacity-100');setTimeout(()=>{toast.classList.add('translate-y-20','opacity-0','pointer-events-none');toast.classList.remove('translate-y-0','opacity-100')},4000)}

    // QUIZ
    const quizData=[
      {q:"Apa asal kata 'ortopedi' dari bahasa Yunani?",options:["orthos = tulang, paidion = penyakit","orthos = lurus, paidion = anak","orthos = sendi, paidion = tulang","orthos = otot, paidion = tulang"],answer:1},
      {q:"Berapa jumlah tulang pada tubuh manusia dewasa?",options:["180","206","230","256"],answer:1},
      {q:"Siapa yang pertama kali mencetuskan istilah 'ortopedi'?",options:["Hippocrates","Galenus","Nicolas Andry","John Charnley"],answer:2},
      {q:"Femur termasuk jenis tulang apa?",options:["Tulang pendek","Tulang pipih","Tulang panjang","Tulang irregular"],answer:2},
      {q:"Apa metode imaging utama untuk melihat jaringan lunak?",options:["Sinar-X","USG","MRI","CT Scan"],answer:2}
    ];
    let userAnswers={};

    function renderQuiz(){
      const c=document.getElementById('quizContainer');
      c.innerHTML=quizData.map((item,i)=>`
        <div class="p-5 bg-slate-50 rounded-xl border border-slate-100">
          <p class="font-semibold text-sky-950 text-sm mb-4"><span class="text-orange-500">${i+1}.</span> ${item.q}</p>
          <div class="space-y-2">${item.options.map((opt,j)=>`
            <label class="flex items-center gap-3 p-3 rounded-lg bg-white border border-slate-200 cursor-pointer hover:border-orange-300 transition-colors quiz-option" data-q="${i}" data-a="${j}">
              <input type="radio" name="q${i}" value="${j}" onchange="selectAnswer(${i},${j})" class="w-4 h-4 text-orange-500 border-slate-300 focus:ring-orange-400">
              <span class="text-sm text-slate-600">${opt}</span>
            </label>`).join('')}</div>
        </div>`).join('');
      c.innerHTML+=`<div class="text-center"><button onclick="submitQuiz()" class="btn-primary px-8 py-3 rounded-xl text-white font-semibold text-sm shadow-lg inline-flex items-center gap-2">Periksa Jawaban <i data-lucide="check" class="w-4 h-4"></i></button></div>`;
      lucide.createIcons();
    }

    function selectAnswer(q,a){userAnswers[q]=a;document.querySelectorAll(`.quiz-option[data-q="${q}"]`).forEach(o=>{o.classList.remove('border-orange-400','bg-orange-50');o.classList.add('border-slate-200')});const s=document.querySelector(`.quiz-option[data-q="${q}"][data-a="${a}"]`);s.classList.add('border-orange-400','bg-orange-50');s.classList.remove('border-slate-200')}

    function submitQuiz(){
      const total=quizData.length;let correct=0;
      quizData.forEach((item,i)=>{const opts=document.querySelectorAll(`.quiz-option[data-q="${i}"]`);opts.forEach(opt=>{const a=parseInt(opt.dataset.a);opt.classList.remove('border-green-400','bg-green-50','border-red-400','bg-red-50');if(a===item.answer)opt.classList.add('border-green-400','bg-green-50');else if(userAnswers[i]===a&&a!==item.answer)opt.classList.add('border-red-400','bg-red-50')});if(userAnswers[i]===item.answer)correct++});
      const r=document.getElementById('quizResult');r.classList.remove('hidden');const p=Math.round((correct/total)*100),c=p>=80?'emerald':p>=60?'amber':'red';
      r.className=`mt-6 p-6 rounded-xl text-center bg-${c}-50 border border-${c}-200`;
      r.innerHTML=`<div class="w-16 h-16 rounded-full bg-${c}-100 flex items-center justify-center mx-auto mb-3"><span class="text-${c}-600 font-bold text-xl">${correct}/${total}</span></div><h3 class="font-bold text-${c}-700 text-lg">${p>=80?'Luar Biasa! 🎉':p>=60?'Bagus! 👍':'Terus Belajar! 💪'}</h3><p class="text-${c}-600 text-sm mt-1">Skor kamu: ${p}%</p>`;
      document.querySelectorAll('.quiz-option input').forEach(i=>i.disabled=true);
      showToast('Quiz Tuntas!',`Skor: ${correct}/${total} (${p}%)`,p>=60?'success':'error');
    }

    renderQuiz();
  </script>
</body>
</html>

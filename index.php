<?php
session_start();
// Jika sudah login, langsung tendang ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Web Edukasi Ortopedi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{font-family:'Inter',sans-serif}
    @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-20px)}}
    @keyframes fadeInUp{from{opacity:0;transform:translateY(40px)}to{opacity:1;transform:translateY(0)}}
    @keyframes slideInRight{from{opacity:0;transform:translateX(60px)}to{opacity:1;transform:translateX(0)}}
    @keyframes cms-shimmer{0%{background-position:-200% 0}100%{background-position:200% 0}}
    .animate-fadeInUp{animation:fadeInUp 1s ease-out forwards}
    .animate-d1{animation:fadeInUp 1s ease-out .2s forwards;opacity:0}
    .animate-d2{animation:fadeInUp 1s ease-out .4s forwards;opacity:0}
    .animate-d3{animation:fadeInUp 1s ease-out .6s forwards;opacity:0}
    .animate-slideRight{animation:slideInRight 1s ease-out .5s forwards;opacity:0}
    .animate-float{animation:float 6s ease-in-out infinite}
    .animate-float2{animation:float 6s ease-in-out 2s infinite}
    .hero-gradient{background:linear-gradient(135deg,#082F49 0%,#0C4A6E 40%,#0369A1 100%)}
    .glass-card{background:rgba(255,255,255,.08);backdrop-filter:blur(16px);border:1px solid rgba(255,255,255,.12)}
    .text-gradient{background:linear-gradient(135deg,#F97316,#FB923C,#FDBA74);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
    .nav-blur{background:rgba(8,47,73,.85);backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.08)}
    .feature-card{transition:all .4s cubic-bezier(.4,0,.2,1)}.feature-card:hover{transform:translateY(-8px);box-shadow:0 25px 50px -12px rgba(0,0,0,.15)}
    .btn-primary{background:linear-gradient(135deg,#F97316,#EA580C);transition:all .3s}.btn-primary:hover{background:linear-gradient(135deg,#FB923C,#F97316);transform:translateY(-2px);box-shadow:0 10px 25px -5px rgba(249,115,22,.4)}
    .btn-outline{transition:all .3s}.btn-outline:hover{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.5)}
    .skeleton{background:linear-gradient(90deg,#e2e8f0 25%,#f1f5f9 50%,#e2e8f0 75%);background-size:200% 100%;animation:cms-shimmer 1.5s infinite}
    .dot-pattern{background-image:radial-gradient(rgba(255,255,255,.07) 1px,transparent 1px);background-size:24px 24px}
    .mobile-menu{max-height:0;overflow:hidden;transition:max-height .3s ease-out}.mobile-menu.open{max-height:300px}
    .spinner{border:3px solid rgba(255,255,255,.3);border-top:3px solid #fff;border-radius:50%;width:20px;height:20px;animation:spin .8s linear infinite;display:inline-block}
    @keyframes spin{to{transform:rotate(360deg)}}
    ::-webkit-scrollbar{width:6px}::-webkit-scrollbar-track{background:#F1F5F9}::-webkit-scrollbar-thumb{background:#94A3B8;border-radius:3px}
  </style>
</head>
<body class="bg-white text-slate-900 overflow-x-hidden">

  <!-- NAV -->
  <nav class="fixed top-0 left-0 right-0 z-50 nav-blur">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="flex items-center justify-between h-16 lg:h-20">
        <a href="#" class="flex items-center gap-3 group">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform"><i data-lucide="bone" class="w-5 h-5 text-white"></i></div>
          <div><span class="text-white font-semibold text-lg tracking-tight">OrtoEdu</span><span class="hidden sm:inline text-sky-300 text-xs font-medium ml-1.5 px-2 py-0.5 rounded-full bg-sky-500/20">Edukasi</span></div>
        </a>
        <div class="hidden md:flex items-center gap-3">
          <button onclick="openModal('login')" class="btn-outline px-6 py-2.5 rounded-full border border-white/20 text-white text-sm font-medium">Masuk</button>
          <button onclick="openModal('register')" class="btn-primary px-6 py-2.5 rounded-full text-white text-sm font-semibold shadow-lg">Daftar</button>
        </div>
        <button id="menuToggle" class="md:hidden text-white p-2 rounded-lg hover:bg-white/10"><i data-lucide="menu" class="w-6 h-6"></i></button>
      </div>
      <div id="mobileMenu" class="mobile-menu md:hidden">
        <div class="pb-4 pt-2 flex flex-col gap-2">
          <button onclick="openModal('login')" class="btn-outline w-full px-6 py-2.5 rounded-full border border-white/20 text-white text-sm font-medium text-center">Masuk</button>
          <button onclick="openModal('register')" class="btn-primary w-full px-6 py-2.5 rounded-full text-white text-sm font-semibold shadow-lg text-center">Daftar</button>
        </div>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero-gradient relative min-h-screen flex items-center overflow-hidden">
    <div class="absolute inset-0 dot-pattern"></div>
    <div class="absolute top-20 left-10 w-72 h-72 bg-orange-500/10 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-sky-400/10 rounded-full blur-3xl animate-float2"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-sky-500/5 rounded-full blur-3xl"></div>
    <div class="absolute top-32 right-20 w-3 h-3 bg-orange-400 rounded-full opacity-60 animate-float"></div>
    <div class="absolute bottom-40 left-20 w-4 h-4 bg-orange-300 rounded-full opacity-40 animate-float"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 pt-32 pb-20 w-full">
      <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <div class="text-center lg:text-left">
          <div class="animate-fadeInUp inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/15 rounded-full px-4 py-2 mb-8">
            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
            <span class="text-sky-200 text-xs font-medium tracking-wide uppercase">Platform Edukasi Terpercaya</span>
          </div>
          <h1 class="animate-d1 text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-bold text-white leading-tight tracking-tight mb-6">
            Selamat Datang di
            <span class="block mt-2"><span class="text-gradient">Web Edukasi</span></span>
            <span class="block mt-1 text-sky-200">Ortopedi</span>
          </h1>
          <p class="animate-d2 text-slate-300 text-lg lg:text-xl leading-relaxed max-w-xl mx-auto lg:mx-0 mb-10">Pelajari dasar-dasar ilmu ortopedi secara interaktif. Dari anatomi tulang hingga diagnosis gangguan muskuloskeletal, semua dalam satu platform.</p>
          <div class="animate-d3 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
            <button onclick="openModal('register')" class="btn-primary px-8 py-4 rounded-full text-white font-semibold text-base shadow-2xl flex items-center justify-center gap-2">Mulai Belajar <i data-lucide="arrow-right" class="w-5 h-5"></i></button>
            <button class="btn-outline px-8 py-4 rounded-full border border-white/25 text-white font-medium text-base flex items-center justify-center gap-2"><i data-lucide="play-circle" class="w-5 h-5"></i> Lihat Demo</button>
          </div>
          <div class="animate-d3 mt-12 flex items-center gap-8 justify-center lg:justify-start">
            <div><div class="text-2xl font-bold text-white">500+</div><div class="text-sky-300/70 text-sm">Materi</div></div>
            <div class="w-px h-10 bg-white/20"></div>
            <div><div class="text-2xl font-bold text-white">10K+</div><div class="text-sky-300/70 text-sm">Pelajar</div></div>
            <div class="w-px h-10 bg-white/20"></div>
            <div><div class="text-2xl font-bold text-white">50+</div><div class="text-sky-300/70 text-sm">Mentor</div></div>
          </div>
        </div>

        <div class="hidden lg:flex justify-center animate-slideRight">
          <div class="relative">
            <div class="glass-card rounded-3xl p-8 w-[420px]">
              <div class="skeleton w-full h-48 rounded-2xl mb-6 overflow-hidden"><img src="https://picsum.photos/seed/orthopedic-skeleton/400/200.jpg" class="w-full h-full object-cover opacity-60"></div>
              <div class="space-y-4">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-xl bg-orange-500/20 flex items-center justify-center"><i data-lucide="bone" class="w-5 h-5 text-orange-400"></i></div>
                  <div><div class="text-white font-semibold text-sm">Anatomi Tulang</div><div class="text-sky-300/60 text-xs">Modul 1 • 12 Pelajaran</div></div>
                  <div class="ml-auto"><span class="text-xs font-medium text-green-400 bg-green-400/10 px-2.5 py-1 rounded-full">Aktif</span></div>
                </div>
                <div class="w-full bg-white/10 rounded-full h-2"><div class="bg-gradient-to-r from-orange-400 to-orange-500 h-2 rounded-full" style="width:65%"></div></div>
                <div class="text-sky-300/60 text-xs">Progress • 65% selesai</div>
                <div class="flex items-center gap-3 pt-2">
                  <div class="flex -space-x-2">
                    <div class="w-7 h-7 rounded-full bg-sky-400 border-2 border-sky-900 flex items-center justify-center text-[10px] text-white font-bold">A</div>
                    <div class="w-7 h-7 rounded-full bg-orange-400 border-2 border-sky-900 flex items-center justify-center text-[10px] text-white font-bold">B</div>
                    <div class="w-7 h-7 rounded-full bg-emerald-400 border-2 border-sky-900 flex items-center justify-center text-[10px] text-white font-bold">C</div>
                  </div>
                  <span class="text-sky-300/50 text-xs">+2.4k pelajar aktif</span>
                </div>
              </div>
            </div>
            <div class="absolute -top-4 -right-4 glass-card rounded-2xl p-4 animate-float">
              <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center"><i data-lucide="check-circle-2" class="w-5 h-5 text-green-400"></i></div><div><div class="text-white text-sm font-semibold">Sertifikat</div><div class="text-sky-300/60 text-xs">Tersedia</div></div></div>
            </div>
            <div class="absolute -bottom-4 -left-8 glass-card rounded-2xl p-4 animate-float2">
              <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-orange-500/20 flex items-center justify-center"><i data-lucide="trophy" class="w-5 h-5 text-orange-400"></i></div><div><div class="text-white text-sm font-semibold">Quiz Interaktif</div><div class="text-sky-300/60 text-xs">100+ soal</div></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0"><svg viewBox="0 0 1440 120" fill="none"><path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H0Z" fill="white"/></svg></div>
  </section>

  <!-- FEATURES -->
  <section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-block text-orange-500 text-xs font-semibold tracking-widest uppercase mb-4">Fitur Unggulan</span>
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-sky-950 tracking-tight mb-4">Belajar Ortopedi Jadi Lebih Mudah</h2>
        <p class="text-slate-500 leading-relaxed text-lg">Platform kami dirancang khusus untuk membantu kamu memahami ilmu ortopedi dengan cara yang interaktif dan menyenangkan.</p>
      </div>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div class="feature-card bg-slate-50 rounded-2xl p-8 border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-orange-100 flex items-center justify-center mb-6"><i data-lucide="book-open" class="w-7 h-7 text-orange-500"></i></div><h3 class="text-xl font-semibold text-sky-950 mb-3">Materi Terstruktur</h3><p class="text-slate-500 leading-relaxed">Kurikulum disusun oleh ahli ortopedi berpengalaman.</p></div>
        <div class="feature-card bg-slate-50 rounded-2xl p-8 border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-sky-100 flex items-center justify-center mb-6"><i data-lucide="scan" class="w-7 h-7 text-sky-600"></i></div><h3 class="text-xl font-semibold text-sky-950 mb-3">Visualisasi 3D</h3><p class="text-slate-500 leading-relaxed">Pelajari anatomi tulang dan sendi dengan model interaktif.</p></div>
        <div class="feature-card bg-slate-50 rounded-2xl p-8 border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center mb-6"><i data-lucide="clipboard-check" class="w-7 h-7 text-emerald-600"></i></div><h3 class="text-xl font-semibold text-sky-950 mb-3">Quiz & Evaluasi</h3><p class="text-slate-500 leading-relaxed">Uji pemahamanmu dengan quiz interaktif.</p></div>
        <div class="feature-card bg-slate-50 rounded-2xl p-8 border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-purple-100 flex items-center justify-center mb-6"><i data-lucide="users" class="w-7 h-7 text-purple-600"></i></div><h3 class="text-xl font-semibold text-sky-950 mb-3">Komunitas Belajar</h3><p class="text-slate-500 leading-relaxed">Bergabung dengan ribuan pelajar lain.</p></div>
        <div class="feature-card bg-slate-50 rounded-2xl p-8 border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-rose-100 flex items-center justify-center mb-6"><i data-lucide="award" class="w-7 h-7 text-rose-500"></i></div><h3 class="text-xl font-semibold text-sky-950 mb-3">Sertifikat Resmi</h3><p class="text-slate-500 leading-relaxed">Dapatkan sertifikat kelulusan.</p></div>
        <div class="feature-card bg-slate-50 rounded-2xl p-8 border border-slate-100"><div class="w-14 h-14 rounded-2xl bg-amber-100 flex items-center justify-center mb-6"><i data-lucide="smartphone" class="w-7 h-7 text-amber-600"></i></div><h3 class="text-xl font-semibold text-sky-950 mb-3">Akses Kapan Saja</h3><p class="text-slate-500 leading-relaxed">Belajar dari desktop maupun mobile.</p></div>
      </div>
    </div>
  </section>

  <!-- TOPICS -->
  <section class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-block text-orange-500 text-xs font-semibold tracking-widest uppercase mb-4">Topik Populer</span>
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-sky-950 tracking-tight mb-4">Mulai dari Topik Favoritmu</h2>
      </div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="feature-card group relative rounded-2xl overflow-hidden h-80 cursor-pointer"><img src="https://picsum.photos/seed/bone-anatomy/400/400.jpg" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"><div class="absolute inset-0 bg-gradient-to-t from-sky-950/90 via-sky-950/40 to-transparent"></div><div class="absolute bottom-0 left-0 right-0 p-6"><span class="text-orange-400 text-xs font-semibold uppercase tracking-wider">Modul 1</span><h3 class="text-white font-semibold text-lg mt-1">Anatomi Tulang</h3><p class="text-sky-200/70 text-sm mt-1">12 Pelajaran • 3 Jam</p></div></div>
        <div class="feature-card group relative rounded-2xl overflow-hidden h-80 cursor-pointer"><img src="https://picsum.photos/seed/joint-movement/400/400.jpg" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"><div class="absolute inset-0 bg-gradient-to-t from-sky-950/90 via-sky-950/40 to-transparent"></div><div class="absolute bottom-0 left-0 right-0 p-6"><span class="text-orange-400 text-xs font-semibold uppercase tracking-wider">Modul 2</span><h3 class="text-white font-semibold text-lg mt-1">Sendi & Gerakan</h3><p class="text-sky-200/70 text-sm mt-1">10 Pelajaran • 2.5 Jam</p></div></div>
        <div class="feature-card group relative rounded-2xl overflow-hidden h-80 cursor-pointer"><img src="https://picsum.photos/seed/fracture-care/400/400.jpg" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"><div class="absolute inset-0 bg-gradient-to-t from-sky-950/90 via-sky-950/40 to-transparent"></div><div class="absolute bottom-0 left-0 right-0 p-6"><span class="text-orange-400 text-xs font-semibold uppercase tracking-wider">Modul 3</span><h3 class="text-white font-semibold text-lg mt-1">Fraktur & Perawatan</h3><p class="text-sky-200/70 text-sm mt-1">15 Pelajaran • 4 Jam</p></div></div>
        <div class="feature-card group relative rounded-2xl overflow-hidden h-80 cursor-pointer"><img src="https://picsum.photos/seed/spine-health/400/400.jpg" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"><div class="absolute inset-0 bg-gradient-to-t from-sky-950/90 via-sky-950/40 to-transparent"></div><div class="absolute bottom-0 left-0 right-0 p-6"><span class="text-orange-400 text-xs font-semibold uppercase tracking-wider">Modul 4</span><h3 class="text-white font-semibold text-lg mt-1">Tulang Belakang</h3><p class="text-sky-200/70 text-sm mt-1">8 Pelajaran • 2 Jam</p></div></div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="relative py-24 overflow-hidden">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="absolute inset-0 dot-pattern"></div>
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-6 lg:px-8 text-center">
      <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white tracking-tight mb-6">Siap Memulai Perjalanan Belajarmu?</h2>
      <p class="text-slate-300 text-lg leading-relaxed mb-10 max-w-2xl mx-auto">Daftarkan dirimu sekarang dan akses ratusan materi ortopedi secara gratis.</p>
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <button onclick="openModal('register')" class="btn-primary px-10 py-4 rounded-full text-white font-semibold text-base shadow-2xl inline-flex items-center justify-center gap-2">Daftar Sekarang <i data-lucide="arrow-right" class="w-5 h-5"></i></button>
        <button onclick="openModal('login')" class="btn-outline px-10 py-4 rounded-full border border-white/25 text-white font-medium text-base inline-flex items-center justify-center gap-2">Sudah Punya Akun? Masuk</button>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-sky-950 py-16">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="flex items-center justify-center gap-3 mb-4">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center"><i data-lucide="bone" class="w-4 h-4 text-white"></i></div>
        <span class="text-white font-semibold">OrtoEdu</span>
      </div>
      <p class="text-slate-400 text-sm text-center">&copy; 2025 OrtoEdu. Web Edukasi Ortopedi.</p>
    </div>
  </footer>

  <!-- MODAL LOGIN -->
  <div id="loginModal" class="fixed inset-0 z-[100] hidden items-center justify-center">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeModal('login')"></div>
    <div class="relative z-10 bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
      <div class="hero-gradient p-8 text-center relative">
        <div class="absolute inset-0 dot-pattern opacity-50"></div>
        <div class="relative z-10">
          <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center mx-auto mb-4 shadow-lg"><i data-lucide="bone" class="w-8 h-8 text-white"></i></div>
          <h3 class="text-2xl font-bold text-white">Masuk</h3>
          <p class="text-sky-200 text-sm mt-1">Selamat datang kembali!</p>
        </div>
      </div>
      <div class="p-8">
        <div id="loginAlert" class="hidden mb-4 p-3 rounded-xl text-sm font-medium"></div>
        <form id="loginForm" onsubmit="handleLogin(event)" class="space-y-5">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
            <div class="relative"><i data-lucide="mail" class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i><input id="loginEmail" type="email" placeholder="nama@email.com" required class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm"></div>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi</label>
            <div class="relative"><i data-lucide="lock" class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i><input id="loginPassword" type="password" placeholder="••••••••" required class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm"></div>
          </div>
          <button id="loginBtn" type="submit" class="btn-primary w-full py-3.5 rounded-xl text-white font-semibold text-base shadow-lg flex items-center justify-center gap-2"><span id="loginBtnText">Masuk</span><span id="loginSpinner" class="spinner hidden"></span></button>
        </form>
        <p class="text-center text-sm text-slate-500 mt-6">Belum punya akun? <button onclick="switchModal('login','register')" class="text-orange-500 hover:text-orange-600 font-semibold">Daftar</button></p>
      </div>
      <button onclick="closeModal('login')" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white/20"><i data-lucide="x" class="w-4 h-4"></i></button>
    </div>
  </div>

  <!-- MODAL REGISTER -->
  <div id="registerModal" class="fixed inset-0 z-[100] hidden items-center justify-center">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeModal('register')"></div>
    <div class="relative z-10 bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 overflow-hidden max-h-[90vh] overflow-y-auto">
      <div class="hero-gradient p-8 text-center relative">
        <div class="absolute inset-0 dot-pattern opacity-50"></div>
        <div class="relative z-10">
          <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center mx-auto mb-4 shadow-lg"><i data-lucide="user-plus" class="w-8 h-8 text-white"></i></div>
          <h3 class="text-2xl font-bold text-white">Daftar</h3>
          <p class="text-sky-200 text-sm mt-1">Buat akun baru dan mulai belajar!</p>
        </div>
      </div>
      <div class="p-8">
        <div id="registerAlert" class="hidden mb-4 p-3 rounded-xl text-sm font-medium"></div>
        <form id="registerForm" onsubmit="handleRegister(event)" class="space-y-5">
          <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label><div class="relative"><i data-lucide="user" class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i><input id="regName" type="text" placeholder="Dr. Nama Lengkap" required class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm"></div></div>
          <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label><div class="relative"><i data-lucide="mail" class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i><input id="regEmail" type="email" placeholder="nama@email.com" required class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm"></div></div>
          <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi</label><div class="relative"><i data-lucide="lock" class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i><input id="regPassword" type="password" placeholder="Min. 8 karakter" required minlength="8" class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm"></div></div>
          <div><label class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label><div class="relative"><i data-lucide="lock" class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i><input id="regConfirmPassword" type="password" placeholder="Ulangi kata sandi" required minlength="8" class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm"></div></div>
          <button id="registerBtn" type="submit" class="btn-primary w-full py-3.5 rounded-xl text-white font-semibold text-base shadow-lg flex items-center justify-center gap-2"><span id="registerBtnText">Buat Akun</span><span id="registerSpinner" class="spinner hidden"></span></button>
        </form>
        <p class="text-center text-sm text-slate-500 mt-6">Sudah punya akun? <button onclick="switchModal('register','login')" class="text-orange-500 hover:text-orange-600 font-semibold">Masuk</button></p>
      </div>
      <button onclick="closeModal('register')" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white/20"><i data-lucide="x" class="w-4 h-4"></i></button>
    </div>
  </div>

  <!-- TOAST -->
  <div id="toast" class="fixed bottom-6 right-6 z-[200] transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
    <div class="bg-sky-950 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 max-w-sm">
      <div id="toastIcon" class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center flex-shrink-0"></div>
      <div><div id="toastTitle" class="font-semibold text-sm">Berhasil!</div><div id="toastMsg" class="text-sky-200 text-xs mt-0.5">Pesan.</div></div>
    </div>
  </div>

  <script>
    lucide.createIcons();

    // Mobile Menu
    const menuToggle=document.getElementById('menuToggle'),mobileMenu=document.getElementById('mobileMenu');let menuOpen=false;menuToggle.addEventListener('click',()=>{menuOpen=!menuOpen;mobileMenu.classList.toggle('open',menuOpen)});

    // Modal
    function openModal(t){const m=document.getElementById(t+'Modal');m.classList.remove('hidden');m.classList.add('flex');document.body.style.overflow='hidden';document.getElementById(t+'Alert').classList.add('hidden');menuOpen=false;mobileMenu.classList.remove('open')}
    function closeModal(t){const m=document.getElementById(t+'Modal');m.classList.add('hidden');m.classList.remove('flex');document.body.style.overflow=''}
    function switchModal(f,t){closeModal(f);setTimeout(()=>openModal(t),200)}
    document.addEventListener('keydown',e=>{if(e.key==='Escape'){closeModal('login');closeModal('register')}});

    function showAlert(id,msg,type='error'){const el=document.getElementById(id);el.classList.remove('hidden');el.className=type==='error'?'mb-4 p-3 rounded-xl text-sm font-medium bg-red-50 text-red-600 border border-red-100':'mb-4 p-3 rounded-xl text-sm font-medium bg-green-50 text-green-600 border border-green-100';el.textContent=msg}

    function showToast(title,msg,type='success'){const t=document.getElementById('toast');document.getElementById('toastTitle').textContent=title;document.getElementById('toastMsg').textContent=msg;const i=document.getElementById('toastIcon');i.className='w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 '+(type==='success'?'bg-green-500/20':'bg-orange-500/20');i.innerHTML=type==='success'?'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>':'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fb923c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';t.classList.remove('translate-y-20','opacity-0','pointer-events-none');t.classList.add('translate-y-0','opacity-100');setTimeout(()=>{t.classList.add('translate-y-20','opacity-0','pointer-events-none');t.classList.remove('translate-y-0','opacity-100')},4000)}

    // LOGIN
    async function handleLogin(e){
      e.preventDefault();
      const email=document.getElementById('loginEmail').value.trim(),password=document.getElementById('loginPassword').value,btn=document.getElementById('loginBtn'),btnText=document.getElementById('loginBtnText'),spinner=document.getElementById('loginSpinner');
      btn.disabled=true;btnText.textContent='Memproses...';spinner.classList.remove('hidden');
      try{
        const res=await fetch('login.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({email,password})});
        const data=await res.json();
        if(data.success){closeModal('login');showToast('Berhasil Masuk!',data.message);setTimeout(()=>{window.location.href='dashboard.php'},1200)}
        else{showAlert('loginAlert',data.message,'error')}
      }catch(err){showAlert('loginAlert','Tidak dapat terhubung ke server.','error')}
      finally{btn.disabled=false;btnText.textContent='Masuk';spinner.classList.add('hidden')}
    }

    // REGISTER
    async function handleRegister(e){
      e.preventDefault();
      const nama_lengkap=document.getElementById('regName').value.trim(),email=document.getElementById('regEmail').value.trim(),password=document.getElementById('regPassword').value,confirmPassword=document.getElementById('regConfirmPassword').value,btn=document.getElementById('registerBtn'),btnText=document.getElementById('registerBtnText'),spinner=document.getElementById('registerSpinner');
      if(password!==confirmPassword){showAlert('registerAlert','Kata sandi tidak cocok!','error');return}
      if(password.length<8){showAlert('registerAlert','Kata sandi minimal 8 karakter!','error');return}
      btn.disabled=true;btnText.textContent='Memproses...';spinner.classList.remove('hidden');
      try{
        const res=await fetch('register.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({nama_lengkap,email,password})});
        const data=await res.json();
        if(data.success){closeModal('register');showToast('Registrasi Berhasil!',data.message);setTimeout(()=>{window.location.href='dashboard.php'},1200)}
        else{showAlert('registerAlert',data.message,'error')}
      }catch(err){showAlert('registerAlert','Tidak dapat terhubung ke server.','error')}
      finally{btn.disabled=false;btnText.textContent='Buat Akun';spinner.classList.add('hidden')}
    }
  </script>
</body>
</html>
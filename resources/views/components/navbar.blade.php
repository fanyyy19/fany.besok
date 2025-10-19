<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bs.min.css">
    <title>Website SMKN 4 Tasikmalaya</title>
        <!-- Bootstrap Icons -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
    />

    <!-- Fonts -->
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Urbanist:wght@400;600;700&display=swap"
      rel="stylesheet"
    />
</head>
<body>
   <nav class="navbar navbar-expand-lg nav-modern py-2">
	<div class="container">
			<img src="/image/logo smkn4.png" alt="logo" class="nav-logo">
			<span class="nav-title">SMKN 4 TASIKMALAYA</span>

		<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navModern" aria-controls="navModern" aria-expanded="false" aria-label="Toggle navigation">
			<i class="bi bi-list toggler-icon"></i>
		</button>

		<div class="collapse navbar-collapse" id="navModern">
			<ul class="navbar-nav ms-auto align-items-center gap-1">
				<li class="nav-item"><a class="nav-link {{ request()->is('home') ? 'active' : '' }}" href="/home">Beranda</a></li>
				<li class="nav-item"><a class="nav-link {{ request()->is('profil') ? 'active' : '' }}" href="/profil">Profil</a></li>
				<li class="nav-item"><a class="nav-link {{ request()->is('eskul') ? 'active' : '' }}" href="/eskul">Ekstrakurikuler</a></li>
				<li class="nav-item"><a class="nav-link {{ request()->is('galeri') ? 'active' : '' }}" href="/galeri">Galeri</a></li>
				<li class="nav-item d-none d-lg-block ms-3">
					<a href="#map" class="btn btn-sm btn-primary btn-cta">Kontak</a>
				</li>
			</ul>
		</div>
	</div>
</nav>

<style>
	.nav-modern{ background:#fff; box-shadow:0 6px 20px rgba(22,40,80,0.06); border-bottom:1px solid rgba(0,0,0,0.03); }
	.nav-logo{ width:44px; height:44px; object-fit:cover; border-radius:8px; }
	.nav-title{ font-weight:600; color:#1f6feb; font-size:1.05rem; }
	.nav-modern .nav-link{ color:#333; padding:.4rem .7rem; border-radius:.4rem; transition:all .15s ease; }
	.nav-modern .nav-link:hover{ background:rgba(31,111,235,0.08); color:#1f6feb !important; }
	.nav-modern .nav-link.active{ background:#1f6feb; color:#fff !important; box-shadow:0 6px 18px rgba(31,111,235,0.12); }
	.btn-cta{ background:#1f6feb; border-color:#1f6feb; box-shadow:0 6px 18px rgba(31,111,235,0.12); }
	.toggler-icon{ font-size:1.2rem; color:#1f6feb; }
	@media (max-width:575px){ .nav-title{ font-size:.98rem; } .btn-cta{ display:none !important; } }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=], initial-scale=1.0">
    <link rel="stylesheet" href="css/bs.min.css">
    <title>Website SMKN 4 Tasikmalaya</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary my-4 shadow-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="https://lh6.googleusercontent.com/proxy/J0uUgN9rljxwFf9UmlAP1z5COJfb0t5Y5DMSdr5AhvayemVcRVMF8PAbUOEM-4nwGnCZsNm6Vy4X2ppOnx0SKyU" alt="Bootstrap" width="50" height="50">
            </a>
            <a class="navbar-brand" href="#">SMKN 4 Tasikmalaya</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
         <li class="nav-item">
            <a class="nav-link {{request()->is("home") ? "active" : false}}" href="/home">Beranda</a>
        </li>
         <li class="nav-item">
            <a class="nav-link {{request()->is("profil") ? "active" : false}}"  href="/profil">Profil Sekolah</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{request()->is("eskul") ? "active" : false}}"  href="/eskul">Ekstrakurikuler</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{request()->is("galeri") ? "active" : false}}"  href="/galeri">Galeri dll</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>
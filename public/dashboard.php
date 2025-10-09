<?php
session_start();


// echo 'cek session<br>';
// //$_SESSION['userid'] = 'asahi';
// echo $_SESSION['userid'] ?? 'not set';
// echo '<br>';
// echo $_SESSION['usersecure'] ?? 'not set';
// echo '<br>';

// Cek apakah sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
  header("Location: index.php");
  exit;    
}

// else{
//   echo "Halo, " . htmlspecialchars($_SESSION['userid']) . "!<br>";
//   echo "Level Anda : " . htmlspecialchars($_SESSION['usersecure']);
//   echo '<br><a href="logout.php">Logout</a>';
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            overflow-x: hidden;
        }
        #sidebar {
            min-height: 100vh;
        }
    </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
  <div class="container-fluid">
    <!-- Tombol untuk toggle sidebar -->
    <button class="btn btn-outline-light me-2 d-lg-none" type="button" 
            data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
      <i class="bi bi-list"></i>
    </button>
    <a class="navbar-brand" href="#">JKEI WEB</a>
    <div class="d-flex ms-auto">
      <span class="navbar-text text-white me-3">
        👤 <?php echo htmlspecialchars($_SESSION['userid']); ?>
      </span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar (Desktop) -->
    <div class="col-lg-3 col-xl-2 d-none d-lg-block bg-white border-end p-0" id="sidebar">
      <div class="list-group list-group-flush">
        <a href="#" class="list-group-item list-group-item-action active">
          <i class="bi bi-house-door"></i> Dashboard
        </a>
        <a href="#" class="list-group-item list-group-item-action">
          <i class="bi bi-bar-chart"></i> Laporan
        </a>
        <a href="#" class="list-group-item list-group-item-action">
          <i class="bi bi-people"></i> User
        </a>
        <a href="#" class="list-group-item list-group-item-action">
          <i class="bi bi-gear"></i> Pengaturan
        </a>
      </div>
    </div>

    <!-- Sidebar Offcanvas (Mobile) -->
    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="offcanvasSidebar">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
      </div>
      <div class="offcanvas-body p-0">
        <div class="list-group list-group-flush">
          <a href="#" class="list-group-item list-group-item-action active">
            <i class="bi bi-house-door"></i> Dashboard
          </a>
          <a href="#" class="list-group-item list-group-item-action">
            <i class="bi bi-bar-chart"></i> Laporan
          </a>
          <a href="#" class="list-group-item list-group-item-action">
            <i class="bi bi-people"></i> User
          </a>
          <a href="#" class="list-group-item list-group-item-action">
            <i class="bi bi-gear"></i> Pengaturan
          </a>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9 col-xl-10 p-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="card-title mb-3">
            Selamat Datang, <?php echo htmlspecialchars($_SESSION['userid']); ?> 👋
          </h4>
          <p class="card-text">Anda berhasil login ke sistem.</p>

          <div class="row g-3">
            <div class="col-md-4">
              <div class="card text-bg-primary h-100">
                <div class="card-body text-center">
                  <h5 class="card-title">User Aktif</h5>
                  <p class="display-6"></p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card text-bg-success h-100">
                <div class="card-body text-center">
                  <h5 class="card-title">Transaksi</h5>
                  <p class="display-6"></p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card text-bg-warning h-100">
                <div class="card-body text-center">
                  <h5 class="card-title">Notifikasi</h5>
                  <p class="display-6"></p>
                </div>
              </div>
            </div>
          </div>

          <hr>
          <p class="mt-3"></p>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
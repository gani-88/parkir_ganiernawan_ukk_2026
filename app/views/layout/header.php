<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?? 'Sistem Parkir'; ?> - Sistem Parkir Digital</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-blue: #4361ee;
            --dark-sidebar: #1a1c23;
            --dark-navbar: #1a1d20;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f4f7f6; 
            margin: 0;
            overflow-x: hidden;
        }

        .main-container { display: flex; min-height: 100vh; }

        #sidebar {
            width: var(--sidebar-width);
            background: var(--dark-sidebar);
            color: #fff;
            position: fixed;
            height: 100vh;
            z-index: 1000;
        }

        #sidebar .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid #2d2f39;
        }

        #sidebar ul.nav-menu {
            padding: 20px 0;
            list-style: none;
            margin: 0;
        }

        #sidebar ul.nav-menu li a {
            padding: 12px 25px;
            display: block;
            color: #94a3b8;
            text-decoration: none;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        #sidebar ul.nav-menu li a:hover, 
        #sidebar ul.nav-menu li.active > a {
            color: #fff;
            background: rgba(67, 97, 238, 0.1);
            border-left: 4px solid var(--primary-blue);
        }

        #sidebar ul.nav-menu li a i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        #main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            min-width: 0;
        }

        .top-navbar {
            background-color: var(--dark-navbar);
            padding: 15px 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .plat-badge { 
            background: #1e293b; color: #f8fafc; padding: 5px 12px; 
            border-radius: 6px; font-family: monospace; font-weight: bold; 
        }
        
        @media (max-width: 768px) {
            #sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            #main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<?php 
// Ambil data session
$current_page = $data['title'] ?? ''; 
$role = $_SESSION['role'] ?? '';

// Tentukan controller default berdasarkan role untuk link Dashboard
$dash_link = 'PetugasController';
if ($role == 'admin') {
    $dash_link = 'UserController';
} elseif ($role == 'owner') {
    $dash_link = 'OwnerController';
}
?>

<div class="main-container">
    <nav id="sidebar">
        <div class="sidebar-header d-flex align-items-center">
            <div class="bg-primary p-2 rounded-3 me-2" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-parking text-white"></i>
            </div>
            <h5 class="fw-bold m-0">PARKIR-PRO</h5>
        </div>
        <ul class="nav-menu">
            <li class="<?= ($current_page == 'Dashboard' || $current_page == 'Halaman Petugas') ? 'active' : ''; ?>">
                <a href="<?= BASE_URL . $dash_link; ?>/index">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
            </li>

            <?php if ($role == 'admin' || $role == 'petugas') : ?>
                <li class="<?= ($current_page == 'Halaman Petugas' || $current_page == 'Transaksi') ? 'active' : ''; ?>">
                    <a href="<?= BASE_URL; ?>PetugasController/index">
                        <i class="fas fa-exchange-alt"></i> Transaksi
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($role == 'admin') : ?>
                <li class="<?= ($current_page == 'Data Kendaraan') ? 'active' : ''; ?>">
                    <a href="<?= BASE_URL; ?>UserController/kendaraan"><i class="fas fa-car"></i> Data Kendaraan</a>
                </li>
                <li class="<?= ($current_page == 'Laporan') ? 'active' : ''; ?>">
                    <a href="<?= BASE_URL; ?>UserController/laporan"><i class="fas fa-file-invoice-dollar"></i> Laporan</a>
                </li>
                <hr class="mx-3 border-secondary opacity-25">
                <li class="<?= ($current_page == 'Pengaturan') ? 'active' : ''; ?>">
                    <a href="<?= BASE_URL; ?>UserController/pengaturan"><i class="fas fa-user-cog"></i> Pengaturan</a>
                </li>
            <?php endif; ?>

            <?php if ($role == 'owner') : ?>
                <li class="<?= ($current_page == 'Rekap Laporan') ? 'active' : ''; ?>">
                    <a href="<?= BASE_URL; ?>OwnerController/index"><i class="fas fa-file-invoice-dollar"></i> Rekap Transaksi</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>

    <div id="main-content">
        <header class="top-navbar shadow-sm">
            <div class="nav-left">
                <span class="text-white-50 small">Sistem Parkir Digital v2.0</span>
            </div>
            <div class="nav-right d-flex align-items-center">
                <span class="me-3 small">Halo, <span class="fw-bold text-warning"><?= ucfirst($role); ?></span></span>
                <a href="<?= BASE_URL; ?>AuthController/logout" class="btn btn-outline-light btn-sm rounded-pill px-3">
                    <i class="fas fa-sign-out-alt me-1"></i> Keluar
                </a>
            </div>
        </header>

        <div class="container-fluid px-4">
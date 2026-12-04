<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title><?= esc($title ?? 'Akuntansi') ?> &mdash; KOMAK-TI-IPB</title>

    <!-- General CSS -->
    <link rel="stylesheet" href="<?= base_url('template/node_modules/bootstrap/dist/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url() ?>/template/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url('template/node_modules/@fortawesome/fontawesome-free/css/all.css') ?>">

    <!-- Typography: Outfit + DM Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Template CSS -->
    <link rel="stylesheet" href="<?= base_url('template/assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('template/assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('template/assets/css/custom.css?v=4') ?>">

    <!-- CSS khusus halaman (opsional) -->
    <?= $this->renderSection('styles') ?>
</head>

<body>
    <div id="app">
        <div class="main-wrapper">
            <div class="navbar-bg"></div>

            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg main-navbar">
                <form class="form-inline mr-auto">
                    <ul class="navbar-nav mr-3">
                        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
                        <li><a href="#" data-toggle="search" class="nav-link nav-link-lg d-sm-none"><i class="fas fa-search"></i></a></li>
                    </ul>
                    <div class="search-element">
                        <input class="form-control" type="search" placeholder="Search" aria-label="Search" data-width="250">
                        <button class="btn" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>

                <ul class="navbar-nav navbar-right">
                    <li class="dropdown">
                        <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                            <img alt="avatar" src="<?= base_url('template/assets/img/avatar/avatar-1.png') ?>" class="rounded-circle mr-1">
                            <div class="d-sm-none d-lg-inline-block">
                                <?= (function_exists('logged_in') && logged_in()) ? 'Hi, ' . esc(user()->username) : 'Hi, Sir Rafi' ?>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a href="#" class="dropdown-item has-icon"><i class="far fa-user"></i> Profile</a>
                            <a href="#" class="dropdown-item has-icon"><i class="fas fa-cog"></i> Settings</a>
                            <div class="dropdown-divider"></div>
                            <a href="<?= site_url('logout') ?>" class="dropdown-item has-icon text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </li>
                </ul>
            </nav>

            <!-- Sidebar -->
            <div class="main-sidebar">
                <aside id="sidebar-wrapper">
                    <div class="sidebar-brand">
                        <a href="<?= site_url('/') ?>">SIA &middot; AABW</a>
                    </div>
                    <div class="sidebar-brand sidebar-brand-sm">
                        <a href="<?= site_url('/') ?>">SIA</a>
                    </div>

                    <ul class="sidebar-menu">
                        <?= $this->include('layout/menu') ?>
                    </ul>

                    <div class="sidebar-inst-badge hide-sidebar-mini">
                        <div class="inst-title">KOMAK TI &middot; AKN</div>
                        <div class="inst-sub">Sekolah Vokasi IPB</div>
                    </div>
                </aside>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <?= $this->renderSection('content') ?>
            </div>

            <!-- Footer -->
            <footer class="main-footer">
                <div class="footer-left">
                    Copyright &copy; <?= date('Y') ?>
                    <div class="bullet"></div>
                    Design By <a href="https://nauval.in/">La Ode Muhammad Rafi Anaufal</a>
                </div>
                <div class="footer-right">2.3.0</div>
            </footer>
        </div>
    </div>

    <!-- Variabel global untuk file .js (PHP tidak jalan di file .js) -->
    <script>
        const BASE_URL = "<?= site_url() ?>/";
    </script>

    <!-- General JS -->
    <script src="<?= base_url() ?>/template/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="<?= base_url() ?>/template/node_modules/datatables/media/js/jquery.dataTables.min.js"></script>
    <script src="<?= base_url() ?>/template/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="<?= base_url() ?>/template/node_modules/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url() ?>/template/node_modules/nicescroll/dist/jquery.nicescroll.min.js"></script>

    <script src="<?= base_url('template/assets/js/stisla.js') ?>"></script>

    <!-- Template JS -->
    <script src="<?= base_url('template/assets/js/scripts.js') ?>"></script>
    <script src="<?= base_url('template/assets/js/custom.js') ?>"></script>

    <!-- JS khusus halaman (opsional) -->
    <?= $this->renderSection('scripts') ?>
</body>

</html>
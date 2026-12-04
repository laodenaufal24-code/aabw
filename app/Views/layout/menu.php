 <li class="menu-header">Dashboard</li>
 <li class="nav-item dropdown">
     <a href="#" class="nav-link has-dropdown"><i class="fas fa-fire"></i><span>Kode Akun</span></a>
     <ul class="dropdown-menu">
         <li><a class="nav-link" href="<?= site_url('akun1') ?>">Akun - 1</a></li>
         <li><a class="nav-link" href="<?= site_url('akun2') ?>">Akun - 2</a></li>
         <li><a class="nav-link" href="<?= site_url('akun3') ?>">Akun - 3</a></li>
     </ul>
 </li>
 <li class="menu-header">Aktivitas</li>
 <li class="nav-item"><a class="nav-link" href="<?= site_url('jurnalumum') ?>"><i class="fas fa-calculator"></i> <span>Jurnal Umum</span></a></li>
 <li class="nav-item"><a class="nav-link" href="<?= site_url('posting') ?>"><i class="fab fa-stack-overflow"></i> <span>Posting</span></a></li>
 <li class="nav-item"><a class="nav-link" href="<?= site_url('neracasaldo') ?>"><i class="fas fa-balance-scale"></i> <span>Neraca Saldo</span></a></li>
 <li class="nav-item"><a class="nav-link" href="<?= site_url('neracalajur') ?>"><i class="fas fa-archive"></i> <span>Neraca Lajur</span></a></li>

 <li class="nav-item dropdown">
     <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i> <span>Transaksi</span></a>
     <ul class="dropdown-menu">
         <li><a class="nav-link" href="<?= site_url('transaksi') ?>">Transaksi Jurnal</a></li>
         <li><a class="nav-link" href="<?= site_url('penyesuaian') ?>">Transaksi Penyesuaian</a></li>
     </ul>
 </li>

 <li class="nav-item dropdown">
     <a href="#" class="nav-link has-dropdown"><i class="fas fa-th"></i> <span>Laporan Keuangan</span></a>
     <ul class="dropdown-menu">
         <li><a class="nav-link" href="<?= site_url('laporan/labarugi') ?>">Laba Rugi</a></li>
         <li><a class="nav-link" href="<?= site_url('laporan/perubahanmodal') ?>">Perubahan Modal</a></li>
         <li><a class="nav-link" href="<?= site_url('laporan/neraca') ?>">Neraca</a></li>
         <li><a class="nav-link" href="<?= site_url('laporan/aruskas') ?>">Arus Kas</a></li>
     </ul>
 </li>

 <?php if (function_exists('in_groups') && in_groups('administrator')): ?>
 <li class="menu-header">Pengaturan</li>
 <li class="nav-item"><a class="nav-link" href="<?= site_url('users') ?>"><i class="fas fa-users-cog"></i> <span>User Management</span></a></li>
 <?php endif; ?>

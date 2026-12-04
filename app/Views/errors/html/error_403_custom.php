<?= $this->extend('layout/backend') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="section-header">
        <h1>Akses Ditolak (403 Forbidden)</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="<?= site_url('/') ?>">Dashboard</a></div>
            <div class="breadcrumb-item">Access Denied</div>
        </div>
    </div>

    <div class="section-body">
        <div class="page-error">
            <div class="page-inner text-center py-5">
                <h1 class="text-danger font-weight-bold" style="font-size: 5rem;">403</h1>
                <div class="page-description text-muted mb-4 font-weight-bold" style="font-size: 1.2rem;">
                    <i class="fas fa-exclamation-triangle text-warning mr-1"></i>
                    Maaf, Anda tidak memiliki izin hak akses untuk membuka halaman ini!
                </div>
                <p class="text-secondary">
                    Halaman ini dikhususkan untuk <strong>Administrator</strong>. Silakan hubungi admin sistem atau kembali ke dashboard.
                </p>
                <div class="page-search mt-4">
                    <a href="<?= site_url('/') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

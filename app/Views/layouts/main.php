<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Paw & Tuft — Pet Café & Tufting Workshop') ?></title>

    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Paw & Tuft Matcha & Coral Stylesheet -->
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
</head>
<body>

    <!-- Sticky Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top pt-navbar py-3">
        <div class="container">
            <a class="navbar-brand fs-4" href="<?= base_url('/') ?>">
                <i class="bi bi-heart-fill me-1" style="color: #EB6B56;"></i>Paw <span>&amp;</span> Tuft
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/') ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('about') ?>">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('directory') ?>">Directory</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('policy') ?>">Policy</a>
                    </li>

                    <?php if (session()->get('isLoggedIn') && session()->get('role') === 'customer'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('booking') ?>">Book Now</a>
                        </li>
                    <?php endif; ?>

                    <?php if (session()->get('isLoggedIn') && session()->get('role') === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/customers') ?>">Customers</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/revenue') ?>">Revenue</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <?php if (session()->get('isLoggedIn')): ?>
                        <a href="<?= base_url('profile') ?>" class="btn btn-outline-matcha rounded-pill px-3">
                            <i class="bi bi-person-circle me-1"></i><?= esc(session()->get('full_name') ?? 'Profile') ?>
                        </a>
                        <form action="<?= base_url('logout') ?>" method="post" class="d-inline m-0">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-coral rounded-pill px-3">
                                Log Out
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="btn btn-outline-matcha rounded-pill px-3">
                            Log In
                        </a>
                        <a href="<?= base_url('register') ?>" class="btn btn-coral rounded-pill px-3">
                            Sign Up
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="container mt-3">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Page Content -->
    <main class="container py-4">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="pt-footer py-4">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6 text-center text-md-start">
                    <h5 class="fw-bold mb-1" style="color: #FFFFFF;">Paw <span style="color: #EB6B56;">&amp;</span> Tuft</h5>
                    <p class="small mb-0 text-white-50">Pet Café &amp; Tufting Workshop Portal &mdash; Cozy coffee, furry friends, and handmade rugs.</p>
                </div>
                <div class="col-md-6 text-center text-md-end small">
                    <a href="<?= base_url('about') ?>" class="me-3">About</a>
                    <a href="<?= base_url('directory') ?>" class="me-3">Directory</a>
                    <a href="<?= base_url('policy') ?>" class="me-3">Policy</a>
                    <span class="text-white-50">&copy; 2026 Paw &amp; Tuft</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
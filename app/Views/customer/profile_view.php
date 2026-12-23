<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center py-3">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1" style="color: #1E4D3B;">My Profile</h2>
                <p class="text-muted mb-0">Manage your account details and info.</p>
            </div>
            <a href="<?= base_url('profile/edit') ?>" class="btn btn-coral rounded-pill px-4">
                <i class="bi bi-pencil-square me-1"></i> Edit Profile
            </a>
        </div>

        <div class="pt-card p-4 p-md-5 mb-4">
            <div class="d-flex align-items-center gap-3 mb-4 pb-4 border-bottom">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold fs-3 text-white flex-shrink-0"
                     style="width: 68px; height: 68px; background-color: #1E4D3B;">
                    <?= esc(strtoupper(substr($user['full_name'] ?? 'U', 0, 1))) ?>
                </div>
                <div>
                    <h4 class="fw-bold mb-1"><?= esc($user['full_name'] ?? '') ?></h4>
                    <span class="badge badge-matcha rounded-pill px-3 py-1">
                        <?= esc(ucfirst($user['role'] ?? 'customer')) ?>
                    </span>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-sm-6">
                    <div class="p-3 rounded-4 h-100" style="background-color: #E0F2EB;">
                        <small class="text-muted d-block mb-1 fw-semibold">Email Address</small>
                        <span class="fw-bold" style="color: #1C2622;"><?= esc($user['email'] ?? '-') ?></span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-4 h-100" style="background-color: #FFE2DC;">
                        <small class="text-muted d-block mb-1 fw-semibold">Phone Number</small>
                        <span class="fw-bold" style="color: #1C2622;"><?= esc($user['phone'] ?: 'Not set') ?></span>
                    </div>
                </div>
                <div class="col-12">
                    <div class="p-3 rounded-4" style="background-color: #FFF3E0;">
                        <small class="text-muted d-block mb-1 fw-semibold">Address</small>
                        <span class="fw-bold" style="color: #1C2622;"><?= esc($user['address'] ?: 'Not set') ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('booking') ?>" class="btn btn-matcha rounded-pill px-4">
                <i class="bi bi-calendar-plus me-1"></i> Book a Session
            </a>
            <a href="<?= base_url('directory') ?>" class="btn btn-outline-matcha rounded-pill px-4">
                Browse Packages
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
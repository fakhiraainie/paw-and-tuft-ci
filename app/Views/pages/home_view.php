<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="pt-hero mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge badge-matcha rounded-pill px-3 py-2 mb-3">
                <i class="bi bi-cup-hot me-1"></i> Pet Café &amp; Tufting Studio
            </span>
            <h1 class="display-5 fw-bold mb-3" style="color: #23302B;">
                Sip matcha, cuddle pets, and tuft your own rug.
            </h1>
            <p class="lead mb-4" style="color: #5F6F69;">
                A cozy hangout spot where you can unwind with our friendly cats and pups or spend an afternoon making custom rug art from scratch.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('directory') ?>" class="btn btn-coral rounded-pill px-4 py-2">
                    Explore Packages
                </a>
                <a href="<?= base_url('register') ?>" class="btn btn-outline-matcha rounded-pill px-4 py-2">
                    Join Us Free
                </a>
            </div>
        </div>
        <div class="col-lg-5 text-center">
            <div class="pt-card p-4 bg-white" style="color: #1C2622;">
                <div class="row g-3 text-start">
                    <div class="col-6">
                        <div class="p-3 rounded-4 h-100" style="background-color: #1E4D3B; color: #FFFFFF;">
                            <i class="bi bi-palette fs-3 mb-2 d-block" style="color: #FFD166;"></i>
                            <h6 class="fw-bold mb-1">Beginner Friendly</h6>
                            <small style="color: #E2F1EA;">All tools &amp; yarn provided.</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 h-100" style="background-color: #FF5A3D; color: #FFFFFF;">
                            <i class="bi bi-heart fs-3 mb-2 d-block" style="color: #FFF3EF;"></i>
                            <h6 class="fw-bold mb-1">Happy Pets</h6>
                            <small style="color: #FFF3EF;">Calm, clean play lounge.</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 h-100" style="background-color: #FFF3E0; border: 2px solid #F4A261; color: #1C2622;">
                            <i class="bi bi-cup-straw fs-3 mb-2 d-block" style="color: #D96B27;"></i>
                            <h6 class="fw-bold mb-1">Artisan Drinks</h6>
                            <small style="color: #4A3B32;">Matcha, coffee &amp; treats.</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 h-100" style="background-color: #E0F2EB; border: 2px solid #1E4D3B; color: #1C2622;">
                            <i class="bi bi-people fs-3 mb-2 d-block" style="color: #1E4D3B;"></i>
                            <h6 class="fw-bold mb-1">Group Events</h6>
                            <small style="color: #2B4238;">Great for friends &amp; teams.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-1">Popular Packages</h2>
            <p class="text-muted mb-0">Pick a relaxing café pass or dive straight into tufting.</p>
        </div>
        <a href="<?= base_url('directory') ?>" class="text-decoration-none fw-semibold" style="color: #EB6B56;">
            See full directory <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-4">
        <?php foreach ($packages as $pkg): ?>
            <div class="col-md-4">
                <div class="pt-card h-100 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge badge-matcha rounded-pill px-3 py-1"><?= esc($pkg['category']) ?></span>
                        <span class="small text-muted"><i class="bi bi-clock me-1"></i><?= esc($pkg['duration']) ?></span>
                    </div>
                    <h5 class="fw-bold mb-2"><?= esc($pkg['package_name']) ?></h5>
                    <p class="text-muted small flex-grow-1"><?= esc($pkg['privileges']) ?></p>
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <span class="fs-5 fw-bold" style="color: #5F826E;">RM <?= number_format($pkg['price'], 2) ?></span>
                        <a href="<?= base_url('booking') ?>" class="btn btn-matcha btn-sm rounded-pill px-3">Book Slot</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="pt-card p-4 p-md-5 text-center" style="background-color: #E9F1EC; border: none;">
    <h3 class="fw-bold mb-2">Planning a weekend hangout or team outing?</h3>
    <p class="text-muted mb-4">Create an account in under a minute to book your preferred date and time slot.</p>
    <a href="<?= base_url('register') ?>" class="btn btn-coral rounded-pill px-4 py-2">Create Free Account</a>
</section>

<?= $this->endSection() ?>
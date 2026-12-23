<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="text-center mb-5">
    <span class="badge badge-matcha rounded-pill px-3 py-2 mb-2">Directory</span>
    <h1 class="fw-bold mb-2">Packages, Spaces &amp; Our Crew</h1>
    <p class="text-muted">Everything you can expect when you drop by Paw &amp; Tuft.</p>
</div>

<h3 class="fw-bold mb-3">Workshop &amp; Café Packages</h3>
<div class="row g-4 mb-5">
    <?php foreach ($packages as $pkg): ?>
        <div class="col-md-4">
            <div class="pt-card h-100 overflow-hidden d-flex flex-column">
                <img src="<?= base_url(esc($pkg['image_url'] ?? 'images/pkg_standard.jpg')) ?>"
                     alt="<?= esc($pkg['package_name']) ?>"
                     class="w-100 object-fit-cover"
                     style="height: 190px;"
                     onerror="this.style.display='none'">
                <div class="p-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge badge-matcha rounded-pill"><?= esc($pkg['category']) ?></span>
                        <span class="small text-muted"><?= esc($pkg['duration']) ?></span>
                    </div>
                    <h5 class="fw-bold mb-2"><?= esc($pkg['package_name']) ?></h5>
                    <p class="text-muted small flex-grow-1"><?= esc($pkg['privileges']) ?></p>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="fw-bold fs-5" style="color: #5F826E;">RM <?= number_format($pkg['price'], 2) ?></span>
                        <a href="<?= base_url('booking') ?>" class="btn btn-coral btn-sm rounded-pill px-3">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<h3 class="fw-bold mb-3">Our Facilities</h3>
<div class="row g-4 mb-5">
    <?php foreach ($facilities as $item): ?>
        <div class="col-md-6">
            <div class="pt-card h-100 p-4 d-flex flex-column flex-sm-row gap-3 align-items-sm-center">
                <img src="<?= base_url(esc($item['image_url'] ?? '')) ?>"
                     alt="<?= esc($item['name']) ?>"
                     class="rounded-4 object-fit-cover flex-shrink-0"
                     style="width: 110px; height: 110px;"
                     onerror="this.style.display='none'">
                <div>
                    <h5 class="fw-bold mb-1"><?= esc($item['name']) ?></h5>
                    <p class="text-muted small mb-0"><?= esc($item['description']) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<h3 class="fw-bold mb-3">Meet the Instructors</h3>
<div class="row g-4 mb-5">
    <?php foreach ($instructors as $item): ?>
        <div class="col-md-6">
            <div class="pt-card h-100 p-4 d-flex flex-column flex-sm-row gap-3 align-items-sm-center">
                <img src="<?= base_url(esc($item['image_url'] ?? '')) ?>"
                     alt="<?= esc($item['name']) ?>"
                     class="rounded-circle object-fit-cover flex-shrink-0"
                     style="width: 90px; height: 90px;"
                     onerror="this.style.display='none'">
                <div>
                    <span class="badge badge-coral rounded-pill mb-1">Instructor</span>
                    <h5 class="fw-bold mb-1"><?= esc($item['name']) ?></h5>
                    <p class="text-muted small mb-0"><?= esc($item['description']) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<h3 class="fw-bold mb-3">Our Resident Pets</h3>
<div class="row g-4">
    <?php foreach ($pets as $item): ?>
        <div class="col-md-6">
            <div class="pt-card h-100 p-4 d-flex flex-column flex-sm-row gap-3 align-items-sm-center">
                <img src="<?= base_url(esc($item['image_url'] ?? '')) ?>"
                     alt="<?= esc($item['name']) ?>"
                     class="rounded-4 object-fit-cover flex-shrink-0"
                     style="width: 100px; height: 100px;"
                     onerror="this.style.display='none'">
                <div>
                    <span class="badge badge-matcha rounded-pill mb-1">Resident Pet</span>
                    <h5 class="fw-bold mb-1"><?= esc($item['name']) ?></h5>
                    <p class="text-muted small mb-0"><?= esc($item['description']) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>
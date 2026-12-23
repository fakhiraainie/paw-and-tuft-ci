<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center mb-5">
    <div class="col-lg-8 text-center">
        <span class="badge badge-coral rounded-pill px-3 py-2 mb-3">Our Story</span>
        <h1 class="fw-bold mb-3">Two cozy hobbies under one roof</h1>
        <p class="text-muted fs-5">
            Paw &amp; Tuft started with a simple idea: combining the calm joy of hanging out with friendly pets and the creative fun of tufting your own rug—all with a good cup of matcha in hand.
        </p>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="pt-card p-4 h-100">
            <i class="bi bi-cup-hot fs-2 mb-3 d-block" style="color: #5F826E;"></i>
            <h5 class="fw-bold">Slow Café Vibes</h5>
            <p class="text-muted small mb-0">
                Take a break from busy screens. Our lounge is quiet, bright, and designed for relaxed conversations and good drinks.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="pt-card p-4 h-100">
            <i class="bi bi-brush fs-2 mb-3 d-block" style="color: #EB6B56;"></i>
            <h5 class="fw-bold">Hands-On Workshops</h5>
            <p class="text-muted small mb-0">
                Never held a tufting gun before? No worries. Our friendly artists guide you step-by-step from sketching to finishing your rug.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="pt-card p-4 h-100">
            <i class="bi bi-shield-check fs-2 mb-3 d-block" style="color: #5F826E;"></i>
            <h5 class="fw-bold">Pet Welfare First</h5>
            <p class="text-muted small mb-0">
                Our resident cats and pups get regular rest breaks, vet checks, and plenty of love in a clean, sanitized play zone.
            </p>
        </div>
    </div>
</div>

<div class="pt-card p-4 p-md-5">
    <div class="row align-items-center g-4">
        <div class="col-md-7">
            <h4 class="fw-bold mb-2">Visit Us</h4>
            <p class="text-muted mb-3">We're open Tuesday to Sunday, 10:00 AM – 8:00 PM. Walk-ins are welcome for the café, while tufting workshops are best booked ahead so we can prep your frame.</p>
            <p class="mb-1"><i class="bi bi-geo-alt me-2" style="color: #EB6B56;"></i>No. 28, Jalan Kreatif, Kuala Lumpur</p>
            <p class="mb-1"><i class="bi bi-telephone me-2" style="color: #EB6B56;"></i>012-345 6789</p>
            <p class="mb-0"><i class="bi bi-envelope me-2" style="color: #EB6B56;"></i>hello@pawandtuft.com</p>
        </div>
        <div class="col-md-5 text-md-end">
            <a href="<?= base_url('directory') ?>" class="btn btn-matcha rounded-pill px-4 py-2 me-2 mb-2">View Directory</a>
            <a href="<?= base_url('booking') ?>" class="btn btn-coral rounded-pill px-4 py-2 mb-2">Book a Session</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
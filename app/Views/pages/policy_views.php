<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="text-center mb-5">
            <span class="badge badge-matcha rounded-pill px-3 py-2 mb-2">House Rules</span>
            <h1 class="fw-bold mb-2">Café &amp; Workshop Policies</h1>
            <p class="text-muted">A few simple guidelines so every guest and pet has a great time.</p>
        </div>

        <div class="pt-card p-4 mb-4">
            <h5 class="fw-bold mb-2"><i class="bi bi-calendar-check me-2" style="color: #5F826E;"></i>Bookings &amp; Cancellations</h5>
            <ul class="text-muted mb-0">
                <li>Please arrive 10 minutes before your session starts so we can get you settled in.</li>
                <li>Rescheduling is free if you let us know at least 24 hours before your booking date.</li>
                <li>No-shows or last-minute cancellations within 24 hours are non-refundable.</li>
            </ul>
        </div>

        <div class="pt-card p-4 mb-4">
            <h5 class="fw-bold mb-2"><i class="bi bi-heart me-2" style="color: #EB6B56;"></i>Pet Lounge Etiquette</h5>
            <ul class="text-muted mb-0">
                <li>Wash or sanitize your hands before entering and leaving the pet lounge.</li>
                <li>Please be gentle—avoid chasing, waking sleeping pets, or forcing them to be picked up.</li>
                <li>Only feed pets the treats provided by our staff; no outside food or drinks for them.</li>
            </ul>
        </div>

        <div class="pt-card p-4 mb-4">
            <h5 class="fw-bold mb-2"><i class="bi bi-tools me-2" style="color: #5F826E;"></i>Workshop Safety</h5>
            <ul class="text-muted mb-0">
                <li>Listen to the short safety briefing before using the tufting gun.</li>
                <li>Keep long hair tied back and wear comfortable closed-toe shoes during your session.</li>
                <li>Guests under 12 must be accompanied by an adult while in the studio area.</li>
            </ul>
        </div>

        <div class="pt-card p-4">
            <h5 class="fw-bold mb-2"><i class="bi bi-shield-lock me-2" style="color: #EB6B56;"></i>Privacy Notice</h5>
            <p class="text-muted mb-0">
                We only collect the account details needed to manage your bookings and contact you about your sessions. Your personal information is kept private and is never shared with third parties.
            </p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center py-3">
    <div class="col-lg-7">
        <div class="mb-4">
            <h2 class="fw-bold mb-1" style="color: #1E4D3B;">Edit Profile</h2>
            <p class="text-muted mb-0">Keep your contact details up to date for bookings.</p>
        </div>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger rounded-4">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="pt-card p-4 p-md-5">
            <form action="<?= base_url('profile/update') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="full_name" class="form-label fw-semibold">Full Name</label>
                    <input type="text" class="form-control rounded-3" id="full_name" name="full_name"
                           value="<?= esc(old('full_name', $user['full_name'] ?? '')) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input type="email" class="form-control rounded-3 bg-light" id="email"
                           value="<?= esc($user['email'] ?? '') ?>" disabled>
                    <small class="text-muted">Email can't be changed here.</small>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Phone Number</label>
                    <input type="text" class="form-control rounded-3" id="phone" name="phone"
                           value="<?= esc(old('phone', $user['phone'] ?? '')) ?>" placeholder="e.g. 012-345 6789">
                </div>

                <div class="mb-4">
                    <label for="address" class="form-label fw-semibold">Address</label>
                    <textarea class="form-control rounded-3" id="address" name="address" rows="3"
                              placeholder="Your mailing address"><?= esc(old('address', $user['address'] ?? '')) ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-coral rounded-pill px-4">
                        Save Changes
                    </button>
                    <a href="<?= base_url('profile') ?>" class="btn btn-outline-matcha rounded-pill px-4">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
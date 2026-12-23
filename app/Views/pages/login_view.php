<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="pt-card p-4 p-md-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-1">Welcome back</h2>
                <p class="text-muted small mb-0">Log in to manage your bookings and profile.</p>
            </div>

            <form action="<?= base_url('login-process') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email address</label>
                    <input type="email" class="form-control rounded-3" id="email" name="email"
                           value="<?= esc(old('email')) ?>" placeholder="you@example.com" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" class="form-control rounded-3" id="password" name="password"
                           placeholder="Enter your password" required>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                    <label class="form-check-label small text-muted" for="remember">
                        Remember me on this device
                    </label>
                </div>

                <button type="submit" class="btn btn-coral w-100 rounded-pill py-2 mb-3">
                    Log In
                </button>

                <p class="text-center small text-muted mb-0">
                    New to Paw &amp; Tuft?
                    <a href="<?= base_url('register') ?>" class="fw-semibold text-decoration-none" style="color: #5F826E;">Create an account</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Paw & Tuft</title>
</head>
<body>

    <h2>Login to Paw & Tuft</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <p style="color: red;">
            <?= session()->getFlashdata('error') ?>
        </p>
    <?php endif; ?>

    <form action="<?= base_url('login-process') ?>" method="post">
        <?= csrf_field() ?>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>

        <br><br>

    <label>
        <input type="checkbox" name="remember_me" value="1">
        Remember Me
    </label>

        <br><br>

        <button type="submit">Login</button>
    </form>

</body>
</html>
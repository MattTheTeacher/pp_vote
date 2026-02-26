<h1>Login</h1>

<?php if (!empty($errors['general'])): ?>
    <div class="error"><?= e($errors['general']) ?></div>
<?php endif; ?>

<form method="post" action="index.php?page=login-post" class="form">
    <label>Email</label>
    <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
    <?php if (!empty($errors['email'])): ?><div class="error"><?= e($errors['email']) ?></div><?php endif; ?>

    <label>Password</label>
    <input type="password" name="password" required>
    <?php if (!empty($errors['password'])): ?><div class="error"><?= e($errors['password']) ?></div><?php endif; ?>

    <button type="submit">Login</button>
</form>

<p class="hint">Teacher setup: run <code>?page=seed-admin&amp;key=SEED</code> once to create the demo admin user.</p>

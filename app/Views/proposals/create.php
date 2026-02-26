<h1>Create Proposal</h1>

<form method="post" action="index.php?page=proposals-store" class="form">
    <label>Title</label>
    <input type="text" name="title" value="<?= e($old['title'] ?? '') ?>" required>
    <?php if (!empty($errors['title'])): ?><div class="error"><?= e($errors['title']) ?></div><?php endif; ?>

    <label>Description</label>
    <textarea name="description" rows="6" required><?= e($old['description'] ?? '') ?></textarea>
    <?php if (!empty($errors['description'])): ?><div class="error"><?= e($errors['description']) ?></div><?php endif; ?>

    <button type="submit">Create</button>
</form>

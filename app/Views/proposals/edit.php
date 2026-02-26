<h1>Edit Proposal</h1>

<form method="post" action="index.php?page=proposals-update" class="form">
    <input type="hidden" name="id" value="<?= (int)$proposal['id'] ?>">

    <label>Title</label>
    <input type="text" name="title" value="<?= e($proposal['title']) ?>" required>
    <?php if (!empty($errors['title'])): ?><div class="error"><?= e($errors['title']) ?></div><?php endif; ?>

    <label>Description</label>
    <textarea name="description" rows="6" required><?= e($proposal['description']) ?></textarea>
    <?php if (!empty($errors['description'])): ?><div class="error"><?= e($errors['description']) ?></div><?php endif; ?>

    <button type="submit">Update</button>
</form>

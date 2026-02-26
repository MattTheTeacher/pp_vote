<h1><?= e($proposal['title']) ?></h1>

<p class="meta">Created: <?= e($proposal['created_at']) ?></p>

<p><?= nl2br(e($proposal['description'])) ?></p>

<p>
    <a href="index.php?page=proposals">Back to list</a>
    <?php if (is_logged_in()): ?>
        | <a href="index.php?page=proposals-edit&id=<?= (int)$proposal['id'] ?>">Edit</a>
        | <a href="index.php?page=proposals-delete&id=<?= (int)$proposal['id'] ?>">Delete</a>
    <?php endif; ?>
</p>

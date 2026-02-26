<h1>Proposals</h1>

<?php if (isset($_GET['deleted'])): ?>
    <div class="success">Proposal deleted successfully.</div>
<?php endif; ?>

<?php if (empty($proposals)): ?>
    <p>No proposals yet.</p>
<?php else: ?>
<table class="table">
    <thead>
        <tr>
            <th>Title</th>
            <th>Created</th>
            <th class="actions">Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($proposals as $proposal): ?>
        <tr>
            <td><a href="index.php?page=proposal&id=<?= (int)$proposal['id'] ?>"><?= e($proposal['title']) ?></a></td>
            <td><?= e($proposal['created_at']) ?></td>
            <td class="actions">
                <a href="index.php?page=proposal&id=<?= (int)$proposal['id'] ?>">View</a>
                <?php if (is_logged_in()): ?>
                    | <a href="index.php?page=proposals-edit&id=<?= (int)$proposal['id'] ?>">Edit</a>
                    | <a href="index.php?page=proposals-delete&id=<?= (int)$proposal['id'] ?>">Delete</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

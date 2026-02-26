<h1>Delete Proposal</h1>

<div class="warning">
    <p><strong>Are you sure?</strong> This will permanently delete the proposal:</p>
    <p><strong><?= e($proposal['title']) ?></strong></p>
</div>

<form method="post" action="index.php?page=proposals-destroy" class="form">
    <input type="hidden" name="id" value="<?= (int)$proposal['id'] ?>">
    <button type="submit" class="danger">Yes, delete</button>
    <a class="button" href="index.php?page=proposal&id=<?= (int)$proposal['id'] ?>">Cancel</a>
</form>

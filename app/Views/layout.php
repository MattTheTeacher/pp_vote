<?php
// layout.php receives:
// - $viewFile: absolute path to the view being rendered
// - any extracted $data from BaseController::render()
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>pp_vote</title>
</head>
<body>

  <nav>
    <a href="?page=proposals">Proposals</a>

    <?php if (!empty($_SESSION['user_id'])): ?>
      <a href="?page=create">Create</a>
      <a href="?page=logout">Logout</a>
    <?php else: ?>
      <a href="?page=login">Login</a>
    <?php endif; ?>

    <?php if (!empty($_SESSION['user_email'])): ?>
      <span style="margin-left:10px;">(<?=$_SESSION['user_email']?>)</span>
    <?php endif; ?>
  </nav>

  <main>
    <?php require $viewFile; ?>
  </main>

</body>
</html>

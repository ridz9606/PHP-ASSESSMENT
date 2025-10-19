<?php
session_start();
require_once 'db_config.php';
$mysqli = db_connect();

// Fetch all feedback rows (most recent first)
$res = $mysqli->query('SELECT id, name, contact, order_number, rating, comments, created_at FROM feedback ORDER BY created_at DESC');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>All Feedback</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
  <h1>Feedback Entries</h1>

  <?php if(!empty($_SESSION['flash'])): ?>
    <div class="flash"><?= htmlspecialchars($_SESSION['flash']) ?></div>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>

  <table class="feedback-table">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Order #</th>
        <th>Rating</th>
        <th>Comments</th>
        <th>Submitted</th>
      </tr>
    </thead>
    <tbody>
    <?php if($res && $res->num_rows > 0): $i=0; while($row = $res->fetch_assoc()): $i++; ?>
      <tr>
        <td><?= $i ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['contact']) ?></td>
        <td><?= htmlspecialchars($row['order_number']) ?></td>
        <td class="stars" data-rating="<?= (int)$row['rating'] ?>">
          <?php
            $r = (int)$row['rating'];
            for($s=1;$s<=5;$s++){
              echo $s <= $r ? '★' : '☆';
            }
          ?>
        </td>
        <td><?= nl2br(htmlspecialchars($row['comments'])) ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>
      </tr>
    <?php endwhile; else: ?>
      <tr><td colspan="7" class="muted">No feedback submitted yet.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>

  <div class="actions">
    <a href="index.php" class="button">Add Feedback</a>
  </div>

  <footer class="muted small">Exported from CORE PHP ASSESSMENT project</footer>
</main>
</body>
</html>

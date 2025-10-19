<?php
session_start();
// generate a simple math captcha
$a = rand(1,9);
$b = rand(1,9);
$_SESSION['captcha_answer'] = $a + $b;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Restaurant Feedback</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
  <h1>Restaurant Feedback</h1>
  <form action="save_feedback.php" method="post" class="card">
    <label for="name">Full Name</label>
    <input id="name" name="name" required maxlength="100" />

    <label for="contact">Contact (email or phone)</label>
    <input id="contact" name="contact" required maxlength="100" />

    <label for="order_number">Order Number</label>
    <input id="order_number" name="order_number" maxlength="50" />

    <label for="rating">Rating</label>
    <div class="rating-input">
      <?php for($i=5;$i>=1;$i--): ?>
        <input type="radio" id="star<?=$i?>" name="rating" value="<?=$i?>" <?= $i===5 ? 'checked' : ''?>>
        <label for="star<?=$i?>">★</label>
      <?php endfor; ?>
    </div>

    <label for="comments">Comments</label>
    <textarea id="comments" name="comments" rows="5" maxlength="1000"></textarea>

    <label for="captcha">What is <?php echo $a . ' + ' . $b; ?> ?</label>
    <input id="captcha" name="captcha" required />

    <div class="actions">
      <button type="submit">Submit Feedback</button>
      <a class="muted" href="display_feedback.php">View All Feedback</a>
    </div>
  </form>

  <footer class="muted small">Built for CORE PHP ASSESSMENT - pastel theme</footer>
</main>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['comment'])) {
  $comment = $_POST['comment'];
  // ❌ Rentan: tidak ada filtering!
  file_put_contents('comments.txt', $comment . "\n", FILE_APPEND);
}
header('Location: index.php');
exit();
?>

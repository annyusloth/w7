<?php
require_once 'header.php';
require_once 'db.php';

// 只有管理員能刪
if (!$is_admin) {
  echo '<div class="container mt-4"><div class="alert alert-danger">只有管理員可以刪除活動。</div></div>';
  require_once 'footer.php';
  exit;
}

$rawId = $_GET['id'] ?? $_POST['id'] ?? '';
$id = ctype_digit((string)$rawId) ? (int)$rawId : 0;

if ($id > 0) {
  $sql  = "DELETE FROM event WHERE id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
}
mysqli_close($conn);
header("Location: index.php");
exit;

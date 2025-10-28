<?php
require_once 'header.php';
require_once 'db.php';

// 只有管理員能進
if (!$is_admin) {
  echo '<div class="container mt-4"><div class="alert alert-danger">只有管理員可以新增活動。</div></div>';
  require_once 'footer.php';
  exit;
}

$msg = '';
$name = $description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $description = trim($_POST['description'] ?? '');

  if ($name !== '' && $description !== '') {
    $sql  = "INSERT INTO event (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $name, $description);
    if ($stmt->execute()) {
      header("Location: index.php"); exit;
    } else {
      $msg = "<div class='alert alert-danger mt-3'>新增失敗：{$conn->error}</div>";
    }
    $stmt->close();
  } else {
    $msg = "<div class='alert alert-warning mt-3'>請填寫「活動名稱」與「活動說明」。</div>";
  }
}
?>
<div class="container mt-4">
  <h3 class="mb-3">新增活動</h3>
  <form action="activity_insert.php" method="post">
    <div class="mb-3">
      <label for="_name" class="form-label">活動名稱</label>
      <input type="text" class="form-control" id="_name" name="name" required
             value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="mb-3">
      <label for="_description" class="form-label">活動說明</label>
      <textarea class="form-control" id="_description" name="description" rows="6" required><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">送出</button>
    <a href="index.php" class="btn btn-secondary ms-2">返回首頁</a>
    <?=$msg?>
  </form>
</div>
<?php mysqli_close($conn); require_once 'footer.php'; ?>

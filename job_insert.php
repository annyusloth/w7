<?php
require_once 'header.php';

require_once 'db.php';
$msg = '';

// 如果按了「送出」
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $company = trim($_POST['company'] ?? '');
  $content = trim($_POST['content'] ?? '');

  if ($company !== '' && $content !== '') {
    $sql  = "INSERT INTO job (company, content) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $company, $content);
    if ($stmt->execute()) {
      // 成功訊息（或改成導回列表頁）
      $msg = "<div class='alert alert-success mt-3'>新增成功！</div>";
      // 清空欄位（使用者體感好）
      $company = $content = '';
    } else {
      $msg = "<div class='alert alert-danger mt-3'>新增失敗：{$conn->error}</div>";
    }
    $stmt->close();
  } else {
    $msg = "<div class='alert alert-warning mt-3'>請把「求才廠商」與「求才內容」都填寫。</div>";
  }
}
?>

<div class="container">
  <form action="job_insert.php" method="post">
    <div class="mb-3 row">
      <label for="_company" class="col-sm-2 col-form-label">求才廠商</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" name="company" id="_company"
               placeholder="公司名稱" required
               value="<?= htmlspecialchars($company ?? '', ENT_QUOTES, 'UTF-8') ?>">
      </div>
    </div>
    <div class="mb-3">
      <label for="_content" class="form-label">求才內容</label>
      <textarea class="form-control" name="content" id="_content" rows="10" required><?= htmlspecialchars($content ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>
    <input class="btn btn-primary" type="submit" value="送出">
    <?=$msg?>
  </form>
</div>

<?php
mysqli_close($conn);
require_once 'footer.php';

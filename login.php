<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']); // 清除錯誤訊息以免重複出現
?>
<?php include 'header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h2 class="mb-4">登入</h2>
    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" action="login_process.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>">
      <div class="mb-3">
        <label class="form-label">帳號</label>
        <input type="text" name="account" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">密碼</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">登入</button>
    </form>
  </div>
</div>
<?php include 'footer.php'; ?>


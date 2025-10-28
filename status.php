<?php
// include 'login_process.php';
include 'header.php';

// 預設參數
$fee = null;

// 取得使用者資訊（若未登入則 require_login() 通常會處理）
$user = $_SESSION['user'] ?? null;

?>
<h2 class="mb-4">迎新茶會報名</h2>
<form method="post" class="mb-3">
  <div class="mb-3">
    <label class="form-label">晚餐需求</label><br>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="meal" id="meal_yes" value="yes" required>
      <label class="form-check-label" for="meal_yes">需要用餐</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="meal" id="meal_no" value="no">
      <label class="form-check-label" for="meal_no">不需要用餐</label>
    </div>
  </div>
  <button type="submit" class="btn btn-primary">送出</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // 防止未定義 index
  $meal = isset($_POST['meal']) ? strtolower($_POST['meal']) : 'no';

  $name = htmlspecialchars($user['name'] ?? '');
  $role = strtolower(trim($user['role'] ?? '')); // 確保沒有空格並將字母轉為小寫

 
  if ($role === 't' || $role === 'teacher' || $role === 'M' || $role === 'm' || $role === 'manager') {
    $fee = 0;
  } else {
    // 其他角色依照晚餐需求決定費用
    $fee = ($meal === 'yes') ? 60 : 0;
  }

  echo "<div class='alert alert-info'>";
  echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "，您的報名費用為 <strong>" . htmlspecialchars((string)$fee, ENT_QUOTES, 'UTF-8') . " 元</strong>。";
  echo "</div>";
}

include 'footer.php';
?>
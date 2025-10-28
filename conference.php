<?php

include 'header.php';

$fee = null;
$user = $_SESSION['user'] ?? null;

?>
<h2 class="mb-4">資管一日營報名</h2>
<form method="post" class="mb-3">
  <div class="mb-3">
    <label class="form-label">參加場次</label><br>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="session[]" id="morning" value="morning">
      <label class="form-check-label" for="morning">上午場 (150元)</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="session[]" id="afternoon" value="afternoon">
      <label class="form-check-label" for="afternoon">下午場 (100元)</label>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">午餐</label><br>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="lunch" id="lunch_yes" value="yes">
      <label class="form-check-label" for="lunch_yes">要 (+50元)</label>
    </div>
  </div>
  <button type="submit" class="btn btn-primary">送出</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8');
  $role = strtolower($user['role'] ?? '');

 
  $fee = 0;
  $sessions = isset($_POST['session']) && is_array($_POST['session']) ? $_POST['session'] : [];
  foreach ($sessions as $s) {
    $s = strtolower(trim($s));
    if ($s === 'morning') $fee += 150;
    if ($s === 'afternoon') $fee += 100;
  }
  $lunch = isset($_POST['lunch']) && $_POST['lunch'] === 'yes';
  if ($lunch) $fee += 50;

  
  if ($role === 't' || $role === 'teacher' || $role === 'M' || $role === 'm' || $role === 'manager') {
    $fee = 0;
}


  echo "<div class='alert alert-info'>";
  echo $name . "，您的報名費用為 <strong>" . htmlspecialchars((string)$fee, ENT_QUOTES, 'UTF-8') . " 元</strong>。";
  echo "</div>";
}

include 'footer.php';
?>
   
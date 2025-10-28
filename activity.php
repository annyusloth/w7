<?php
require_once "header.php";
require_once "db.php";

$sql = "SELECT id, title, description, date FROM activity ORDER BY date DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
  <div class="d-flex align-items-center mb-3">
    <h5 class="mb-0">活動列表</h5>
    <div class="ms-auto">
      <a href="activity_insert.php" class="btn btn-primary btn-sm fw-bold"
         style="width:32px;height:32px;line-height:30px;text-align:center;padding:0;">＋</a>
    </div>
  </div>

  <table class="table table-striped table-bordered table-hover align-middle">
    <thead class="table-primary">
      <tr>
        <th style="width:10%">編號</th>
        <th style="width:25%">活動名稱</th>
        <th>活動說明</th>
        <th style="width:15%">日期</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
        <td><?= htmlspecialchars($row['date']) ?></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php
mysqli_close($conn);
require_once "footer.php";
?>


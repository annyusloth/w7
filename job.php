<?php
require_once "header.php";
?>
<!-- DataTable & Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/2.3.0/css/dataTables.bootstrap5.css" rel="stylesheet">

<?php
try {
  require_once 'db.php';
  $sql="select * from job";
  $result = mysqli_query($conn, $sql);
?>
<div class="container mt-4">
<table id="job_table" class="table table-striped table-bordered table-hover">
  <thead class="table-primary">
    <tr>
      <th>求才廠商</th>
      <th>求才內容</th>
      <th>日期</th>
    </tr>
  </thead>
  <tbody>
  <?php while($row = mysqli_fetch_assoc($result)) {?>
    <tr>
      <td><?=htmlspecialchars($row["company"])?></td>
      <td><?=htmlspecialchars($row["content"])?></td>
      <td><?=htmlspecialchars($row["pdate"])?></td>


    </tr>
  <?php } ?>
  </tbody>
</table>
</div>

<!-- 右上角：新增按鈕 -->
<div class="col-auto ms-auto">
  <!-- 若沒有載入 Bootstrap Icons，使用這顆（顯示「＋」） -->
  <a href="job_insert.php" class="btn btn-primary btn-sm fw-bold" aria-label="新增求才">＋</a>

  <!-- 如果你有載入 Bootstrap Icons，想用小圖示就把上面那顆註解，改用下面這顆 -->
  <!--
  <a href="job_insert.php" class="btn btn-primary btn-sm" aria-label="新增求才">
    <i class="bi bi-plus-lg"></i>
  </a>
  -->
</div>
 

<?php
  mysqli_close($conn);
}
catch(Exception $e) {
  echo 'Message: ' .$e->getMessage();
}
?>
<!-- jQuery, DataTable, Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.3.0/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.3.0/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script>
  $(document).ready(function() {
    $('#job_table').DataTable();
  });
</script>
<?php require_once "footer.php"; ?>
<?php
// 載入共用標頭與資料庫連線
include "header.php";
include "db.php";

// 讀活動資料
$sql = "SELECT id, name, description FROM event ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">

  <!-- 只有管理員可見：新增活動 -->
  <?php if ($is_admin) { ?>
    <div class="d-flex justify-content-end mb-3">
      <a href="activity_insert.php" class="btn btn-primary">＋ 新增活動</a>
    </div>
  <?php } ?>

  <div class="row">
    <?php if ($result && mysqli_num_rows($result) > 0) { ?>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="col-md-6 mb-4">
          <div class="card h-100">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title mb-2"><?= htmlspecialchars($row['name']) ?></h5>
              <p class="card-text flex-grow-1"><?= nl2br(htmlspecialchars($row['description'])) ?></p>

              <div class="d-flex justify-content-between align-items-center mt-2">
                <div>
                  <?php if ($row['name'] === '迎新茶會') { ?>
                    <a href="status.php" class="btn btn-primary">報名去</a>
                  <?php } elseif ($row['name'] === '資管一日營') { ?>
                    <a href="conference.php" class="btn btn-primary">報名去</a>
                  <?php } else { ?>
                    <a href="#" class="btn btn-secondary">更多資訊</a>
                  <?php } ?>
                </div>

                <!-- 只有管理員可見：刪除 -->
                <?php if ($is_admin) { ?>
                  <div>
                    <a href="activity_delete.php?id=<?= (int)$row['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('確定要刪除「<?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?>」嗎？');">
                      刪除
                    </a>
                  </div>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    <?php } else { ?>
      <div class="col-12">
        <div class="alert alert-info">目前沒有活動。</div>
      </div>
    <?php } ?>
  </div>
</div>

<?php
mysqli_close($conn);
include "footer.php";
?>

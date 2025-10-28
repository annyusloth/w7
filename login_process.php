<?php
// login_process.php (重寫)
// 功能：接收 POST 的 account & password，使用資料庫驗證（prepared statements）
// 成功：設定 $_SESSION['user'] = ['account'=>..., 'name'=>..., 'role'=>...] 並導向 index.php 或 redirect
// 失敗：導回 login.php 並傳 err=1（帳密錯誤）或 err=2（未輸入）

session_start();

// 1) 載入 DB 連線（請確保 week6/db.php 存在，並建立 $conn）
$dbPath = __DIR__ . '/db.php';
if (file_exists($dbPath)) {
    require_once $dbPath; // 建立 $conn
} else {
    $conn = null;
}

// 2) 只接受 POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// 3) 取得輸入並基本驗證
$account = mysqli_real_escape_string($conn,$_POST['account'] );
$password =  mysqli_real_escape_string($conn,$_POST['password'] );


if ($account === '' || $password === '') {
    header('Location: login.php?err=2');
    exit;
}


$USE_HASHED_PASSWORDS = false; // 若改為 true，請確保資料庫 password 欄為 password_hash() 的輸出

$user = null;

if (!empty($conn) && !mysqli_connect_errno()) {
    if ($USE_HASHED_PASSWORDS) {
        // B 流程：先按 account 查詢
        $sql = "SELECT * FROM `user` WHERE `account` = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $account);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            if ($res) {
                $row = mysqli_fetch_assoc($res);
                if ($row && password_verify($password, $row['password'])) {
                    $user = $row;
                }
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        // A 流程：一次比對 account + password
        $sql = "SELECT * FROM `user` WHERE `account` = ? AND `password` = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ss', $account, $password);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            if ($res) {
                $row = mysqli_fetch_assoc($res);
                if ($row) $user = $row;
            }
            mysqli_stmt_close($stmt);
        }
    }
}




// 6) 輸出結果
if ($user) {
    // 統一 session 結構
    $_SESSION['user'] = [
        'account' => $user['account'] ?? $account,
        'name' => $user['name'] ?? ($user['fullname'] ?? ''),
        'role' => $user['role'] ?? ''
    ];
    // 相容性欄位
    $_SESSION['login'] = true;
    $_SESSION['uid'] = isset($user['id']) ? (int)$user['id'] : null;

    $redirect = $_GET['redirect'] ?? 'index.php';
    header('Location: ' . urldecode($redirect));
    exit;
} else {
    header('Location: login.php?err=1');
    exit;
}

?><?php
// login_process.php
session_start();
require_once "db.php"; // 內含 $conn = mysqli_connect(...);

try {
  // 1) 基本驗證：是否收到必填欄位
  $account  = isset($_POST['account'])  ? trim($_POST['account'])  : '';
  $password = isset($_POST['password']) ? trim($_POST['password']) : '';

  if ($account === '' || $password === '') {
    header("Location: login.php?err=2");
    exit;
  }

  // 2) 依今天課程觀念：帳號唯一 → 只查一筆即可（不用迴圈）
  //    注意：`user` 為 MySQL 保留字，建議加反引號避免衝突
  $sql  = "SELECT `id`, `account`, `password`, `name`, `role`
           FROM `user`
           WHERE `account` = ?
           LIMIT 1";

  $stmt = mysqli_prepare($conn, $sql);
  if ($stmt === false) {
    throw new Exception("預備查詢失敗：" . mysqli_error($conn));
  }

  mysqli_stmt_bind_param($stmt, "s", $account);
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);

  if ($res === false) {
    throw new Exception("查詢執行失敗：" . mysqli_error($conn));
  }

  // 3) 檢查是否有此帳號
  if ($row = mysqli_fetch_assoc($res)) {
    $hashOrPlain = $row['password'];

    // 🔐 如果資料庫已用 password_hash() 儲存，請把這個開關改成 true
    $USE_HASHED_PASSWORDS = false;

    $passOK = false;
    if ($USE_HASHED_PASSWORDS) {
      // 雜湊驗證
      $passOK = password_verify($password, $hashOrPlain);
    } else {
      // 明碼比對（教學用；正式上線請改為雜湊）
      $passOK = ($password === $hashOrPlain);
    }

    if ($passOK) {
      // 4) 登入成功 → 設定 Session，導回首頁或原頁
      $_SESSION['login']   = true;
      $_SESSION['uid']     = (int)$row['id'];
      $_SESSION['account'] = $row['account'];
      $_SESSION['name']    = $row['name']; // 給 header/頁面顯示
      $_SESSION['role']    = $row['role']; // 若有權限控管可使用
      $_SESSION['user_id'] = (int)$user['id'];
      $_SESSION['account'] = $user['account'];
      $_SESSION['name']    = $user['name'];
      $_SESSION['role']    = trim((string)$user['role']); // 👈 這行是關鍵！


      // 與你現有的 check_login.php 相容性：常見是檢查 $_SESSION['login'] 是否為 true
      header("Location: index.php");
      exit;
    } else {
      // 密碼錯誤
      header("Location: login.php?err=1");
      exit;
    }
  } else {
    // 查無帳號
    header("Location: login.php?err=1");
    exit;
  }
}
catch (Exception $e) {
  // 例外處理（可寫 log）
  // 開發期可 echo，正式上線建議導回錯誤頁
  // echo "系統錯誤：" . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
  header("Location: login.php?err=1");
  exit;
}
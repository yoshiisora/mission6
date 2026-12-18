<?php
session_start();
require_once 'db.php';

if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit();
}

$group_code = $_SESSION['group_code'];
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

if(isset($_POST['submit'])){
    $shop_name = $_POST['shop_name'];
    $area = $_POST['area'];
    $category = $_POST['category'];
    $url = $_POST['url'];
    $memo = $_POST['memo'];

    $sql_insert = "INSERT INTO shops (group_code, user_id, shop_name, area, category, url, memo) VALUES (:group_code, :user_id, :shop_name, :area, :category, :url, :memo)";
    $stmt_insert = $pdo->prepare($sql_insert);
    $stmt_insert->bindParam(':group_code', $group_code);
    $stmt_insert->bindParam(':user_id', $user_id);
    $stmt_insert->bindParam(':shop_name', $shop_name);
    $stmt_insert->bindParam(':area', $area);
    $stmt_insert->bindParam(':category', $category);
    $stmt_insert->bindParam(':url', $url);
    $stmt_insert->bindParam(':memo', $memo);
    $stmt_insert->execute();
}

if(isset($_POST['toggle_status'])){
    $id = $_POST['id'];
    $new_status = ($_POST['current_status'] == 0) ? 1 : 0;

    $sql_update = "UPDATE shops SET status = :status WHERE id = :id";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->bindParam(':status', $new_status);
    $stmt_update->bindParam(':id', $id);
    $stmt_update->execute();
}

if(isset($_POST['delete'])){
    $id = $_POST['id'];

    $sql_delete = "DELETE FROM shops WHERE id = :id";
    $stmt_delete = $pdo->prepare($sql_delete);
    $stmt_delete->bindParam(':id', $id);
    $stmt_delete->execute();
}

$sql_select = "SELECT * FROM shops WHERE group_code = :group_code ORDER BY status ASC, id DESC";
$stmt_select = $pdo->prepare($sql_select);
$stmt_select->bindParam(':group_code', $group_code);
$stmt_select->execute();
$results = $stmt_select->fetchAll();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>いこリスト</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
    <h1>いこリスト</h1>
    <div class="user-info">
        ログイン中:<?php echo htmlspecialchars($username); ?> さん （グループ: <?php echo htmlspecialchars($group_code); ?>)
        <a href="logout.php" class="logout-btn">ログアウト</a>

</div>
        </header>

    <!--入力フォーム-->
    <div class="form-card">
        <h2>行きたいお店を追加</h2>
    <form action="" method="post">
        <div class="form-group">
            <label>店名</label>
         <input type="text" name="shop_name" required>
</div>
<div class="form-group">
    <label>エリア</label>
         <input type="text" name="area">
</div>
<div class="form-group">
<label>ジャンル</label>
         <input type="text" name="category">
</div>
<div class="form-group">
<label>URL</label>
        URL: <input type="text" name="url">
</div>
<div class="form-group">
    <label>メモ</label>
        <textarea name="memo" rows="3" cols="30"></textarea>
</div>
        <input type="submit" name="submit" value="登録" class="btn-primary">
    </form>
    </div>

    

    <!-- 一覧表示 -->
     <h2> 行きたいお店一覧</h2>
    <?php foreach ($results as $row): ?>
        <div class="shop-card">
            <!-- 状態バッチの表示 -->
             <?php if ($row['status'] == 1): ?>
                <span class="badge badge-done"> 【✅行った】</span>
            <?php else: ?>
                <span class="badge badge-want">【📍行きたい】</span>
            <?php endif; ?>

    
            <div class="shop-title"><?php echo htmlspecialchars($row['shop_name']); ?></div>
            <div class="shop-meta">
            エリア: <?php echo htmlspecialchars($row['area']); ?> / ジャンル: <?php echo htmlspecialchars($row['category']); ?>
            </div>

            <!--改行を反映してメモを表示-->
            <?php if (!empty($row['memo'])): ?>
            <div class="shop-memo"><?php echo nl2br(htmlspecialchars($row['memo'])); ?></div>
            <?php endif; ?>

            <?php if (!empty($row['url'])): ?>
                <a href="<?php echo htmlspecialchars($row['url']); ?>" target="_blank">参考URLを見る</a>
            <?php endif; ?>

            <div class="card-actions">

            <!-- 状態切替ボタン -->
             <form action="" method="post">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="current_status" value="<?php echo $row['status']; ?>">
                <input type="submit" name="toggle_status" value="<?php echo ($row['status'] == 1) ? '行きたいに戻す' : '行った！にする'; ?>">
            </form>
            <!-- 削除ボタン -->
            <form action="" method="post">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="submit" name="delete" value="削除" class="btn-delete">
            </form>
         </div>
     </div>
   <?php endforeach; ?>
  </div>
 

        
</body>
</html>
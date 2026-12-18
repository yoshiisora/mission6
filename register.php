<?php
require_once 'db.php';

$message = '';

if(isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $group_code = $_POST['group_code'];

    if($username != "" && $password != "" && $group_code != "") {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    

    $sql_insert_user = "INSERT INTO users (username, password, group_code) VALUES (:username, :password, :group_code)";
    $stmt_insert_user = $pdo->prepare($sql_insert_user);
    $stmt_insert_user->bindParam(':username', $username);
    $stmt_insert_user->bindParam(':password', $hashed_password);
    $stmt_insert_user->bindParam(':group_code', $group_code);

    if ($stmt_insert_user->execute()) {
        $message = 'ユーザー登録が完了しました！ログイン画面からログインしてください。';
    } else {
        $message = 'ユーザー登録に失敗しました。すべて入力してください。';
    }
}
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新規登録－いこリスト</title>
</head>
<body>
    <h1>いこリスト 新規登録</h1>

    <!--完了・エラーメッセージの表示-->
   <?php if($message != ""){ ?>
      <p style="color: blue;"><?php echo htmlspecialchars($message);?></p>
   <?php } ?>

   <form action="" method="post">
    ユーザー名:<input type="text" name="username" required><br>
    パスワード:<input type="password" name="password" required><br>
    合言葉（グループID）:<input type="text" name="group_code" required><br>
    <small>＊一緒にリストを共有したい友人・恋人と同じ合言葉を入力してください</small><br><br>
    <input type="submit" name="register" value="新規登録">
   </form>

   <hr>
   <p><a href="login.php">既に登録済みの方はこちら（ログイン）</a></p>

</body>
</html>
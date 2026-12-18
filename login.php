<?php
session_start();
require_once 'db.php';

$error_message = '';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username =:username";
    $stmt= $pdo->prepare($sql);
    $stmt->bindparam(':username', $username);
    $stmt->execute();
    $user = $stmt-> fetch();

    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['group_code'] = $user['group_code'];

        header('Location: index.php');
        exit;
    } else{
        $error_message = 'ユーザー名またはパスワードが間違っています。';
    }

}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>いこリスト ログイン</title>
</head>
<body>
    <h1>いこリスト ログイン</h1>

    <?php  if($error_message !=""){ ?>
         <p style="content: red;"><?php echo htmlspecialchars($error_message); ?></p>
    <?php } ?>

    <form action="" method="post">
        ユーザー名:<input type="text" name="username" required><br>
        パスワード:<input type="password" name="password" required><br><br>
        <input type="submit" name="login" value="ログイン">
    </form>

    <hr>
    <P><a href="register.php">初めての方はこちら（新規登録）</a></p>
</body>
</html>
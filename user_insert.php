<?php
// atora_v2/register_insert.php
include('db_connect.php');
include('functions.php');

$lid  = $_POST['lid'];
$lpw  = $_POST['lpw'];

// パスワードをハッシュ化
$hlpw = password_hash($lpw, PASSWORD_DEFAULT);

// SQL実行：変数の名前を :hlpw で統一します
$sql = "INSERT INTO users_table (id, login_id, login_pw, kanri_flg, life_flg, u_name) 
        VALUES (NULL, :lid, :hlpw, 0, 0, :u_name)";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':lid',    $lid,    PDO::PARAM_STR);
$stmt->bindValue(':hlpw',   $hlpw,   PDO::PARAM_STR);
$stmt->bindValue(':u_name', 'テストユーザー', PDO::PARAM_STR); // とりあえず固定値か、$_POST['name']を入れる
$status = $stmt->execute();

if ($status == false) {
    $error = $stmt->errorInfo();
    exit("SQL Error: " . $error[2]);
} else {
    header('Location: login.php');
    exit();
}
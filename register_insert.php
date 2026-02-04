<?php
// atora_v2/register_insert.php
include('db_connect.php');
include('functions.php');

$name = $_POST['name'];
$lid  = $_POST['lid'];
$lpw  = $_POST['lpw'];

// 【調査1】どのDBに繋がっているか表示
echo "接続先DB: " . $pdo->query("SELECT DATABASE()")->fetchColumn() . "<br>";

$hlpw = password_hash($lpw, PASSWORD_DEFAULT);

$sql = "INSERT INTO users_table (id, login_id, login_pw, kanri_flg, life_flg, u_name) 
        VALUES (NULL, :lid, :hlpw, 0, 0, :u_name)";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':lid',    $lid,  PDO::PARAM_STR);
$stmt->bindValue(':hlpw',   $hlpw, PDO::PARAM_STR);
$stmt->bindValue(':u_name', $name, PDO::PARAM_STR);
$status = $stmt->execute();

if ($status == false) {
    $error = $stmt->errorInfo();
    exit("SQL Error: " . $error[2]);
} else {
   // 登録成功メッセージを消して、自動でログイン画面へ飛ばす
header('Location: login.php');
exit();
}
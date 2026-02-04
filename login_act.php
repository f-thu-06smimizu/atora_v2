<?php
// atora_v2/login_act.php
session_start();
include('db_connect.php');
include('functions.php');

$lid = $_POST['lid'];
$lpw = $_POST['lpw'];

// 1. 指定されたIDのユーザーをDBから探す
$sql = "SELECT * FROM users_table WHERE login_id = :lid AND life_flg = 0";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':lid', $lid, PDO::PARAM_STR);
$status = $stmt->execute();

if($status==false){
    sql_error($stmt);
}

// 2. ユーザーを1件取得
$val = $stmt->fetch(PDO::FETCH_ASSOC);

// 3. パスワード照合
if( $val['id'] != "" && password_verify($lpw, $val['login_pw']) ){
    // 照合成功：セッションに値を保存（これが「ログイン状態」を作る合鍵になります）
    $_SESSION['chk_ssid']  = session_id();
    $_SESSION['user_id']   = $val['id'];
    $_SESSION['u_name']    = $val['u_name'];
    $_SESSION['kanri_flg'] = $val['kanri_flg'];
    
    // 一覧ページ（select.php）へ移動
    header('Location: select.php');
} else {
    // 照合失敗：ログイン画面へ戻る
    header('Location: login.php');
}
exit();
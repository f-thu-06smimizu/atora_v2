<?php
// atora_v2/logout.php
session_start();

// 1. セッション変数を空にする
$_SESSION = array();

// 2. ブラウザ側のクッキー（セッションID）を破棄する
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-42000, '/');
}

// 3. サーバー側のセッションデータ自体を完全に消去する
session_destroy();

// 4. ログイン画面へ戻す
header("Location: login.php");
exit();
<?php
// atora_v2/insert.php
session_start();
include('db_connect.php');
include('functions.php');

// 1. ログインチェック：未ログインなら弾く
loginCheck();

// 2. POSTデータ取得
$body    = $_POST['body'] ?? '';
$type_id = $_POST['type_id'] ?? '';
$user_id = $_SESSION['user_id']; // セッションからログイン中のIDを取得

// 3. DB登録：テーブル名を select.php と同じ「atora_table」に設定
// NOW() を使って登録日時と更新日時を記録します
$sql = "INSERT INTO atora_table (id, user_id, body, type_id, created_at, updated_at) 
        VALUES (NULL, :user_id, :body, :type_id, NOW(), NOW())";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindValue(':body',    $body,    PDO::PARAM_STR);
    $stmt->bindValue(':type_id', $type_id, PDO::PARAM_INT);
    $status = $stmt->execute();
} catch (PDOException $e) {
    exit('SQL Error: ' . $e->getMessage());
}

// 4. 処理結果後のリダイレクト
if ($status == false) {
    sql_error($stmt);
} else {
    // 登録に成功したら一覧画面（select.php）へ戻る
    header('Location: select.php');
    exit();
}
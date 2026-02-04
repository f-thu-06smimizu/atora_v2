<?php
// atora_v2/create.php

// 1. 接続設定と道具箱の読み込み
include('db_connect.php');
include('functions.php');

// 2. データ取得（POSTで送られてきた内容）
$body = $_POST['body'];
$type_id = $_POST['type_id'];

// 3. SQL作成（IDは自動採番、user_idは一旦1固定、日時はNOW()）
$sql = "INSERT INTO journals_table (id, user_id, body, type_id, created_at) 
        VALUES (NULL, 1, :body, :type_id, NOW())";

// 4. 実行
try {
    $stmt = $pdo->prepare($sql);
    // 安全に値をセット（バインド）
    $stmt->bindValue(':body', $body, PDO::PARAM_STR);
    $stmt->bindValue(':type_id', $type_id, PDO::PARAM_INT);
    $status = $stmt->execute();

    // 5. 成功したら入力画面（input.php）へ自動で戻る
    header("Location: input.php");
    exit();

} catch (PDOException $e) {
    // エラーが出た場合は詳細を表示
    exit('SQL Error: ' . $e->getMessage());
}
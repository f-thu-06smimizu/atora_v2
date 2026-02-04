<?php
// atora_v2/input.php
session_start();
include('functions.php');
loginCheck();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atora v2 - 思考の記録</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; padding: 40px; display: flex; justify-content: center; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); width: 100%; max-width: 500px; }
        .nav { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .nav a { text-decoration: none; font-size: 0.9rem; color: #5a67d8; }
        h1 { font-size: 1.5rem; margin-bottom: 20px; border-left: 4px solid #5a67d8; padding-left: 15px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        textarea { width: 100%; height: 150px; padding: 12px; border: 1px solid #cbd5e0; border-radius: 8px; box-sizing: border-box; margin-bottom: 20px; }
        select { width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 8px; margin-bottom: 20px; }
        button { width: 100%; padding: 12px; background: #5a67d8; color: white; border: none; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <div class="nav"><a href="select.php">← 一覧</a><a href="logout.php" style="color:#999;">ログアウト</a></div>
        <h1>新しい思考を記録</h1>
        <form action="insert.php" method="POST">
            <label>今の思考</label>
            <textarea name="body" required></textarea>
            <label>タイプ</label>
            <select name="type_id">
                <option value="1">内省</option>
                <option value="2">アイデア</option>
                <option value="3">課題</option>
                <option value="4">学び</option>
                <option value="5">実行</option>
            </select>
            <button type="submit">記録を保存する</button>
        </form>
    </div>
</body>
</html>
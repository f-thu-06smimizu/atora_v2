<?php
// atora_v2/edit.php
session_start();
include('db_connect.php');
include('functions.php');
loginCheck(); // ガードマン配置

// 1. GETでIDを取得
$id = $_GET['id'];

// 2. 該当する1件を取得
$sql = "SELECT * FROM journals_table WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$status = $stmt->execute();

if ($status == false) {
    exit('SQL Error');
}

$v = $stmt->fetch();

// 万が一、データが見つからない場合の処理
if (!$v) {
    exit('データが見つかりませんでした');
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atora v2 - 思考を編集</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; padding: 40px; display: flex; justify-content: center; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); width: 100%; max-width: 500px; }
        
        .nav { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px; 
        }
        .nav a { text-decoration: none; font-size: 0.9rem; }
        .btn-back { color: #5a67d8; }
        .btn-logout { color: #999; border: 1px solid #ddd; padding: 4px 8px; border-radius: 4px; }

        h1 { font-size: 1.5rem; margin-bottom: 20px; color: #1a202c; border-left: 4px solid #ed8936; padding-left: 15px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #4a5568; }
        textarea { width: 100%; height: 200px; padding: 12px; border: 1px solid #cbd5e0; border-radius: 8px; box-sizing: border-box; font-size: 1rem; margin-bottom: 20px; resize: vertical; }
        
        /* セレクトボックスのデザインを整える */
        select { width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 8px; box-sizing: border-box; margin-bottom: 20px; background-color: white; font-size: 1rem; }
        
        button { width: 100%; padding: 12px; background: #ed8936; color: white; border: none; border-radius: 8px; font-size: 1rem; cursor: pointer; }
        button:hover { background: #dd6b20; }
    </style>
</head>
<body>
    <div class="card">
        <div class="nav">
            <a href="select.php" class="btn-back">← キャンセルして戻る</a>
            <a href="logout.php" class="btn-logout">ログアウト</a>
        </div>

        <h1>思考を修正する</h1>
        
        <form action="update.php" method="POST">
            <label for="body">思考の内容</label>
            <textarea name="body" id="body" required><?h($v['body']) ?></textarea>
            
            <label for="type_id">タイプ（分類）</label>
            <select name="type_id" id="type_id">
                <option value="1" <?= $v['type_id'] == 1 ? 'selected' : '' ?>>内省</option>
                <option value="2" <?= $v['type_id'] == 2 ? 'selected' : '' ?>>アイデア</option>
                <option value="3" <?= $v['type_id'] == 3 ? 'selected' : '' ?>>課題</option>
                <option value="4" <?= $v['type_id'] == 4 ? 'selected' : '' ?>>学び</option>
                <option value="5" <?= $v['type_id'] == 5 ? 'selected' : '' ?>>実行</option>
            </select>
            
            <input type="hidden" name="id" value="<?= h($v['id']) ?>">
            
            <button type="submit">変更を保存する</button>
        </form>
    </div>
</body>
</html>
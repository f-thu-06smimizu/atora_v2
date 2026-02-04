<?php
// atora_v2/select.php
session_start();
include('db_connect.php');
include('functions.php');

// 1. ログインチェック
loginCheck();

// 2. 集計処理（COUNT）: 課題要件「集計」を実装
// 全体の投稿件数を取得します
$count_sql = "SELECT COUNT(*) FROM journals_table";
$total_posts = $pdo->query($count_sql)->fetchColumn();

// 3. データ取得SQL作成（JOIN）: 課題要件「結合」を実装
// atora_table(投稿) と users_table(名前) を紐付け、新しい順(DESC)に取得
$sql = "SELECT 
            journals_table.*, 
            users_table.u_name 
        FROM journals_table 
        LEFT JOIN users_table ON journals_table.user_id = users_table.id
        ORDER BY journals_table.created_at DESC";
try {
    $stmt = $pdo->prepare($sql);
    $status = $stmt->execute();
} catch (PDOException $e) {
    exit('SQL Error: ' . $e->getMessage());
}

$values = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atora v2 - 思考の集積一覧</title>
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background: #f0f2f5; padding: 40px; color: #1a202c; }
        .container { max-width: 700px; margin: auto; }
        
        /* ナビゲーション */
        .nav { 
            margin-bottom: 30px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            background: white;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .btn-new { text-decoration: none; color: #fff; background: #5a67d8; padding: 8px 16px; border-radius: 6px; font-weight: bold; transition: 0.2s; }
        .btn-new:hover { background: #4c51bf; }
        .btn-logout { text-decoration: none; color: #e53e3e; font-size: 0.85rem; font-weight: bold; }

        /* ヘッダー統計エリア */
        .header-stats { margin-bottom: 20px; border-left: 4px solid #5a67d8; padding-left: 15px; }
        h1 { font-size: 1.8rem; margin: 0; color: #2d3748; }
        .stats-text { color: #718096; font-size: 0.9rem; margin-top: 5px; }

        /* カードデザイン */
        .entry { background: white; padding: 25px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.04); position: relative; }
        .entry-meta { display: flex; justify-content: space-between; font-size: 0.8rem; color: #a0aec0; border-bottom: 1px solid #edf2f7; padding-bottom: 10px; margin-bottom: 15px; }
        .author-name { color: #5a67d8; font-weight: bold; }
        .body { font-size: 1.05rem; line-height: 1.7; white-space: pre-wrap; color: #2d3748; }
        
        /* フッター（タグとアクション） */
        .entry-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; padding-top: 15px; border-top: 1px dashed #edf2f7; }
        .type-tag { padding: 4px 10px; background: #ebf4ff; border-radius: 20px; font-size: 0.75rem; color: #2b6cb0; font-weight: bold; }
        
        .action-btns a { text-decoration: none; font-size: 0.8rem; margin-left: 10px; padding: 5px 10px; border-radius: 4px; }
        .btn-edit { color: #3182ce; border: 1px solid #3182ce; }
        .btn-edit:hover { background: #ebf8ff; }
        .btn-delete { color: #e53e3e; border: 1px solid #e53e3e; }
        .btn-delete:hover { background: #fff5f5; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="input.php" class="btn-new">+ 新しい思考を記録</a>
            <span>ようこそ、<strong><?= h($_SESSION['u_name']) ?></strong> さん</span>
            <a href="logout.php" class="btn-logout">ログアウト</a>
        </div>

        <div class="header-stats">
            <h1>思考の集積</h1>
            <p class="stats-text">
                ネットワーク全体で <strong><?= h($total_posts) ?></strong> 件の思考が共有されています。
            </p>
        </div>

        <?php if (empty($values)): ?>
            <p>まだ記録がありません。最初の思考を刻みましょう。</p>
        <?php else: ?>
            <?php foreach ($values as $v): ?>
                <div class="entry">
                    <div class="entry-meta">
                        <span>投稿者: <span class="author-name"><?= h($v['u_name'] ?? '不明なユーザー') ?></span></span>
                        <span><?= h($v['created_at']) ?></span>
                    </div>
                    
                    <div class="body"><?= h($v['body']) ?></div>
                    
                    <div class="entry-footer">
                        <div class="type-tag"># <?= h(getTypeName($v['type_id'])) ?></div>
                        
                        <div class="action-btns">
                            <a href="edit.php?id=<?= h($v['id']) ?>" class="btn-edit">編集</a>
                            <a href="delete.php?id=<?= h($v['id']) ?>" 
                               class="btn-delete" 
                               onclick="return confirm('この思考を消去しますか？')">削除</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
    </div>
</body>
</html>
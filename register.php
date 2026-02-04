<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Atora v2 - 新規登録</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h1 { font-size: 1.5rem; margin-bottom: 20px; text-align: center; color: #5a67d8; }
        input { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #cbd5e0; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #5a67d8; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 1rem; }
        .link { text-align: center; margin-top: 15px; font-size: 0.9rem; }
        .link a { color: #5a67d8; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h1>新規アカウント作成</h1>
        <form action="register_insert.php" method="POST">
            <label>名前</label>
            <input type="text" name="name" required placeholder="例：アトラ太郎">
            <label>ログインID</label>
            <input type="text" name="lid" required placeholder="好きなIDを決めてください">
            <label>パスワード</label>
            <input type="password" name="lpw" required placeholder="英数字8文字以上推奨">
            <button type="submit">登録する</button>
        </form>
        <div class="link"><a href="login.php">すでにアカウントをお持ちの方</a></div>
    </div>
</body>
</html>
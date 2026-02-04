<?php
// atora_v2/login.php
include('functions.php');
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Atora v2 - ログイン</title>
    <style>
        /* 全体の背景と中央寄せ */
        body { 
            font-family: sans-serif; 
            background: #f0f2f5; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            margin: 0; 
        }
        /* 白いカードのデザイン */
        .login-card { 
            background: white; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 350px; 
            text-align: center; /* 中身を中央に */
        }
        h1 { font-size: 1.5rem; margin-bottom: 25px; color: #1a202c; }
        input { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 15px; 
            border: 1px solid #cbd5e0; 
            border-radius: 6px; 
            box-sizing: border-box; 
        }
        button { 
            width: 100%; 
            padding: 12px; 
            background: #3182ce; 
            color: white; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 1rem; 
        }
        button:hover { background: #2b6cb0; }
        
        /* 登録リンクのエリア */
        .register-link {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #edf2f7;
        }
        .register-link a {
            color: #5a67d8;
            text-decoration: none;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h1>Atora ログイン</h1>
        
        <form action="login_act.php" method="POST">
            <input type="text" name="lid" placeholder="ログインID" required>
            <input type="password" name="lpw" placeholder="パスワード" required>
            <button type="submit">ログイン</button>
        </form>

        <div class="register-link">
            <a href="register.php">新規アカウント登録はこちら</a>
        </div>
    </div> </body>
</html>
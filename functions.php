<?php
// atora_v2/functions.php

function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function loginCheck() {
    if (!isset($_SESSION['chk_ssid']) || $_SESSION['chk_ssid'] != session_id()) {
        header('Location: login.php');
        exit();
    } else {
        session_regenerate_id(true);
        $_SESSION['chk_ssid'] = session_id();
    }
}

function sql_error($stmt) {
    $error = $stmt->errorInfo();
    exit('SQLError:' . $error[2]);
}

function getTypeName($id) {
    $types = [1 => '内省', 2 => 'アイデア', 3 => '課題', 4 => '学び', 5 => '実行'];
    return $types[$id] ?? '未分類';
}
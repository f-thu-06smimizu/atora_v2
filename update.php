<?php
// atora_v2/update.php
session_start();
include('db_connect.php');
include('functions.php');
loginCheck();

$id      = $_POST['id'];
$body    = $_POST['body'];
$type_id = $_POST['type_id'];

$sql = "UPDATE journals_table SET body=:body, type_id=:type_id, updated_at=NOW() WHERE id=:id";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':body',    $body,    PDO::PARAM_STR);
$stmt->bindValue(':type_id', $type_id, PDO::PARAM_STR);
$stmt->bindValue(':id',      $id,      PDO::PARAM_INT);
$status = $stmt->execute();

if ($status == false) {
    sql_error($stmt);
} else {
    header('Location: select.php');
    exit();
}
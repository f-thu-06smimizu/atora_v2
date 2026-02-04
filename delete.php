<?php
// atora_v2/delete.php
session_start();
include('db_connect.php');
include('functions.php');
loginCheck();

$id = $_GET['id'];

$sql = "DELETE FROM journals_table WHERE id=:id";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$status = $stmt->execute();

if ($status == false) {
    sql_error($stmt);
} else {
    header('Location: select.php');
    exit();
}
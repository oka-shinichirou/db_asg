<?php

if(

    !isset($_GET['id']) || $_GET['id'] === ''
){
        exit('データが足りません');
    }

$id = $_GET['id'];

// DB接続
include('config.php');
$pdo = connect_to_db();


// SQL作成&実行
$sql = "DELETE FROM customer_table WHERE id = :id";
$stmt = $pdo->prepare($sql);

// バインド変数を設定
$stmt->bindValue(':id', $id, PDO::PARAM_STR);

// SQL実行（実行に失敗すると `sql error ...` が出力される）
try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

header('Location:db_read.php');
exit();
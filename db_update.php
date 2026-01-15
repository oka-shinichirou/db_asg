<?php
// POSTデータ確認
// var_dump($_POST);
// exit();

// 顧客情報が揃っていることを確認
if(
    !isset($_POST['company']) || $_POST['company'] === '' ||
    !isset($_POST['name']) || $_POST['name'] === '' ||
    !isset($_POST['since']) || $_POST['since'] === '' ||
    !isset($_POST['pic']) || $_POST['pic'] === '' ||
    !isset($_POST['id']) || $_POST['id'] === ''
){
        exit('データが足りません');
    }

$company = $_POST['company'];
$name = $_POST['name'];
$since = $_POST['since'];
$pic = $_POST['pic'];
$id = $_POST['id'];

// DB接続
// 各種項目設定

// DB接続
include('config.php');
$pdo = connect_to_db();

// DB接続確認
// echo 'ok';

// SQL作成&実行
$sql = "UPDATE customer_table SET company = :company , name =:name , since =:since , pic =:pic , updated_at =now() WHERE id =:id";
$stmt = $pdo->prepare($sql);

// バインド変数を設定
$stmt->bindValue(':company', $company, PDO::PARAM_STR);
$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->bindValue(':since', $since, PDO::PARAM_STR);
$stmt->bindValue(':pic', $pic, PDO::PARAM_STR);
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

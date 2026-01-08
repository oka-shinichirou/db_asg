<?php
// POSTデータ確認
// var_dump($_POST);
// exit();

// 顧客情報が揃っていることを確認
if(
    !isset($_POST['company']) || $_POST['company'] === '' ||
    !isset($_POST['name']) || $_POST['name'] === '' ||
    !isset($_POST['since']) || $_POST['since'] === '' ||
    !isset($_POST['pic']) || $_POST['pic'] === '' 
){
        exit('データが足りません');
    }

$company = $_POST['company'];
$name = $_POST['name'];
$since = $_POST['since'];
$pic = $_POST['pic'];

// DB接続
// 各種項目設定
// DB接続情報はconfig.phpから読む
require_once('config.php');

// DB接続
try {
  $pdo = new PDO($dbn, $user, $pwd);
} catch (PDOException $e) {
  echo json_encode(["db error" => "{$e->getMessage()}"]);
  exit();
}

// DB接続確認
// echo 'ok';

// SQL作成&実行
$sql = "INSERT INTO customer_table (id,company,name,since,pic,created_at,updated_at) VALUES(NULL, :company , :name , :since , :pic , now() , now())";
$stmt = $pdo->prepare($sql);

// バインド変数を設定
$stmt->bindValue(':company', $company, PDO::PARAM_STR);
$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->bindValue(':since', $since, PDO::PARAM_STR);
$stmt->bindValue(':pic', $pic, PDO::PARAM_STR);

// SQL実行（実行に失敗すると `sql error ...` が出力される）
try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

header('Location:db_input.php');
exit();

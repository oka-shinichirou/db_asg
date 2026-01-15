<?php
include('config.php');

// 顧客情報が揃っていることを確認
if(
    !isset($_GET['id']) || $_GET['id'] === '' 
){
    exit('データが足りません');
}

$id = $_GET['id'];

// DB接続
$pdo = connect_to_db();

// SQL作成&実行
$sql = 'SELECT * FROM customer_table WHERE id = :id';
$stmt = $pdo->prepare($sql);

// バインド変数を設定
$stmt->bindValue(':id', $id , PDO::PARAM_STR);

// SQL実行（実行に失敗すると `sql error ...` が出力される）
try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$result = $stmt->fetch(PDO::FETCH_ASSOC);

// echo '<pre>';
// var_dump ($result);
// echo '<pre>';
// exit();

?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DB連携型顧客情報リスト（編集画面）</title>
</head>
<body>

<form action="db_update.php" method="POST">
 <fieldset>

    <legend>顧客情報（編集画面）</legend>
    <a href="db_read.php">一覧画面</a>

    <div>
        企業名/サロン名:<input type="text" name ="company" value="<?= $result['company'] ?>">
    </div>
    <div>
        経営者名:<input type="text" name ="name" value="<?= $result['name'] ?>">
    </div>
    <div>
        創業日:<input type= "date" name ="since" value="<?= $result['since'] ?>">
    </div>
    <div>
        担当者:<input type="text" name ="pic" value="<?= $result['pic'] ?>">
    </div>
    <input type="hidden" name="id" value="<?= $result['id'] ?>">
    <div>
        <button>送信</button>
    </div>

 </fieldset>
</form>
    
</body>
</html>
<?php
// DB接続
// 各種項目設定
// DB接続
include('config.php');
$pdo = connect_to_db();

// DB接続確認

// SQL作成&実行
$sql = "SELECT * FROM customer_table ORDER BY since DESC";
$stmt = $pdo->prepare($sql);

// SQL実行（実行に失敗すると `sql error ...` が出力される）
try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$result = $stmt->fetchALL(PDO::FETCH_ASSOC);

// 接続確認
// echo '<pre>';
// var_dump($result);
// echo '</pre>';
// exit();

$view ="";

foreach($result as $record){
    $view .= "
    <tr>
     <td>{$record['company']}</td>
     <td>{$record['name']}</td>
     <td>{$record['since']}</td>
     <td>{$record['pic']}</td>
     <td>
        <a href='db_edit.php?id={$record["id"]}'>更新</a>
      </td>
      <td>
        <a href='db_delete.php?id={$record["id"]}'>削除</a>
      </td>
    </tr>";
}


?>



<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DB連携型顧客情報リスト</title>
</head>
<body>
    <fieldset>
    <legend>DB連携型顧客情報リスト（一覧画面）</legend>
    <a href="db_input.php">入力画面</a>
    <table>
     <thead>
        <tr>
            <th>company</th>
            <th>name</th>
            <th>since</th>
            <th>pic</th>
        </tr>
     </thead>
     <tbody>
        <?= $view ?>
     </tbody>
    </table>
    </fieldset>
    

</body>
</html>
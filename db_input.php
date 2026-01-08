<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>顧客情報（入力画面）</title>
</head>
<body>

<form action="db_create.php" method="POST">
<fieldset>

    <legend>顧客情報</legend>
    <a href="db_read.php">一覧画面</a>

    <div>
        企業名/サロン名:<input type="text" name ="company">
    </div>
    <div>
        経営者名:<input type="text" name ="name">
    </div>
    <div>
        創業日:<input type= "date" name ="since">
    </div>
    <div>
        担当者:<input type="text" name ="pic">
    </div>
    <div>
        <button>送信</button>
    </div>





</fieldset>
</form>
    
</body>
</html>
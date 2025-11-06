<?php
session_start();

// 所持金を初期化
$_SESSION["money"] = 300;
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ルーレット - トップ</title>
    <!-- CSS記述 -->
    <style>
        body {
            font-family: sans-serif;
            background: white;
            text-align: center;
            padding-top: 100px;
        }
        h1 { font-size: 2.5em; margin-bottom: 30px; }
        .button {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 15px 40px;
            border-radius: 8px;
            font-size: 1.2em;
            text-decoration: none;
            transition: background 0.2s;
        }
        .button:hover { background: #0056b3; }
    </style>

</head>
<!-- ここからHTML -->
<body>
    <h1>ルーレットゲーム</h1>
    <p>所持チップは <b>300</b> です。<br>ルールを知らなくても遊べます。</p>
    <a href="roulette.php" class="button">プレイする</a>
</body>
</html>

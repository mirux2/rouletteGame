<!-- ベット受付＆判定処理 -->
<?php
session_start();

$resultMessage = "";
$betType = "";
$betAmount = 0;
$win = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['money'] > 0) {

    // 種類(highlow,oddevenなど)
    $betType = $_POST['betType'];
    // 賭ける範囲選択
    $betValue = $_POST['betValue'];
    // 掛け金
    $betAmount = (int)$_POST['betAmount'];
    // 出目
    $spinResult = rand(0, 36);

    // 配当倍率変数
    $winMultiplier = 0;

    // betTypeによって処理するケースが変わる
    switch ($betType) {
        // highは19以上36以下、lowは1以上18以下
        case 'highlow':
            if (($betValue === 'high' && $spinResult >= 19 && $spinResult <= 36) ||
                ($betValue === 'low' && $spinResult >= 1 && $spinResult <= 18)) {
                $winMultiplier = 2;
            }
            break;

        // 偶数奇数判定
        case 'oddeven':
            if ($spinResult !== 0 &&
                (($betValue === 'odd' && $spinResult % 2 === 1) ||
                 ($betValue === 'even' && $spinResult % 2 === 0))) {
                $winMultiplier = 2;
            }
            break;

        // col1は1,4,7,10,...,34の出目、col2は2,5,8,11,...,35の出目、
        // col3は3,6,9,12,...,36の出目
        case 'column':
            $col1 = range(1, 34, 3);
            $col2 = range(2, 35, 3);
            $col3 = range(3, 36, 3);
            if (($betValue === 'col1' && in_array($spinResult, $col1)) ||
                ($betValue === 'col2' && in_array($spinResult, $col2)) ||
                ($betValue === 'col3' && in_array($spinResult, $col3))) {
                $winMultiplier = 3;
            }
            break;

        // 1stで1~12,2ndで13~24,3rdで25~36
        case 'dozen':
            if (($betValue === '1st' && $spinResult >= 1 && $spinResult <= 12) ||
                ($betValue === '2nd' && $spinResult >= 13 && $spinResult <= 24) ||
                ($betValue === '3rd' && $spinResult >= 25 && $spinResult <= 36)) {
                $winMultiplier = 3;
            }
            break;

        //単発賭け
        case 'straight':
            if ($spinResult == $betValue) {
                $winMultiplier = 36;
            }
            break;
    }

    if ($betAmount > $_SESSION['money']) {
        $resultMessage = "賭け金が所持金を超えています!";
    } else {
        $_SESSION['money'] -= $betAmount;

        if ($winMultiplier > 0) {
            $win = true;
            $gain = $betAmount * $winMultiplier;
            $_SESSION['money'] += $gain;
            $resultMessage = "出目: {$spinResult} 当たり! 配当 {$gain}円!";
        } else {
            $resultMessage = "出目: {$spinResult} ハズレ";
        }
    }
}
?>
<!-- ここまでが主な機能の記述 -->

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>ルーレットゲーム</title>

<!-- CSS記述 -->
<style>
body { font-family: sans-serif; background-color: #fafafa; padding: 24px; }
h1 { color: #333; }
button, select, input { margin: 5px; padding: 6px; }
</style>
</head>

<!-- ここからHTML -->
<body>

<h1>ルーレットアプリ</h1>
<p>チップ: <?= $_SESSION['money'] ?> </p>

<?php if ($resultMessage): ?>
    <p><?= $resultMessage ?></p>
<?php endif; ?>

<!-- 所持金が0より大きいとき表示 -->
<?php if ($_SESSION['money'] > 0): ?>
    <form method="post">
        <label>賭けタイプ
            <select name="betType" required>
                <option value="highlow">high/low（2倍）</option>
                <option value="oddeven">odd/even（2倍）</option>
                <option value="column">column（3倍）</option>
                <option value="dozen">dozen（3倍）</option>
                <option value="straight">straight up（36倍）</option>
            </select>
        </label><br>

        <label>賭け内容
            <input type="text" name="betValue" required>
        </label><br>

        <label>賭け金
            <input type="number" name="betAmount" min="1" required>
        </label><br>

        <button type="submit">ルーレットを回す</button>
    </form>
    
<!-- 所持金が0になると表示 -->
<?php else: ?>
    <h2 style="color:red;">ゲームオーバー</h2>
    <form action="roulette.php" method="get">
        <button type="submit">もう一度挑戦する</button>
        <?php $_SESSION["money"] = 300; ?>
    </form>
<?php endif; ?>

<!-- トップページに戻るボタン -->
<form action="top.php" method="post">
    <button type="submit">トップページに戻る</button>
</form>
<img src="rouletteMatte.jpg" width="40%" height="40%">

<!-- ルール説明ゾーン -->
<footer style="
    height: 30rem; 
    background-color: rgba(1,1,1,0.25);
    border-radius: 10px;
    color: black;
    margin-top: 24px;
    padding: 24px">
    <h3>
        賭けタイプ説明
    </h3>
    <div class="explain">
        <ul style="
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 8px;">
            <li><strong>high/low:</strong> 1~18のlowか19~36のhighかを選択 (入力例: high, low)</li>
            <li><strong>odd/even:</strong> 奇数か偶数かを選択 (入力例: odd, even)</li>
            <li><strong>column:</strong> 1,4,7,...,34のcol1か、2,5,8,...,35のcol2か、3,6,9,...,36のcol3かを選択 (入力例: col1, col2, col3)</li>
            <li><strong>dozen:</strong> 1~12の1st,13~24の2nd,25~36の3rdを選択(入力例: 1st, 2nd, 3rd)</li>
            <li><strong>straight up:</strong> 一つの数字を直接狙う。(入力例: 0, 34, 17, ...)</li>
        </ul>
    </div>
</footer>
</body>
</html>

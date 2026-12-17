<?php
// h() 関数（XSS対策）を用意する

function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES);
}

// ファイルの内容を読み込む（file_get_contents）

// h() を通してから、改行を<br>に変換して出力（nl2br）

// explodeで1行を分割してみる（コマ3の最後）

//$data = file_get_contents("data/data.txt");
//echo nl2br(h($data));


$lines = file('data/data.txt', FILE_IGNORE_NEW_LINES);

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>アンケート集計結果</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php

echo '<h1>アンケート集計結果</h1>';
echo '<p>回答件数：' . count($lines) . '件</p>';

echo '<table border="1">';
echo '<tr>';
echo '<th>登録日時</th>';
echo '<th>企業名</th>';
echo '<th>担当者氏名</th>';
echo '<th>メールアドレス</th>';
echo '<th>プログラミング経験</th>';
echo '<th>興味のある言語</th>';
echo '</tr>';

$languageCounts = [
    'PHP' => 0,
    'Java' => 0,
    'Python' => 0,
    'C#' => 0,
    'Ruby' => 0
];

foreach ($lines as $line) {
    $items = explode('/', $line);

    $language = $items[5];
    $languageCounts[$language]++;

    echo '<tr>';
    echo '<td>' . h($items[0]) . '</td>';
    echo '<td>' . h($items[1]) . '</td>';
    echo '<td>' . h($items[2]) . '</td>';
    echo '<td>' . h($items[3]) . '</td>';
    echo '<td>' . h($items[4]) . '</td>';
    echo '<td>' . h($items[5]) . '</td>';
    echo '</tr>';

}

echo '</table>';

echo '<p><a href="input.php">入力画面に戻る</a></p>';

//echo '<pre>';
//var_dump($languageCounts);
//echo '</pre>';
    // ① explode()で$lineを分割する

    // ② var_dump()で分割した配列を確認する

echo '<table border="1">';

echo '<h2>興味のあるプログラミング言語の集計</h2>';

$total = count($lines);

echo '<table border="1">';

// 見出し行
echo '<tr>';
echo '<th>プログラミング言語</th>';
echo '<th>回答人数</th>';
echo '<th>回答割合</th>';
echo '<th>グラフ</th>';
echo '</tr>';

// 集計結果の表示
foreach ($languageCounts as $language => $count) {

    $percentage = round($count / $total * 100, 1);

    echo '<tr>';
    echo '<td>' . h($language) . '</td>';
    echo '<td>' . $count . '人</td>';
    echo '<td>' . $percentage . '%</td>';

    // グラフの表示
    echo '<td style="width: 300px;">';
    echo '<div style="background-color: steelblue; width: ' . $percentage . '%; height: 25px;"></div>';
    echo '</td>';

    echo '</tr>';
}

echo '</table>';

?>

</body>

</html>
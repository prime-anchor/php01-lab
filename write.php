<?php

// XSS対策
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES);
}

// ファイルの読み込み
$lines = file('data/data.txt', FILE_IGNORE_NEW_LINES);

// 回答件数
$total = count($lines);

// 言語別の集計用配列
$languageCounts = [
    'PHP' => 0,
    'Java' => 0,
    'Python' => 0,
    'C#' => 0,
    'Ruby' => 0
];

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>アンケート集計結果</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <?php

        // タイトル
        echo '<h1>アンケート集計結果</h1>';

        // 回答件数
        echo '<div class="summary-card">';
        echo '<div class="summary-label">総回答件数</div>';
        echo '<div class="summary-number">' . $total . '件</div>';
        echo '</div>';


        // アンケート回答一覧
        echo '<div class="card">';
        echo '<h2>アンケート回答一覧</h2>';

        echo '<div class="table-wrapper">';
        echo '<table>';

        // 見出し行
        echo '<tr>';
        echo '<th>登録日時</th>';
        echo '<th>企業名</th>';
        echo '<th>担当者氏名</th>';
        echo '<th>メールアドレス</th>';
        echo '<th>プログラミング経験</th>';
        echo '<th>興味のある言語</th>';
        echo '</tr>';

        // 回答データを1件ずつ取り出す
        foreach ($lines as $line) {

            // 項目ごとに分割する
            $items = explode('/', $line);

            // 言語別の人数を集計する
            $language = $items[5];
            $languageCounts[$language]++;

            // 回答データを表示する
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
        echo '</div>';
        echo '</div>';


        // 言語別の集計結果
        echo '<div class="card">';
        echo '<h2>興味のあるプログラミング言語の集計</h2>';

        echo '<table>';

        // 見出し行
        echo '<tr>';
        echo '<th>プログラミング言語</th>';
        echo '<th>回答人数</th>';
        echo '<th>回答割合</th>';
        echo '<th>グラフ</th>';
        echo '</tr>';

        // 集計結果を1行ずつ表示する
        foreach ($languageCounts as $language => $count) {

            // 回答割合を計算する
            if ($total > 0) {
                $percentage = round($count / $total * 100, 1);
            } else {
                $percentage = 0;
            }

            echo '<tr>';
            echo '<td>' . h($language) . '</td>';
            echo '<td>' . $count . '人</td>';
            echo '<td>' . $percentage . '%</td>';

            // グラフを表示する
            echo '<td style="width: 40%;">';
            echo '<div class="chart-track">';
            echo '<div class="chart-bar" style="width: ' . $percentage . '%;"></div>';
            echo '</div>';
            echo '</td>';

            echo '</tr>';
        }

        echo '</table>';
        echo '</div>';


        // 入力画面に戻る
        echo '<a href="input.php" class="button">入力画面に戻る</a>';

        ?>

    </div>

</body>

</html>
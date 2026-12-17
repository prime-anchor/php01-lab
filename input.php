<html>

<head>
    <meta charset="utf-8">
    <title>プログラミング学習アンケート</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form action="write.php" method="post">
        企業名: <input type="text" name="companyName"><br>
        担当者氏名: <input type="text" name="name"><br>
        メールアドレス: <input type="email" name="email"><br>
        プログラミング経験：
            <input type="radio" name="experience" value="未経験"> 未経験
            <input type="radio" name="experience" value="1年未満"> 1年未満
            <input type="radio" name="experience" value="1-3年"> 1-3年
            <input type="radio" name="experience" value="4-5年"> 4-5年
            <input type="radio" name="experience" value="6年以上"> 6年以上<br>
        興味のある言語<select name="language">
            <option value="">選択してください</option>
            <option value="PHP">PHP</option>
            <option value="Java">Java</option>
            <option value="Python">Python</option>
            <option value="C#">C#</option>
            <option value="Ruby">Ruby</option>
            </select><br>
        <input type="submit" value="送信">
    </form>
</body>

</html>

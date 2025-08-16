<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム</title>
</head>
<body>
    <header>
        <h2>お問い合わせフォーム</h2>
    </header>

<sidebar>
    <ul>
        <li><a href="#">トップページ</a></li>
        <li><a href="#">人気投稿</a></li>
        <li><a href="#">エンジニアおすすめ商品</a></li>
        <li><a href="#">エンジニアおすすめ記事</a></li>
        <li><a href="#">投稿ページ</a></li>
    </ul>
</sidebar>

<main>
    <form method="POST" action="confirm.php" onsubmit="return validateForm()">
        <table border="3">
            <tr>
                <th>お名前</th>
                <td><input type="text" name="name" id="name" size="40"></td>
            </tr>

            <tr>
                <th>会社名</th>
                <td><input type="text" name="companyName" id="companyName" size="40"></td>
            </tr>

            <tr>
                <th>メールアドレス</th>
                <td><input type="text" name="email" id="email" size="40"></td>
            </tr>

            <tr>
                <th>年齢</th>
                <td><input type="text" name="age" id="age" size="40"></td>
            </tr>

            <tr>
                <th>お問い合わせ内容</th>
                <td><textarea name="message" id="message" placeholder="お問い合わせ内容" cols="40" rows="5"></textarea></td>
            </tr>
        </table>

        <div class="button">
            <input type="submit" value="送信">
        </div>
    </form>
</main>

    <footer id="myfooter">
        <p>横のボタンを押すとfooterの背景色が変わります。</p>
        <button id="mybutton">ボタンを押してみてね！</button>
    </footer>
    <script src="style.js"></script>

</body>
</html>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム-確認画面</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>お問い合わせフォーム-確認画面</h2>
    </header>

<div class="container">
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
        <?php
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: contact.php");
            exit;
        }
            $name = $_POST["name"];
            $companyName = $_POST["companyName"];
            $email = $_POST["email"];
            $age = $_POST["age"];
            $message = $_POST["message"];

            $errors = [];

            if ($name === "")        { $errors[] = "お名前を入力してください。"; }
            if ($companyName === "")        { $errors[] = "会社名を入力してください。"; }
            if ($email === "")       { $errors[] = "メールアドレスを入力してください。"; }
            if ($age === "")         { $errors[] = "年齢を入力してください。"; }
            if ($message === "") { $errors[] = "お問い合わせ内容を入力してください。"; }

            if (!empty($errors)) {
                echo '<div class="errors">';
                echo '<h3>入力内容に不備があります</h3>';
                echo '</div>';
            }

    echo '<form method="POST" action="send.php" class="confirm-form">';
        echo '<table border="3">';
            echo '<tr>
                <th>お名前</th>
                <td>'.htmlspecialchars($name, ENT_QUOTES, 'UTF-8').'</td>
            </tr>';

            echo '<tr>
                <th>会社名</th>
                <td>'.htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8').'</td>
            </tr>';

            echo '<tr>
                <th>メールアドレス</th>
                <td>'.htmlspecialchars($email, ENT_QUOTES, 'UTF-8').'</td>
            </tr>';

            echo '<tr>
                <th>年齢</th>
                <td>'.htmlspecialchars($age, ENT_QUOTES, 'UTF-8').'</td>
            </tr>';

            echo '<tr>
                <th>お問い合わせ内容</th>
                <td>'.htmlspecialchars($message, ENT_QUOTES, 'UTF-8').'</td>
            </tr>';
        echo '</table>';

        echo '<input type="hidden" name="name" value="'.htmlspecialchars($name, ENT_QUOTES, 'UTF-8').'">';
        echo '<input type="hidden" name="companyName" value="'.htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8').'">';
        echo '<input type="hidden" name="email" value="'.htmlspecialchars($email, ENT_QUOTES, 'UTF-8').'">';
        echo '<input type="hidden" name="age" value="'.htmlspecialchars($age, ENT_QUOTES, 'UTF-8').'">';
        echo '<input type="hidden" name="message" value="'.htmlspecialchars($message, ENT_QUOTES, 'UTF-8').'">';

        echo '<div class="button">';
            echo '<input type="submit" value="送信">';
            echo '<button type="button" onclick="history.back()">戻る</button>';
        echo '</div>';
    echo '</form>';
    ?>
</main>
        </div>
<footer></footer>

</body>
</html>
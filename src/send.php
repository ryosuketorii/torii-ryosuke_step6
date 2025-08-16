<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム-送信完了画面</title>
</head>
<body>
    <h1>お問い合わせフォーム-送信完了画面</h1>
    <?php
        $SIMULATE_SUCCESS = true;

            if ($_SERVER["REQUEST_METHOD"] !== "POST") {
                header("Location: contact.php");
                exit;
            }    

            function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

            $name = trim($_POST["name"] ?? "");
            $companyName = trim($_POST["companyName"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $age = trim($_POST["age"] ?? "");
            $message = trim($_POST["message"] ?? "");
            
            $errors = [];

            if ($name === '')        { $errors[] = 'お名前を入力してください。'; }
            if ($companyName === "")        { $errors[] = "会社名を入力してください。"; }
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = '正しいメールアドレスを入力してください。'; }
            if ($age === '' || !ctype_digit($age)) { $errors[] = '年齢は数字で入力してください。'; }
            if ($message === '') { $errors[] = 'お問い合わせ内容を入力してください。'; }

            $status = 'ready';
            $msg = '';

            if ($errors) {
                $status = 'validate_error';
            } else {
                $body = "以下のお問い合わせがありました。\n\n" . 
                        "お名前：{$name}\n" . 
                        "会社名：{$companyName}\n" . 
                        "メール：{$email}\n" . 
                        "お問い合わせ内容：\n{$message}\n";
                        @file_put_contents('/tmp/contact_form.log', "[".date('c')."]\n".$body."\n---\n", FILE_APPEND);

                        if ($SIMULATE_SUCCESS) {
                            $status = "success";
                            $msg = "お問い合わせが送信されました。ありがとうございます！";
                        } else {
                            $status = "send_error";
                            $msg = "メールの送信に失敗しました。しばらくしてから再度お試しください。";

                        }
            }
?>
<?php if ($status === 'validate_error'): ?>
  <h2>入力内容に不備があります</h2>
  <ul>
    <?php foreach ($errors as $e): ?>
      <li><?= h($e) ?></li>
    <?php endforeach; ?>
  </ul>

<?php elseif ($status === 'success'): ?>
  <p><?= h($msg) ?></p>

<?php else: /* send_error */ ?>
  <p><?= h($msg) ?></p>
<?php endif; ?>
  
    <a href="/contact.php">お問い合わせフォームに戻る
</body>
</html>
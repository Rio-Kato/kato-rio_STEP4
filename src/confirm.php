<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>入力内容確認</title>
  <link rel="stylesheet" href="style_confirm.css">
</head>

<body>
  <div class="container">
    <h1>入力内容確認</h1>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $username  = $_POST["username"]  ?? '';
        $age = $_POST["age"] ?? '';
        $phone  = $_POST["phone"]  ?? '';
        $email    = $_POST["email"]    ?? '';
        $address    = $_POST["address"]    ?? '';
        $question      = $_POST["question"]      ?? '';
        $gender    = $_POST["gender"]    ?? '';

        // --- エラーチェック ---
        if (!preg_match("/^[ぁ-んァ-ヶー一-龠a-zA-Z\s]+$/u", $username)) {
            echo "<div class='error-message'>名前は日本語または英字のみで入力してください。</div>";
        }
        elseif ($age < 1 || $age > 150) {
            echo "<div class='error-message'>年齢は1から150の間で入力してください。</div>";
        }
        elseif (!preg_match("/^[0-9-]+$/", $phone)) {
            echo "<div class='error-message'>電話番号は半角数字とハイフンのみで入力してください。</div>";
        }
        elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)) {
            echo "<div class='error-message'>メールアドレスの形式が正しくありません。</div>";
        }
        elseif (!preg_match("/^[ぁ-んァ-ヶー一-龠a-zA-Z0-9-]+$/u", $address)) {
            echo "<div class='error-message'>住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ使用できます</div>";
        }
        else {
            echo "<div class='confirmation-item'><label>名前</label><p>" . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') . "</p></div>";
            echo "<div class='confirmation-item'><label>年齢</label><p>" . htmlspecialchars($age, ENT_QUOTES, 'UTF-8') . "</p></div>";
            echo "<div class='confirmation-item'><label>電話番号</label><p>" . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "</p></div>";
            echo "<div class='confirmation-item'><label>メールアドレス</label><p>" . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p></div>";
            echo "<div class='confirmation-item'><label>住所</label><p>" . htmlspecialchars($address, ENT_QUOTES, 'UTF-8') . "</p></div>";
            echo "<div class='confirmation-item'><label>質問</label><p>" . nl2br(htmlspecialchars($question, ENT_QUOTES, 'UTF-8')) . "</p></div>";
            echo "<div class='confirmation-item'><label>性別</label><p>" . htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') . "</p></div>";

            echo "<div class='button-group'>";
            echo "<button type='submit' class='button submit-button'>確定して送信する</button>";
            echo "</div>";
        }

    } else {
        echo "<div class='error-message'>データが送信されていません。</div>";
    }
    ?>

    <div class="button-group">
        <a href="form.php" class="button back-button">入力画面に戻る</a>
    </div>

  </div> </body>
</html>

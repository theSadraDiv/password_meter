<?php
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سنجشگر رمز</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="glow"></div>

    <div class="box">
        <h1>سنجشگر رمز کیهانی</h1>
        <p class="desc">رمزتو بزن تا مقاومتشو در مقیاس کیهانی بسنجم</p>

        <form method="POST">
            <div class="row">
                <input type="text" name="password" placeholder="رمزتو اینجا بزن" value="<?= htmlspecialchars($_POST['password'] ?? '') ?>" required>
                <button type="submit">سنجش</button>
            </div>
        </form>

        <?php if(isset($_POST['password']) && $_POST['password'] !== ''):
            $pass = $_POST['password'];
            $len = strlen($pass);

            $charset = 0;
            if(preg_match('/[a-z]/', $pass)) $charset += 26;
            if(preg_match('/[A-Z]/', $pass)) $charset += 26;
            if(preg_match('/[0-9]/', $pass)) $charset += 10;
            if(preg_match('/[^a-zA-Z0-9]/', $pass)) $charset += 33;
            if($charset == 0) $charset = 1;

            $combinations = pow($charset, $len);
            $guesses_per_sec = pow(10, 11);
            $seconds = $combinations / $guesses_per_sec;

            if(is_infinite($seconds) || $seconds > 1e30) {
                $log_seconds = log10($combinations) - log10($guesses_per_sec);
                $seconds = pow(10, $log_seconds);
            }

            $cosmic_text = cosmic_scale($seconds);
            $percent = min(100, (log10($seconds + 1) / 30) * 100);
        ?>
            <div class="result">
                <div class="pass-label">
                    رمز وارد شده: <strong dir="ltr"><?= htmlspecialchars($pass) ?></strong>
                </div>
                <div class="msg">
                    مقاومت این رمز برابر است با:<br>
                    <span class="hl"><?= $cosmic_text ?></span>
                </div>
                <div class="meter">
                    <div class="fill" style="width: <?= $percent ?>%;"></div>
                </div>
                <div class="labels">
                    <span>ضعیف</span>
                    <span>متوسط</span>
                    <span>غیرقابل نفوذ</span>
                </div>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
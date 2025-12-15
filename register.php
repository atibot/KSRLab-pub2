<?php
require_once './Encode.php';
session_start();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>KS Research Lab. - Register</title>
    <meta name="description" content="庚申塔研究所">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS -->
    <link rel="stylesheet" href="https://unpkg.com/ress/dist/ress.min.css">
    <link href="https://fonts.googleapis.com/css?family=Philosopher" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div id="register" class="big-bg">
        <header class="page-header wrapper">
            <h1><a href="index.html"><img class="logo" src="images/KSRlogo.svg" alt="庚申塔研究所ホーム"></a></h1>
            <nav>
                <ul class="main-nav">
                    <li><a href="news.html">庚申塔解説</a></li>
                    <li><a href="contact1.php">庚申塔地図</a></li>
                    <li><a href="register.php">庚申塔登録</a></li>
                </ul>
            </nav>
        </header>
        <div class="wrapper">
            <h2 class="page-title">庚申塔登録</h2>
            <form method="POST" action="register2c.php" enctype="multipart/form-data">
                <div>
                    <label for="name">登録者名を入力（任意）</label>
                    登録者: <input type="text" id="name" name="user" placeholder="（例）庚申太郎" value="<?= e($_SESSION['user'] ?? '') ?>"><br>

                </div>
                <div>
                    <label for="name">所在地情報を入力（任意）</label>
                    所在地: <input type="text" id="name" name="place" placeholder="（例）寺社名/路傍など" value="<?= e($_SESSION['place'] ?? '') ?>"><br>

                </div>
                <div>
                    <label for="name">造立年を入力（分かれば）</label>
                    年号: <input type="text" id="name" name="era" placeholder="（例）令和" value="<?= e($_SESSION['era'] ?? '') ?>">
                    年: <input type="text" id="name" name="year" placeholder="6" value="<?= e($_SESSION['year'] ?? '') ?>">
                </div>
                <div>
                    <label for="figure">主尊と塔型を入力（分かれば）</label>
                    主尊: <input type="text" id="figure" name="figure" placeholder="（例）青面金剛や「文言」" value="<?= e($_SESSION['figure'] ?? '') ?>">
                    塔型: <input type="text" id="figure" name="type" placeholder="（例）駒型" value="<?= e($_SESSION['type'] ?? '') ?>">
                </div>
                <div>
                    <label for="upfile">庚申塔の写真を選択（必須）</label>
                    <input type="hidden" name="max_file_size" value="10000000" />
                    <input id="upfile" type="file" name="upfile" size="40" />
                </div>
                <input type="submit" class="button" value="送信">
            </form>
        </div><!-- /.wrapper -->


    </div><!-- /#menu -->

    <footer>
        <div class="wrapper">
            <p><small>&copy; 2024 庚申塔研究所</small></p>
        </div>
    </footer>
</body>

</html>
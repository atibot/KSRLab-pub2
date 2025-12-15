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
        <div class="register-container wrapper" style="display: flex;"> <!-- temp style -->
            <div class="left-item">
                <p class="page-title">庚申塔登録</p>
                <form method="POST" action="register.php" enctype="multipart/form-data">
                    <div>
                        <label for="name">登録者情報</label>
                        <p> 登録者: <?= e($_SESSION['user'] ?? '') ?></p>
                    </div>
                    <div>
                        <label for="name">所在地情報</label>
                        <p> 所在地: <?= e($_SESSION['place'] ?? '') ?></p>
                        <p> 都道府県: <?= e($_SESSION['prefecture'] ?? '') ?></p>
                        <p> 区・市: <?= e($_SESSION['city'] ?? '') ?></p>
                        <p> 市内区: <?= e($_SESSION['ward'] ?? '') ?></p>
                        <p> 住所: <?= e($_SESSION['town_address'] ?? '') ?></p>
                    </div>
                    <div>
                        <label for="name">庚申塔情報</label>
                        <p>造立年: <?= e($_SESSION['era'] ?? '') ?><?= e($_SESSION['year'] ?? '') ?>
                            <?= e($_SESSION['kanshi'] ?? '') ?>年
                            (西暦<?= e($_SESSION['cdate'] ?? '<不明>') ?>)</p>
                        <p>主尊: <?= e($_SESSION['figure'] ?? '') ?> 塔型:<?= e($_SESSION['type'] ?? '') ?></p>
                    </div>
                    <div>
                        <label for="upfile">写真ファイル情報</label>
                        <p>写真ファイル名: <?= e($_SESSION['pic'] ?? '') ?>
                        <p>撮影日: <?= e($_SESSION['rdate'] ?? '') ?></p>
                        <p style="color:red"><?= e($_SESSION['msg'] ?? 'エラーが発生しました') ?></p>
                        <p>最終登録数（MAXID）: <?= e($_SESSION['maxid'] ?? '不明') ?></p>
                        <p>最終登録地: <?= e($_SESSION['last_city'] ?? '不明') ?><?= e($_SESSION['last_town'] ?? '') ?> / 最終登録者: <?= e($_SESSION['last_user'] ?? '不明') ?> </p>

                    </div>
                    <input type="submit" class="button" name="OK" value="了解">

                </form>
            </div>
            <div class="right-item">

            </div>
        </div><!-- /.container .wrapper -->


    </div><!-- /#menu -->

    <footer>
        <div class="wrapper">
            <p><small>&copy; 2024 庚申塔研究所</small></p>
        </div>
    </footer>
</body>

</html>
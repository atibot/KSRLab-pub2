<?php
require_once './DbManager.php';
require_once './Encode.php';
session_start();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>KS Research Lab.</title>
    <meta name="description" content="庚申塔研究所">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSS -->
    <link rel="stylesheet" href="https://unpkg.com/ress/dist/ress.min.css">
    <link href="https://fonts.googleapis.com/css?family=Philosopher" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div id="contact1" class="big-bg">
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
            <h2 class="page-title">庚申塔地図</h2>
            <form method=POST action="redirectKS.php">
                <div>
                    <label for="name">県名や区・市名など住所を入力</label>
                    <input type="text" id="name" name="address" placeholder="（例）東京都千代田区" value="<?= e($_SESSION['address'] ?? '') ?>" />
                    <input type="submit" class="button" value="検索" />
                </div>

            </form>
            <?php
            try {
                $db = getDb();
                $stt = $db->prepare("SELECT MAX(id) FROM Koushinto");
                $stt->execute();
                $maxid = $stt->fetch(PDO::FETCH_ASSOC)['MAX(id)'];

                print '<p>現在登録されている庚申塔は' . $maxid . '件です</p>';
            } catch (PDOException $e) {
                die("エラーメッセージ：{$e->getMessage()}");
            }
            ?>
            <br>
            <a href="mailto:ksrlab@atibot.sakura.ne.jp">庚申塔研究所：ksrlab@atibot.sakura.ne.jp</a>
            <br>
            <a href="ksdisplay.php">*</a>
        </div><!-- /.wrapper -->
    </div><!-- /#contact -->

    <footer>
        <div class="wrapper">
            <p><small>&copy; 2024 庚申塔研究所</small></p>
        </div>
    </footer>
</body>

</html>
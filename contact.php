<?php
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
    <div id="contact" class="big-bg">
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
                    <input type="text" id="name" name="address" value="<?= e($_SESSION['address'] ?? '') ?>" />
                    <input type="submit" class="button" value="検索" />
                </div>

            </form>
            <?php
            print '<p style="color:blue">↓↓↓ 下側に表示されます↓↓↓ </p>';
            ?>
        </div><!-- /.wrapper -->
    </div><!-- /#contact -->



    <section id="location">
        <div class="wrapper">

            <div class="location-info">
                <p> 現在スマホに対応しておりません。PCでご覧ください。 </p>
            </div> <!-- /.location-info -->

            <script>
                //console.log(location.pathname);
                path = location.pathname;
                lpath = path.split("/");
                lpath[lpath.length - 1] = "ksplace.php";
                path = lpath.join("/");
                //console.log(path);
                fetch(`https://${location.hostname}${path}`, { //https for production
                        cache: "no-cache"
                    }) //from the server
                    .then(response => response.text())
                    .then(data => {
                        const testEL = document.querySelector(".location-info");
                        //console.log(`${data}`);
                        testEL.innerHTML = `${data}`;
                    })
                    .catch((error) => console.error("エラーです:", error));
            </script>

            <div class="location-map">
                <iframe src="ksmap.html" height="400" frameborder="0" style="border:0" allowfullscreen>
                </iframe>
            </div><!-- /.location-map -->

        </div><!-- /.wrapper -->
    </section><!-- /#location -->

    <footer>
        <div class="wrapper">
            <p><small>&copy; 2024 庚申塔研究所</small></p>
        </div>
    </footer>
</body>

</html>
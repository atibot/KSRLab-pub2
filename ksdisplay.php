<?php
require_once './DbManager.php';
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
    <table class="table">
        <thead>
            <tr>
                <th>nr</th>
                <th>rdate</th>
                <th>era</th>
                <th>nen</th>
                <th>cdate</th>
                <th>figure</th>
                <th>type</th>
                <th>pic</th>
                <th>ID</th>
                <th>user</th>
                <th>server</th>
                <th>pid</th>
            </tr>
        </thead>
        <tbody>
            <?php
            try {
                $db = getDb();
                $stt = $db->prepare("SELECT MAX(id) FROM Koushinto");
                $stt->execute();
                $maxid = $stt->fetch(PDO::FETCH_ASSOC)['MAX(id)'];
                $stt = $db->prepare("SELECT * FROM Koushinto WHERE id >= ($maxid-8)");
                $stt->execute();
                while ($row = $stt->fetch(PDO::FETCH_ASSOC)) {
                    print '<tr>';
                    foreach ($row as $value) {
                        print '<td>' . $value . '</td>';
                    }
                    print '</tr>';
                }
            } catch (PDOException $e) {
                die("エラーメッセージ：{$e->getMessage()}");
            }
            ?>
        </tbody>
    </table>

    <footer>
        <div class="wrapper">
            <p><small>&copy; 2024 庚申塔研究所</small></p>
        </div>
    </footer>
</body>

</html>
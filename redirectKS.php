<?php
require_once './DbManager.php';
require_once './Encode.php';
require_once './Address.php';

session_start();
//print_r($_POST);

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <title>結果セット</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" />
</head>

<body>
    <?php
    $address = e($_POST['address'] ?? '');
    $address = (($address === '') ? '東京都千代田区' : $address);
    $_SESSION['address'] = $address;

    //email to ksrlab@atibot.sakura.ne.jp 
    $now = new DateTime();
    $time = $now->format('Y/m/d H:i:s');
    $useripaddr = $_SERVER['REMOTE_ADDR'];
    $to = 'ksrlab@atibot.sakura.ne.jp';
    $subject = '庚申塔地図が検索されました';
    $body = "検索住所: $address\n USER: $useripaddr\n TIME: $time";
    $headers  = [
        'From' => 'ksrlab@atibot.sakura.ne.jp',
        //'Cc' => 'h-tobita@tkc.att.ne.jp',
        'X-Mailer' => 'PHP 8',
    ];
    if (mb_send_mail($to, $subject, $body, $headers)) {
        print 'メール送信に成功しました。';// for debug
    } else {
        print 'メール送信に失敗しました。';// for debug
    }

    //get address array
    $addr = getAddress($address);
    //print_r($addr);
    $prefecture = $addr['prefecture'];
    $city = $addr['city'];
    $ward = $addr['ward'];
    $town = $addr['town'];
    $chome = $addr['chome'];
    //SELECT WHERE
    $where = "prefecture LIKE '$prefecture' ";
    if ($city != null) {
        $where .= "AND city LIKE '$city' ";
    }
    if ($ward != null) {
        $where .= "AND ward LIKE  '$ward' ";
    }
    if ($town != null) {
        $where .= "AND town LIKE  '$town' ";
    }
    // = won't work somehow ????? then use LIKE
    /* still won't work
    if ($chome != null) {
        $where = $where . "AND chome LIKE '$chome' ";
    }
    */
    //print $where;

    $file = @fopen('jsondata.json', 'w') or die('ファイルを開けませんでした！');
    flock($file, LOCK_EX);
    fwrite($file, "[\n");
    try {
        $db = getDb();

        //select for check if city is in DB
        //double quate makes $name stringify here
        $stt = $db->prepare("SELECT * FROM Latlng WHERE $where ");
        $stt->execute();
        $result = $stt->fetch(PDO::FETCH_ASSOC);
        // open 'ksplace.php' 
        $pfile = @fopen('ksplace.php', 'w') or die('ファイルを開けませんでした！');
        if ($result == null) {
            fwrite($pfile, "<?='すみません、$address のデータはまだ登録されていません'?>");
        } else {
            fwrite($pfile, "<?='$prefecture$city$ward$town の庚申塔地図です。　'?><?='マーカーをクリックすると詳細情報が表示されます。'?>");
        }
        fclose($pfile);

        //select again to create the jasondata.json
        //double quate makes $name stringify
        $stt = $db->prepare("SELECT * FROM Latlng WHERE $where ");
        $stt->execute();
        $count = 0;
        while ($row = $stt->fetch(PDO::FETCH_ASSOC)) {
            // $stt->setFetchMode(PDO::FETCH_ASSOC);
            // foreach($stt as $row) { 
            $place = $row['place'];
            $city = $row['city'];
            $ward = $row['ward'];
            $town = $row['town'];
            $chome = $row['chome'];
            $banchi = $row['banchi'];
            $gou = $row['gou'];
            $lat = $row['lat'];
            $lng = $row['lng'];
            $pid = $row['pid']; //for new Latlng table

            // now fetch from Koshinto 
            $ksdata = "[";
            $kst = $db->prepare("SELECT * FROM Koushinto WHERE pid = $pid");
            $kst->execute();
            $kcount = 0;
            while ($ksrow = $kst->fetch(PDO::FETCH_ASSOC)) {
                $era = $ksrow['era'];
                $year = $ksrow['year'];
                $cdate = $ksrow['cdate'];
                $figure = $ksrow['figure'];
                $type = $ksrow['type'];
                $pic = $ksrow['pic'];
                $user = $ksrow['user'];
                $rdate = $ksrow['rdate'];
                // name and when 
                $name = $figure . ' ' . $type;
                $when = $era . $year . '年　' . '(' . substr($cdate, 0, 4) . ')';
                $kcount = $kcount + 1;
                if ($kcount > 1) {
                    $ksdata = $ksdata . ",";
                }
                $ksdata = $ksdata . "{\"pic\": \"" . $pic . "\", \"name\": \"" . $name . "\", \"when\": \"" . $when . "\", \"user\": \"" . $user ."\", \"rdate\": \"" . $rdate . "\"}";
            }
            $ksdata = $ksdata . "]";
            //addr
            $addr = $city;
            if (strlen($ward) != 0) {
                $addr .= $ward;
            };
            if (strlen($town) != 0) {
                $addr .= $town;
            };
            if (strlen($chome) != 0) {
                $addr .= $chome . "丁目";
            };
            if (strlen($banchi) != 0) {
                $addr .= $banchi;
            }
            if (strlen($gou) != 0) {
                $addr .= "‐" . $gou;
            }
            $addr = $place . " " . $addr;

            // output line
            $count = $count + 1;
            if ($count > 1) {
                fwrite($file, ",\n");
            }
            $output = "{\"ks\": $ksdata, \"addr\": \"$addr\", \"lat\": $lat, \"lng\": $lng }";
            fwrite($file, $output);
        }
        fwrite($file, "]");
    } catch (PDOException $e) {
        die("エラーメッセージ：{$e->getMessage()}");
    }
    flock($file, LOCK_UN);
    fclose($file);
    //print 'jsondata.json を作成しました。';
    //Redirect to the original page
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Cache-Control: post-check=0, pre-check=0', FALSE); // 追加してみる
    header('Location: https://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/contact.php');
    // https for production
    ?>
    </tbody>
    </table>
</body>

</html>
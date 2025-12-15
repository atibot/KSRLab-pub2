<pre>
<?php
require_once './DbManager.php';
require_once './Encode.php';
session_start();
//print_r($_SESSION);
$now = new DateTime();
$nr = $now->format('ymdHis'); // dummy (Note: now id be INTEGER PRIMARY KEY AUTOINCREMENT)
$rdate = new DateTime($_SESSION['rdate']);
$rdate = $rdate->format('Y-m-d H:i:s');
$place = $_SESSION['place'];
$prefecture = $_SESSION['prefecture'];
$city = $_SESSION['city'];
$ward = $_SESSION['ward'];
$town = $_SESSION['town'];
$chome = $_SESSION['chome'];
$banchi = $_SESSION['banchi'];
$gou = $_SESSION['gou'];
$lat = (float)$_SESSION['lat'];
$lng = (float)$_SESSION['lng'];
$era = $_SESSION['era'];
$year = (int)$_SESSION['year'];
$cdate = (int)$_SESSION['cdate'];
$figure = $_SESSION['figure'];
$type = $_SESSION['type'];
$pic = $_SESSION['pic'];
$user = $_SESSION['user'];
$server = json_encode($_SERVER); // for user analysis

//print_r("[$nr, $rdate, '$place', '$prefecture', '$city', '$ward', '$town', $chome, $banchi, $gou, $lat, $lng, '$era', $year, $cdate, '$figure', '$type', '$pic', '$user']");

if (!$_SESSION['err_flag']) {
    if (isset($_POST['OK'])) {
        //確定処理を記述する
        //print('確定処理');
        try {
            $db = getDb();

            //check if the address is already in the Latlng table. if not insert 
            //need update when ward is applied in future
            $stt = $db->prepare("SELECT * FROM Latlng WHERE 
            prefecture LIKE '$prefecture' AND
            city LIKE '$city' AND
            town LIKE '$town' AND
            chome LIKE '$chome' AND
            banchi LIKE '$banchi' AND
            gou LIKE '$gou'
            ");
            $stt->execute();
            $row = $stt->fetch(PDO::FETCH_ASSOC);
            //print ((int)($row == null));
            //die(); //for debug
            if ($row == null) {
                $stt = $db->prepare("INSERT INTO Latlng (place, prefecture, city, ward, town, chome, banchi, gou, lat, lng)
            VALUES ('$place', '$prefecture', '$city', '$ward', '$town', '$chome', '$banchi', '$gou', $lat, $lng)");
                $stt->execute();
                //get max pid
                $stt = $db->prepare("SELECT MAX(pid) FROM Latlng");
                $stt->execute();
                $pid = $stt->fetch(PDO::FETCH_ASSOC)['MAX(pid)'];
            } else {
                $pid = $row['pid'];
            }


            //save all the data in Koushinto. id will be automatically incremented.
            //double quate makes $xxx stringify here
            $stt = $db->prepare("INSERT INTO Koushinto (nr, rdate, era, year, cdate, figure, type, pic, user, server, pid)
            VALUES ($nr, '$rdate', '$era', $year, $cdate, '$figure', '$type', '$pic', '$user', '$server', $pid)");
            $stt->execute();


            //update the picture file name with pref IDxxx_
            $stt = $db->prepare("SELECT MAX(id) FROM Koushinto");
            $stt->execute();
            $maxid = $stt->fetch(PDO::FETCH_ASSOC)['MAX(id)'];
            $newpic = "ID" . $maxid . "_$pic";
            $stt = $db->prepare("UPDATE Koushinto SET pic = '$newpic' WHERE id = $maxid");
            $stt->execute();
            //$db->commit(); // PDOException: There is no active transaction


        } catch (PDOException $e) {
            die("エラーメッセージ：{$e->getMessage()}");
        }
        //rename and remove the picture file to KSpictures directory
        rename("./doc/$pic", "./KSpictures/$newpic");
        $_SESSION['pic'] = $newpic; //update the name of picture file
        //die();//debug
        $msg = '庚申塔の登録が完了しました';

        //email to ksrlab@atibot.sakura.ne.jp 
        $to = 'ksrlab@atibot.sakura.ne.jp';
        $subject = '新しい庚申塔が登録されました';
        $body = "登録日: $nr\n ID: $maxid\n 住所: $prefecture$city$town\n USER: $user";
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
    } else {
        //canceled
        @unlink("./doc/$pic");
        $msg = '庚申塔の登録は中止されました';
    }
} else {
    // otherwise, nothing done
    @unlink("./doc/$pic"); //delete if any
    $msg = '庚申塔は登録できませんでした';
}
//return to the initial page for registration
$_SESSION['msg'] = $msg;
//maxid will be shown
try {
    $db = getDb();
    $stt = $db->prepare("SELECT MAX(id) FROM Koushinto");
    $stt->execute();
    $maxid = $stt->fetch(PDO::FETCH_ASSOC)['MAX(id)'];
    $_SESSION['maxid'] = $maxid;
    $stt = $db->prepare("SELECT * FROM Koushinto WHERE id = $maxid");
    $stt->execute();
    $last = $stt->fetch(PDO::FETCH_ASSOC);
    $pid = $last['pid'];
    $stt = $db->prepare("SELECT * FROM Latlng WHERE pid = $pid");
    $stt->execute();
    $lastp = $stt->fetch(PDO::FETCH_ASSOC);
    $_SESSION['last_city'] = $lastp['city'];
    $_SESSION['last_town'] = $lastp['town'];
    $_SESSION['last_user'] = $last['user'];
} catch (PDOException $e) {
    die("エラーメッセージ：{$e->getMessage()}");
}

header('Location: https://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/register5.php');
//https for production
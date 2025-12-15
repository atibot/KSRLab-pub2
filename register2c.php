<pre>
<?php
require_once './DbManager.php';
require_once './Encode.php';
require_once './Address.php';
require_once './FullAddress.php';
require_once './ExifPicture.php';
session_start();

// for debug
//print_r($_POST);
//print_r($_FILES);
//print_r($_SERVER);
//die();
/*
  /*
写真アップロード処理
 save the file of picture uploaded
 $_FILES contains info of the picture file
*/
$err_flag = 1;
//print($pic);
//print_r($_FILES);
$rdate = '';
$full_address = '';
// e() shall be used
if ($_FILES['upfile']['error'] !== UPLOAD_ERR_OK) {
  $msg = [
    UPLOAD_ERR_INI_SIZE => 'php.iniのupload_max_filesize制限を越えています。',
    UPLOAD_ERR_FORM_SIZE => 'HTMLのMAX_FILE_SIZE 制限を越えています。',
    UPLOAD_ERR_PARTIAL => 'ファイルが一部しかアップロードされていません。',
    UPLOAD_ERR_NO_FILE => 'ファイルはアップロードされませんでした。',
    UPLOAD_ERR_NO_TMP_DIR => '一時保存フォルダーが存在しません。',
    UPLOAD_ERR_CANT_WRITE => 'ディスクへの書き込みに失敗しました。',
    UPLOAD_ERR_EXTENSION => '拡張モジュールによってアップロードが中断されました。'
  ];
  $err_msg = $msg[$_FILES['upfile']['error']];
} elseif (!in_array(
  strtolower(pathinfo($_FILES['upfile']['name'])['extension']),
  ['gif', 'jpg', 'jpeg', 'png']
)) {
  $err_msg = '画像以外のファイルはアップロードできません。';
} elseif (!in_array(
  finfo_file(finfo_open(FILEINFO_MIME_TYPE), e($_FILES['upfile']['tmp_name'])),
  ['image/gif', 'image/jpg', 'image/jpeg', 'image/png']
)) {
  $err_msg = 'ファイルの内容が画像ではありません。';
} else {
  $src = $_FILES['upfile']['tmp_name'];
  //print($src);
  //$dest = mb_convert_encoding($_FILES['upfile']['name'], 'SJIS-WIN', 'UTF-8');
  $dest = $_FILES['upfile']['name'];
  if (!move_uploaded_file($src, 'doc/' . $dest)) {
    $err_msg = 'アップロード処理に失敗しました。';
  }
}
if (!isset($err_msg)) {
  $err_flag = 0;
  $err_msg = 'ファイルはアップロードされました。';
  //get exif data
  //print($pic);
  $exifdata = getExifPicture('doc/' . $dest); //picture under .doc/
  //print_r($exifdata);
  //die();
  $rdate = $exifdata['date'];
  $lat = $exifdata['lat'];
  $lng = $exifdata['lng'];
  //print_r([$lat, $lng]);

  if ($lat == null | $lng == null) {
    $full_address = '';
    $err_flag = 2; // error no gps on 
    $err_msg = '画像に位置情報がありません。';
  } else {
    $full_address = getFullAddress($lat, $lng);
  }

  //print($full_address);
}
$_SESSION['pic'] = $_FILES['upfile']['name'];
$_SESSION['err_msg'] = $err_msg;
$_SESSION['err_flag'] = $err_flag;
$_SESSION['rdate'] = $rdate;
$_SESSION['full_address'] = $full_address; // will be deleted later
//print_r($_SESSION);
//die();

/*
所在地情報
*/
$place = e($_POST['place'] ?? '');
$address = $full_address;
$addr = getAddress($address);
/* array|false
[
  'prefecture' => $prefecture,
  'city' => $city,
  'ward' => $ward,
  'town' => $town,
  'chome' => $chome,
  'banchi' => $banchi,
  'gou' => $gou,
  'lat' => $lat, //note this is from Google Map i/f
  'lng' => $lng, //note this is from Google Map i/f
]
*/
//print (int)($addr['chome'] === '');
//print_r($addr);
//die();for debug
if ($addr) {
  $prefecture = $addr['prefecture'];
  $city = $addr['city'];
  $ward = $addr['ward'];
  $town = $addr['town'];
  $chome = $addr['chome'];
  $banchi = $addr['banchi'];
  $gou = $addr['gou'];
  //$lat = $addr['lat']; will keep lat from picture (2024/05/06 修正)
  //$lng = $addr['lng']; will keep lng from picture (2024/05/06 修正)
  $town_address = $town;
  if ($chome !== '') {
    $town_address .= $chome . "丁目";
  }
  if ($banchi !== '') {
    $town_address .= "-" . $banchi;
  }
  if ($gou !== '') {
    $town_address .=  "-" . $gou;
  }

  //set _SESSION values
  $_SESSION['place'] = $place;
  $_SESSION['prefecture'] = $prefecture;
  $_SESSION['city'] = $city;
  $_SESSION['ward'] = $ward;
  $_SESSION['town_address'] = $town_address;
  // for register4.php to register the data
  $_SESSION['town'] = $town;
  $_SESSION['chome'] = $chome;
  $_SESSION['banchi'] = $banchi;
  $_SESSION['gou'] = $gou;
  $_SESSION['lat'] = $lat;
  $_SESSION['lng'] = $lng;
} else {
  $_SESSION['place'] = '';
  $_SESSION['prefecture'] = '';
  $_SESSION['city'] = '';
  $_SESSION['ward'] = '';
  $_SESSION['town_address'] = '';
}

//print_r($_SESSION);

/*
造立年
*/
$era = e($_POST['era'] ?? '');
$year = e($_POST['year'] ?? '');
$year = mb_convert_kana($year, "n");
try {
  $db = getDb();
  //select for check if era&nen in the Eratbl
  //double quate makes $xxx stringify here
  $stt = $db->prepare("SELECT * FROM Eratbl WHERE era LIKE '$era' AND nen LIKE '$year' "); //AND nen = '$yearN' 
  $stt->execute();
  $res = $stt->fetch(PDO::FETCH_ASSOC);
  $cdate = $res['cdate'];
  $kanshi = $res['kanshi'];
} catch (PDOException $e) {
  die("エラーメッセージ：{$e->getMessage()}");
}

$_SESSION['era'] = $era;
$_SESSION['year'] = $year;
$_SESSION['cdate'] = $cdate;
$_SESSION['kanshi'] = $kanshi; //omake

/*
主尊と造型
*/
$figure = e($_POST['figure'] ?? '');
$type = e($_POST['type'] ?? '');

$_SESSION['figure'] = $figure;
$_SESSION['type'] = $type;

/*
登録者名
*/
$user = e($_POST['user'] ?? '');

$_SESSION['user'] = $user;
/*
Confirmation
*/
//skip for test purpose only
header('Location: https://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/register3.php');
//https:// for production
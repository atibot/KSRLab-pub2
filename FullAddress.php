<?php
require_once './API-Key.php';

function getFullAddress($lat, $lng): string
{
 /*
 Geocoding (latitude/longitude lookup)
 cURLを使って住所から緯度経度を取得し
 formatted address （住所情報）を返す
 */
$latlng = $lat . ',' . $lng;
$key  = setAPI_Key(); //My API_key
$lang = urlencode('ja'); //日本語表示
$url  = "https://maps.googleapis.com/maps/api/geocode/json?latlng=$latlng&key=$key&language=$lang";

// Create a curl call
$ch      = curl_init();
$timeout = 10; //10秒タイムアウト

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); //server証明書の検証をしない
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); //curl_exec() の戻り値を 文字列で返す
curl_setopt($ch, CURLOPT_HEADER, false); //ヘッダの内容は出力しない
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout); // 0 は永遠に待ち続ける

$data = curl_exec($ch);
// エラーが発生したかどうかを確認します
if (curl_errno($ch)) {
    die('<div style="color:Red;">' . 'Curl error: ' . curl_error($ch) . '</div>');
}
//print_r($data);

// send request and wait for response

$json = json_decode($data);
curl_close($ch);

if (is_null($json->status) or $json->status != 'OK' and $json->status != 'ZERO_RESULTS') {
    die('<div style="color:Red;">' . 'Failure To Retrieve Geodata' . $latlng . $json->status . '</div>');
}
if ($json->status == 'ZERO_RESULTS') {
    die('<div style="color:Red;">' . '住所が存在しません' . '</div>');
}
//print_r($json->results[0]);
return $json->results[0]->formatted_address;
}

<?php
require_once './API-Key.php';

function getAddress(string $address): array|false
{
    /*
 Geocoding (latitude/longitude lookup)
 cURLを使って住所から緯度経度を取得し
 address aray （住所情報）を返す
 */
    $addr = urlencode($address);
    $key  = setAPI_Key(); //My API_key
    $lang = urlencode('ja'); //日本語表示
    $url  = "https://maps.googleapis.com/maps/api/geocode/json?address=$addr&key=$key&language=$lang";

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
        //die('<div style="color:Red;">' . 'Failure To Retrieve Geodata' . $address . $json->status . '</div>');
        return false;
    }
    if ($json->status == 'ZERO_RESULTS') {
        //die('<div style="color:Red;">' . '住所が存在しません' . '</div>');
        return false;
    }

    //get prefecture city ward town chome-banchi-gou from the address
    $prefecture = null;
    $city = null;
    $ward = null;
    $town = null;
    $chome = null;
    $banchi = null;
    $gou = null;
    foreach ($json->results[0]->address_components as $component) {
        $type0 = $component->types[0];
        $name = $component->long_name;
        if ($type0 === 'premise') {
            $gou = $name;
        } elseif ($type0 === 'political') {
            $type2 = $component->types[2];
            if ($type2 === 'sublocality_level_4') {
                $banchi = $name;
            } elseif ($type2 == 'sublocality_level_3') {
                $chome = mb_strstr($name, '丁目', true);
            } elseif ($type2 == 'sublocality_level_2') {
                $town = $name;
            } elseif ($type2 == 'sublocality_level_1') {
                $ward = $name;
            } else {
            } // illegal case ignored
        } elseif ($type0 === 'locality') {
            $city = $name;
        } elseif ($type0 === 'administrative_area_level_1') {
            $prefecture = $name;
        } else {
        } //ignore
    }
    //convert to integer
    
    $chome = mb_convert_kana($chome, 'n');
    $banchi = mb_convert_kana($banchi, 'n');
    $gou = mb_convert_kana($gou, 'n');
    
    //geodata
    $lat = $json->results[0]->geometry->location->lat;
    $lng = $json->results[0]->geometry->location->lng;
    $return = [
        'prefecture' => $prefecture,
        'city' => $city,
        'ward' => $ward,
        'town' => $town,
        'chome' => $chome,
        'banchi' => $banchi,
        'gou' => $gou,
        'lat' => $lat,
        'lng' => $lng,
    ];
    //debug
    //print_r($return);
    return $return;
}

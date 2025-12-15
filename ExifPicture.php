<?php
/*
写真ファイルから撮影日と位置情報を取り出す
function etExifPicture( string $pic ): array|false
    array ['date' => $date, 'lat' => $lat, 'lng' => $lng]
*/

function getExifPicture($pic): array|false
{
    $date = null;
    $lat = null;
    $lng = null;
    $exif = exif_read_data($pic, 0, true);
    if (!$exif) {
        return false;
    }
    $date = isset($exif["EXIF"]['DateTimeOriginal']) ? $exif["EXIF"]['DateTimeOriginal'] : "";
    if (isset($exif["GPS"])) {
        // 緯度を60進数から10進数に変換する
        $lat = get_10_from_60_exif($exif["GPS"]['GPSLatitudeRef'], $exif["GPS"]['GPSLatitude']);
        // 経度を60進数から10進数に変換する
        $lng = get_10_from_60_exif($exif["GPS"]['GPSLongitudeRef'], $exif["GPS"]['GPSLongitude']);
    }
    return ['date' => $date, 'lat' => $lat, 'lng' => $lng];
}

function get_10_from_60_exif($ref, $gps)
{
    // 60進数から10進数に変換
    $data = convert_float($gps[0]) + (convert_float($gps[1]) / 60) + (convert_float($gps[2]) / 3600);
    $data = round($data, 7);//小数点以下７桁に四捨五入(2024/05/06修正)

    //南緯、または西経の場合はマイナスにして返却
    return ($ref == 'S' || $ref == 'W') ? ($data * -1) : $data;
}

// [例:986/100]という文字列を[986÷100=9.86]というように数値に変換する関数
function convert_float($str)
{
    $val = explode('/', $str);
    return (isset($val[1])) ? $val[0] / $val[1] : $str;
}

var map;
function initMap(data) {
    //console.log("initMap");
    if (data[0] === undefined) {
        return;
    }
    var center = { lat: data[0]['lat'], lng: data[0]['lng'] };
    var map = new google.maps.Map(document.getElementById('gmap'), {
        zoom: 14,
        center: center
    });

    var infowindow = new google.maps.InfoWindow({});
    var marker;
    //console.log(typeof (data));
    //console.log(data);
    data.forEach(e => {
        marker = new google.maps.Marker({
            position: new google.maps.LatLng(e[`lat`], e[`lng`]),
            map: map,
            title: e['addr'],
        });
        const pic = "<img src='./KSpictures/";
        const window = "hight=154 width=154";
        var content = "";
        //console.log(e['ks']);//Array
        for (const k of e['ks']) {
            //console.log(typeof(k));
            //console.log(k);
            content = content + pic + k["pic"] + "' " + window + "/><br />" + k["name"] + "<br />"
               + k["when"] + "<br />" + "登録者： " + k["user"] + "<br />" + "撮影日： " + k["rdate"] + "<br />";
        };
        //console.log(content);
        google.maps.event.addListener(marker, 'click', (function (marker) {
            return function () {
                infowindow.setContent(`${content}
                <h2>庚申塔</h2>${e['addr']}`);
                infowindow.open(map, marker);
            }
        })(marker));
    });
}

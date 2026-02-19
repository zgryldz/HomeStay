<?php
ini_set('display_errors',true);
error_reporting(E_ALL);

include 'db.php';
include 'session.php';

function opsiyonSayisi() {
    global $db, $db_rooms;
    
    $result = $db->query("SELECT COUNT(*) FROM $db_rooms");
    echo $result->fetch()['COUNT(*)'];
}

function ilanlar() {
    global $db, $db_rooms, $db_rooms_id, $db_rooms_owner, $db_rooms_location, $db_rooms_capacity, $db_rooms_bed, $db_rooms_bath, $db_rooms_price, $db_rooms_info, $db_rooms_amenityWifi,
        $db_rooms_amenityTv, $db_rooms_amenityAirConditioner, $db_rooms_amenityHotWater, $db_rooms_amenityShower, $db_rooms_amenityKitchen, $db_rooms_amenityFurniture,
        $db_rooms_housingType, $db_rooms_durationStart, $db_rooms_durationEnd, $db_pictures, $db_pictures_roomId, $db_pictures_file, $db_comments, $db_comments_roomId, $db_comments_star;
    
    $result = $db->query("SELECT * FROM $db_rooms");
    while ($row = $result->fetch()) {
        $kapak = $db->query("SELECT $db_pictures_file FROM $db_pictures WHERE $db_pictures_roomId=$row[$db_rooms_id]")->fetch()[$db_pictures_file];
        
        $yildizlar = $db->query("SELECT $db_comments_star FROM $db_comments WHERE $db_comments_roomId=$row[$db_rooms_id]")->fetchAll();
        $yildizSayisi = count($yildizlar);
        if ($yildizSayisi === 0) {
            $ortalama = 0;
        } else {
            $toplam = 0;
            foreach ($yildizlar as $r) {
                $toplam += intval($r[$db_comments_star]);
            }
            $ortalama = floor($toplam / $yildizSayisi);
        }
        
        $ilanlar[] = "[$row[$db_rooms_id], $row[$db_rooms_owner], '$row[$db_rooms_location]', $row[$db_rooms_capacity], $row[$db_rooms_bed], $row[$db_rooms_bath], $row[$db_rooms_price],
            '$row[$db_rooms_info]', 'img/$kapak', $ortalama, $row[$db_rooms_amenityWifi], $row[$db_rooms_amenityTv], $row[$db_rooms_amenityAirConditioner],
            $row[$db_rooms_amenityHotWater], $row[$db_rooms_amenityShower], $row[$db_rooms_amenityKitchen], $row[$db_rooms_amenityFurniture], '$row[$db_rooms_housingType]',
            '$row[$db_rooms_durationStart]', '$row[$db_rooms_durationEnd]']";
    }
    echo implode(',', $ilanlar);
}

function toplamKonut($konutTipi) {
    global $db, $db_rooms, $db_rooms_id, $db_rooms_housingType;
    
    $query = $db->prepare("SELECT COUNT($db_rooms_id) AS adet FROM $db_rooms WHERE $db_rooms_housingType=?");
    $query->execute([$konutTipi]);
    echo $query->fetch()['adet'];
}

function toplamOlanak($olanak) {
    global $db, $db_rooms, $db_rooms_id;
    
    $result = $db->query("SELECT COUNT($db_rooms_id) AS adet FROM $db_rooms WHERE $olanak=1");
    echo $result->fetch()['adet'];
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>İlanlar Sayfası</title>
        <link rel="icon" href="img/favicon.ico">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
        <script>
            var ilanlar = [
                //ilan no, ekleyen, lokasyon, kisi, yatak, banyo, fiyat, aciklama, kapak, yildiz, wifi, tv, klima, sicak su, dus, mutfak, mobilya, konut tipi, sure baslangic, sure bitis
                <?php ilanlar(); ?>
            ];
            var filtreliIlanlar = [...ilanlar], konutTipiFiltresiAcikMi = false, konutTipiFiltresi = [], olanakFiltreleri = [];
            const INDEX_ILAN_NO = 0, INDEX_EKLEYEN = 1, INDEX_LOKASYON = 2, INDEX_KISI = 3, INDEX_YATAK = 4, INDEX_BANYO = 5, INDEX_FIYAT = 6, INDEX_ACIKLAMA = 7, INDEX_KAPAK = 8,
                INDEX_YILDIZ = 9, INDEX_OLANAK_WIFI = 10, INDEX_OLANAK_TV = 11, INDEX_OLANAK_KLIMA = 12, INDEX_OLANAK_SICAK_SU = 13, INDEX_OLANAK_DUS = 14, INDEX_OLANAK_MUTFAK = 15,
                INDEX_OLANAK_MOBILYA = 16, INDEX_KONUT_TIPI = 17, INDEX_SURE_BASLANGIC = 18, INDEX_SURE_BITIS = 19;
            const MAX_YILDIZ = 5, SAYFA_BASINA_ILAN = 6;
            
            function ilanIndexToString(index) {
                switch (index) {
                    case INDEX_OLANAK_WIFI: return 'INDEX_OLANAK_WIFI';
                    case INDEX_OLANAK_TV: return 'INDEX_OLANAK_TV';
                    case INDEX_OLANAK_KLIMA: return 'INDEX_OLANAK_KLIMA';
                    case INDEX_OLANAK_SICAK_SU: return 'INDEX_OLANAK_SICAK_SU';
                    case INDEX_OLANAK_DUS: return 'INDEX_OLANAK_DUS';
                    case INDEX_OLANAK_MUTFAK: return 'INDEX_OLANAK_MUTFAK';
                    case INDEX_OLANAK_MOBILYA: return 'INDEX_OLANAK_MOBILYA';
                    default: return null;
                }
            }
            
            function birOncekiSayfayiSec() {
                var spans = [...document.getElementById('sayfasayisi').getElementsByTagName('span')];
                for (var i = 1; i < spans.length; i++) {
                    if (spans[i].className === 'current') {
                        sayfaSec(i - 1);
                        
                        spans[i].className = '';
                        spans[i - 1].className = 'current';
                        
                        break;
                    }
                }
            }

            function birSonrakiSayfayiSec() {
                var spans = [...document.getElementById('sayfasayisi').getElementsByTagName('span')];
                for (var i = 0; i < spans.length - 1; i++) {
                    if (spans[i].className === 'current') {
                        sayfaSec(i + 1);
                        
                        spans[i].className = '';
                        spans[i + 1].className = 'current';
                        
                        break;
                    }
                }
            }
            
            function lokasyonGirisCikisMisafirFiltreleURL(lokasyon, giris, cikis, misafir) {
                var sehir = lokasyon.split('/')[0];
                ilanlar = ilanlar.filter(ilan => misafir <= ilan[INDEX_KISI]).filter(ilan => ilan[INDEX_LOKASYON].split('/')[0] === sehir);
                ilanlar = ilanlar.filter(ilan => {
                    var baslangicDate = Date.parse(ilan[INDEX_SURE_BASLANGIC]), bitisDate = Date.parse(ilan[INDEX_SURE_BITIS]);
                    var girisDate = Date.parse(giris), cikisDate = Date.parse(cikis);
                    return (baslangicDate <= girisDate && girisDate <= bitisDate)
                        || (baslangicDate <= cikisDate && cikisDate <= bitisDate)
                        || (girisDate <= baslangicDate && bitisDate <= cikisDate);
                });
                filtreliIlanlar = [...ilanlar];
                
                if (filtreliIlanlar.length === 0) {
                    [...document.getElementById('ilanlar').getElementsByClassName('oda')].forEach(e => e.remove());
                    document.getElementById('sayfasayisi').innerHTML = '';
                } else {
                    var yeniSayfa = 0;
                    sayfaButonlariniKoy(yeniSayfa);
                    sayfaSec(yeniSayfa, false);
                }
            }
            
            function konutTipiFiltreleURL(index, value) {
                [...document.querySelectorAll('.filtre')].filter(e => e.querySelector('p').innerHTML === value).pop().querySelector('input').checked = true;
                
                konutTipiFiltresiAcikMi = true;
                konutTipiFiltresi = [index, value];
                
                filtreliIlanlar = filtreliIlanlar.filter(ilan => ilan[index] === value);
                if (olanakFiltreleri.length > 0) {
                    olanakFiltreleri.forEach(filtre => {
                        var idx = filtre[0], val = filtre[1];
                        filtreliIlanlar = filtreliIlanlar.filter(ilan => ilan[idx] === val);
                    });
                }
                
                if (filtreliIlanlar.length === 0) {
                    [...document.getElementById('ilanlar').getElementsByClassName('oda')].forEach(e => e.remove());
                    document.getElementById('sayfasayisi').innerHTML = '';
                } else {
                    var yeniSayfa = 0;
                    sayfaButonlariniKoy(yeniSayfa);
                    sayfaSec(yeniSayfa, false);
                }
            }
            
            function konutTipiFiltrele(buton, index, value) {
                var toggle = buton.checked;
                if (konutTipiFiltresiAcikMi && toggle) {
                    buton.checked = false;
                    return;
                }
                
                konutTipiFiltresiAcikMi = toggle;
                konutTipiFiltresi = toggle ? [index, value] : [];
                if (toggle) {
                    filtreliIlanlar = filtreliIlanlar.filter(ilan => ilan[index] === value);
                    if (olanakFiltreleri.length > 0) {
                        olanakFiltreleri.forEach(filtre => {
                            var idx = filtre[0], val = filtre[1];
                            filtreliIlanlar = filtreliIlanlar.filter(ilan => ilan[idx] === val);
                        });
                    }
                } else {
                    filtreliIlanlar = [...ilanlar];
                    if (olanakFiltreleri.length > 0) {
                        olanakFiltreleri.forEach(filtre => {
                            var idx = filtre[0], val = filtre[1];
                            filtreliIlanlar = filtreliIlanlar.filter(ilan => ilan[idx] === val);
                        });
                    }
                }
                
                var url = new URL(window.location);
                if (toggle)
                    url.searchParams.set('konut_tipi', index + '-' + encodeURIComponent(value));
                else
                    url.searchParams.delete('konut_tipi');
                window.history.pushState({}, '', url);
                
                if (filtreliIlanlar.length === 0) {
                    [...document.getElementById('ilanlar').getElementsByClassName('oda')].forEach(e => e.remove());
                    document.getElementById('sayfasayisi').innerHTML = '';
                } else {
                    var yeniSayfa = 0;
                    sayfaButonlariniKoy(yeniSayfa);
                    sayfaSec(yeniSayfa, false);
                }
            }
            
            function olanakFiltreleURL(olanaklar) {
                olanaklar.forEach(filtre => {
                    var str = ilanIndexToString(filtre[0]);
                    [...document.querySelectorAll('.filtre')].filter(e => e.querySelector('input').getAttribute('onclick').includes(str))[0].querySelector('input').checked = true;
                });
                
                olanakFiltreleri = olanakFiltreleri.concat(olanaklar);
                olanakFiltreleri.forEach(filtre => {
                    var idx = filtre[0], val = filtre[1];
                    filtreliIlanlar = filtreliIlanlar.filter(ilan => ilan[idx] === val);
                });
                
                if (konutTipiFiltresi) {
                    var idx = konutTipiFiltresi[0], val = konutTipiFiltresi[1];
                    filtreliIlanlar = filtreliIlanlar.filter(ilan => ilan[idx] === val);
                }
                
                if (filtreliIlanlar.length === 0) {
                    [...document.getElementById('ilanlar').getElementsByClassName('oda')].forEach(e => e.remove());
                    document.getElementById('sayfasayisi').innerHTML = '';
                } else {
                    var yeniSayfa = 0;
                    sayfaButonlariniKoy(yeniSayfa);
                    sayfaSec(yeniSayfa, false);
                }
            }
            
            function olanakFiltrele(buton, index, value) {
                var toggle = buton.checked;
                if (toggle)
                    olanakFiltreleri.push([index, value]);
                else
                    olanakFiltreleri = olanakFiltreleri.filter(filtre => filtre[0] !== index);
                
                if (toggle) {
                    olanakFiltreleri.forEach(filtre => {
                        var idx = filtre[0], val = filtre[1];
                        filtreliIlanlar = filtreliIlanlar.filter(ilan => ilan[idx] === val);
                    });
                    if (konutTipiFiltresi) {
                        var idx = konutTipiFiltresi[0], val = konutTipiFiltresi[1];
                        filtreliIlanlar = filtreliIlanlar.filter(ilan => ilan[idx] === val);
                    }
                } else {
                    filtreliIlanlar = [...ilanlar];
                    olanakFiltreleri.forEach(filtre => {
                        var idx = filtre[0], val = filtre[1];
                        filtreliIlanlar = filtreliIlanlar.filter(ilan => ilan[idx] === val);
                    });
                    if (konutTipiFiltresi) {
                        var idx = konutTipiFiltresi[0], val = konutTipiFiltresi[1];
                        filtreliIlanlar = filtreliIlanlar.filter(ilan => ilan[idx] === val);
                    }
                }
                
                var url = new URL(window.location);
                if (olanakFiltreleri.length > 0)
                    url.searchParams.set('olanaklar', olanakFiltreleri.map(filtre => filtre[0] + '-' + filtre[1]).join('_'));
                else
                    url.searchParams.delete('olanaklar');
                window.history.pushState({}, '', url);
                
                if (filtreliIlanlar.length === 0) {
                    [...document.getElementById('ilanlar').getElementsByClassName('oda')].forEach(e => e.remove());
                    document.getElementById('sayfasayisi').innerHTML = '';
                } else {
                    var yeniSayfa = 0;
                    sayfaButonlariniKoy(yeniSayfa);
                    sayfaSec(yeniSayfa, false);
                }
            }
            
            function ilanlariKoy(sayfa) {
                [...document.getElementById('ilanlar').getElementsByClassName('oda')].forEach(e => e.remove());
                
                var start = sayfa * SAYFA_BASINA_ILAN;
                var end = ((start + SAYFA_BASINA_ILAN) <= filtreliIlanlar.length) ? start + SAYFA_BASINA_ILAN : (start + (filtreliIlanlar.length % SAYFA_BASINA_ILAN));
                
                function olanaklar(ilan) {
                    var sonuc = '';
                    sonuc += ilan[INDEX_OLANAK_WIFI] ? '/ Wifi' : '';
                    sonuc += ilan[INDEX_OLANAK_TV] ? ' / TV' : '';
                    sonuc += ilan[INDEX_OLANAK_KLIMA] ? ' / Klima' : '';
                    sonuc += ilan[INDEX_OLANAK_SICAK_SU] ? ' / Sıcak Su' : '';
                    sonuc += ilan[INDEX_OLANAK_DUS] ? ' / Duş' : '';
                    sonuc += ilan[INDEX_OLANAK_MUTFAK] ? ' / Mutfak' : '';
                    sonuc += ilan[INDEX_OLANAK_MOBILYA] ? ' / Mobilya' : '';
                    return sonuc;
                }
                
                for (var i = start; i < end; i++) {
                    var ilan = filtreliIlanlar[i];
                    var inner =
                        `<div class="oda-img">
                            <a href="ilan_detay_sayfa.php?<?php echo "$db_rooms_id"; ?>=${ilan[INDEX_ILAN_NO]}">
                                <img src="${ilan[INDEX_KAPAK]}">
                            </a>
                        </div>
                        <div class="oda-bilgi">
                            <p>Oda ${ilan[INDEX_ILAN_NO]}</p>
                            <a href="ilan_detay_sayfa.php?<?php echo "$db_rooms_id"; ?>=${ilan[INDEX_ILAN_NO]}">
                                <h3>${ilan[INDEX_LOKASYON]}</h3>
                            </a>
                            <p>${ilan[INDEX_YATAK]} Yatak / ${ilan[INDEX_BANYO]} Banyo ${olanaklar(ilan)}</p>
                            ${'<i class="fa-solid fa-star"></i>'.repeat(ilan[INDEX_YILDIZ])}${'<i class="fa-regular fa-star"></i>'.repeat(MAX_YILDIZ-ilan[INDEX_YILDIZ])}
                            <div class="oda-fiyat">
                                <p>${ilan[INDEX_KISI]} Misafir</p>
                                <h4>${ilan[INDEX_FIYAT]}₺ <span>/gün</span></h4>
                            </div>
                        </div>`;
                    
                    var divIlan = document.createElement('div');
                    divIlan.className = 'oda';
                    divIlan.innerHTML = inner;
                    document.getElementById('ilanlar').append(divIlan);
                }
            }
            
            function sayfaSec(sayfa, enAsagiyaGit = true) {
                ilanlariKoy(sayfa);
                
                document.getElementById('sayfasayisi').querySelector('.current').className = '';
                document.getElementById('sayfasayisi').getElementsByTagName('span')[sayfa].className = 'current';
                
                var url = new URL(window.location);
                if (sayfa === 0)
                    url.searchParams.delete('sayfa');
                else
                    url.searchParams.set('sayfa', sayfa);
                window.history.pushState({}, '', url);
                if (enAsagiyaGit)
                    window.scrollTo(0, document.body.scrollHeight);
            }
            
            function sayfaButonlariniKoy(sayfa) {
                document.getElementById('sayfasayisi').innerHTML = '';
                document.getElementById('sayfasayisi').innerHTML = '<img src="img/arrow.png" onclick="birOncekiSayfayiSec();">';
                
                var sayfaSayisi = Math.ceil(filtreliIlanlar.length / SAYFA_BASINA_ILAN);
                for (var i = 0; i < sayfaSayisi; i++)
                    document.getElementById('sayfasayisi').innerHTML += `<span ${i===sayfa?'class="current"':''} onclick="sayfaSec(parseInt(this.innerHTML)-1);">${i + 1}</span>`;
                
                document.getElementById('sayfasayisi').innerHTML += '<img src="img/arrow.png" class="right-arrow" onclick="birSonrakiSayfayiSec();">';
            }
            
            function ilanlarSayfa() {
                var params = new URL(window.location.href).searchParams;
                
                var sayfa = parseInt(params.get('sayfa'));
                if (isNaN(sayfa)) sayfa = 0;
                
                ilanlariKoy(sayfa);
                sayfaButonlariniKoy(sayfa);
                
                var lokasyon = params.get('<?php echo $db_rooms_location; ?>');
                var giris = params.get('<?php echo $db_reservations_start; ?>');
                var cikis = params.get('<?php echo $db_reservations_end; ?>');
                var misafir = parseInt(params.get('<?php echo $db_reservations_guest; ?>'));
                if (lokasyon && giris && cikis && misafir) {
                    lokasyonGirisCikisMisafirFiltreleURL(decodeURIComponent(lokasyon), giris, cikis, misafir);
                }
                
                var konutTipi = params.get('konut_tipi');
                if (konutTipi) {
                    var arr = konutTipi.split('-');
                    konutTipiFiltreleURL(arr[0], decodeURIComponent(arr[1]));
                }
                
                var olanaklar = params.get('olanaklar');
                if (olanaklar) {
                    var arr = olanaklar.split('_').map(filtre => filtre.split('-')).map(filtre => [parseInt(filtre[0]), parseInt(filtre[1])]);
                    olanakFiltreleURL(arr);
                }
            }
			
            
            window.onload = ilanlarSayfa;
        </script>
    </head>
    <body>
        <nav class="navbar-white">
            <a href="ana_sayfa.php">
                <img src="img/logo-red.png" class="logo">
            </a>
            <ul class="nav-links">
                <li><a href="ana_sayfa.php?#populer_oda_id">En Beğenilen Odalar</a></li>
                <li><a href="ilanlar_sayfa.php" class="active">Seyahat Edin</a></li>
            </ul>
            <div>
                <?php if (girisYapildiMi()): ?>
                    <p class="adsoyad"><?php echo "$_SESSION[$db_members_firstName] $_SESSION[$db_members_lastName]"; ?></p>
                <?php endif; ?>
                <a href="ilan_ekle_sayfa.php" class="ilanekle-btn">İlan Ekle</a>
                <?php if (!girisYapildiMi()): ?>
                    <a href="giris_yap_sayfa.php" class="giris-btn">Giriş Yap</a>
                <?php endif; ?>
                <?php if (!girisYapildiMi()): ?>
                    <a href="kayit_ol_sayfa.php" class="kayit-btn">Kayıt Ol</a>
                <?php endif; ?>
                <?php if (girisYapildiMi()): ?>
                    <a href="cikis_yap_sayfa.php" class="cikis-btn">Çıkış Yap</a>
                <?php endif; ?>
            </div>
            <font-awesome-icon icon="fa-solid fa-user-secret" />
        </nav>
        <div class="container">
            <div class="list-container">
                <div class="left-col" id="ilanlar">
                    <p><?php opsiyonSayisi(); ?> Opsiyon</p>
                    <h1>Önerilen Odalar</h1>
                </div>
                <div class="right-col">
                    <div class="sidebar">
                        <h2>Filtre</h2>
                        <h3>Konut Tipi</h3>
                        <?php foreach ([$db_rooms_housingApartment, $db_rooms_housingResidence, $db_rooms_housingDetachedHouse,
                                $db_rooms_housingVilla, $db_rooms_housingMansion] as $konutTipi): ?>
                            <div class="filtre">
                                <input type="checkbox" onclick="konutTipiFiltrele(this, INDEX_KONUT_TIPI, '<?php echo $konutTipi; ?>')">
                                <p><?php echo $konutTipi; ?></p>
                                <span>(<?php toplamKonut($konutTipi); ?>)</span>
                            </div>
                        <?php endforeach; ?>
                        <h3>Ek Özellikler</h3>
                        <div class="filtre">
                            <input type="checkbox" onclick="olanakFiltrele(this, INDEX_OLANAK_WIFI, 1)">
                            <p>Wifi</p>
                            <span>(<?php echo toplamOlanak($db_rooms_amenityWifi); ?>)</span>
                        </div>
                        <div class="filtre">
                            <input type="checkbox" onclick="olanakFiltrele(this, INDEX_OLANAK_TV, 1)">
                            <p>TV</p>
                            <span>(<?php echo toplamOlanak($db_rooms_amenityTv); ?>)</span>
                        </div>
                        <div class="filtre">
                            <input type="checkbox" onclick="olanakFiltrele(this, INDEX_OLANAK_KLIMA, 1)">
                            <p>Klima</p>
                            <span>(<?php echo toplamOlanak($db_rooms_amenityAirConditioner); ?>)</span>
                        </div>
                        <div class="filtre">
                            <input type="checkbox" onclick="olanakFiltrele(this, INDEX_OLANAK_SICAK_SU, 1)">
                            <p>Sıcak Su</p>
                            <span>(<?php echo toplamOlanak($db_rooms_amenityHotWater); ?>)</span>
                        </div>
                        <div class="filtre">
                            <input type="checkbox" onclick="olanakFiltrele(this, INDEX_OLANAK_DUS, 1)">
                            <p>Duş</p>
                            <span>(<?php echo toplamOlanak($db_rooms_amenityShower); ?>)</span>
                        </div>
                        <div class="filtre">
                            <input type="checkbox" onclick="olanakFiltrele(this, INDEX_OLANAK_MUTFAK, 1)">
                            <p>Mutfak</p>
                            <span>(<?php echo toplamOlanak($db_rooms_amenityKitchen); ?>)</span>
                        </div>
                        <div class="filtre">
                            <input type="checkbox" onclick="olanakFiltrele(this, INDEX_OLANAK_MOBILYA, 1)">
                            <p>Mobilya</p>
                            <span>(<?php echo toplamOlanak($db_rooms_amenityFurniture); ?>)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sayfa-sayısı" id="sayfasayisi"></div>
        <div class="footer">
            <a href="https://facebook.com/"><i class="fab fa-facebook"></i></a>
            <a href="https://instagram.com/"><i class="fab fa-instagram"></i></a>
            <a href="https://youtube.com/"><i class="fab fa-youtube"></i></a>
            <a href="https://twitter.com/"><i class="fab fa-twitter"></i></a>
            <hr>
            <p>Tüm hakları saklıdır, HomeStay 2022.</p>
        </div>
    </body>
</html>

<?php
ini_set('display_errors',true);
error_reporting(E_ALL);

include 'db.php';
include 'session.php';

function ilanlar() {
    global $db, $db_rooms, $db_rooms_id, $db_rooms_owner, $db_rooms_location, $db_rooms_capacity, $db_rooms_bed, $db_rooms_bath, $db_rooms_price, $db_rooms_info, $db_rooms_amenityWifi,
        $db_rooms_amenityTv, $db_rooms_amenityAirConditioner, $db_rooms_amenityHotWater, $db_rooms_amenityShower, $db_rooms_amenityKitchen, $db_rooms_amenityFurniture,
        $db_rooms_housingType, $db_rooms_durationStart, $db_rooms_durationEnd, $db_pictures, $db_pictures_roomId, $db_pictures_file, $db_comments, $db_comments_roomId, $db_comments_star;
		
	
    $result = $db->query("SELECT q2.* FROM (SELECT i.id, AVG(y.yildiz) avg_yildiz FROM ilanlar i, yorumlar y WHERE i.id = y.ilan_id GROUP BY i.id) q1, $db_rooms q2 WHERE q1.id = q2.$db_rooms_id ORDER BY avg_yildiz DESC");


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
			
		
		//array_multisort($ilanlar, SORT_DESC, $ortalama);
		

		
    }
    echo implode(',', $ilanlar);
}


?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HomeStay AnaSayfa</title>
        <link rel="icon" href="img/favicon.ico">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
		<script>
		    var ilanlar = [
                //ilan no, ekleyen, lokasyon, kisi, yatak, banyo, fiyat, aciklama, kapak, yildiz, wifi, tv, klima, sicak su, dus, mutfak, mobilya, konut tipi, sure baslangic, sure bitis
                <?php ilanlar(); ?>
            ];
			
			//console.log(ilanlar);
			
            var filtreliIlanlar = [...ilanlar], konutTipiFiltresiAcikMi = false, konutTipiFiltresi = [], olanakFiltreleri = [];
            const INDEX_ILAN_NO = 0, INDEX_EKLEYEN = 1, INDEX_LOKASYON = 2, INDEX_KISI = 3, INDEX_YATAK = 4, INDEX_BANYO = 5, INDEX_FIYAT = 6, INDEX_ACIKLAMA = 7, INDEX_KAPAK = 8,
                INDEX_YILDIZ = 9, INDEX_OLANAK_WIFI = 10, INDEX_OLANAK_TV = 11, INDEX_OLANAK_KLIMA = 12, INDEX_OLANAK_SICAK_SU = 13, INDEX_OLANAK_DUS = 14, INDEX_OLANAK_MUTFAK = 15,
                INDEX_OLANAK_MOBILYA = 16, INDEX_KONUT_TIPI = 17, INDEX_SURE_BASLANGIC = 18, INDEX_SURE_BITIS = 19;
            const MAX_YILDIZ = 5, SAYFA_BASINA_ILAN = 6;
		
            function ilanlariKoy() {
				var sayfa = 1;
				//console.log("HERE");
                [...document.getElementById('populer_id').getElementsByClassName('oda')].forEach(e => e.remove());
                
                var start = 0; // sayfa * SAYFA_BASINA_ILAN;
                var end = 4; // ((start + SAYFA_BASINA_ILAN) <= filtreliIlanlar.length) ? start + SAYFA_BASINA_ILAN : (start + (filtreliIlanlar.length % SAYFA_BASINA_ILAN));
                
				//console.log("start", start);
				//console.log("end", end);
				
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
                    document.getElementById('populer_id').append(divIlan);
                }
            }
			
			
			window.onload = ilanlariKoy;
		</script>
	</head>
    <body>
        <div class="header">
            <nav>
                <a href="ana_sayfa.php">
                    <img src="img/logo.png" class="logo">
                </a>
                <ul class="nav-links">
                    <li><a href="ana_sayfa.php?#populer_oda_id" class="active">En Beğenilen Odalar</a></li>
                    <li><a href="ilanlar_sayfa.php">Seyahat Edin</a></li>
                </ul>
                <div>
                    <?php if (girisYapildiMi()): ?>
                        <p class="adsoyad"><?php echo "$_SESSION[$db_members_firstName] $_SESSION[$db_members_lastName]"; ?></p>
                    <?php endif; ?>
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
                <h1>Size Uygun Odaları Bulun</h1>
                <div class="search-bar">
                    <form action="ilanlar_sayfa.php" method="get">
                        <div class="lokasyon-input">
                            <label>Lokasyon</label>
                            <input type="text" name="<?php echo $db_rooms_location; ?>" placeholder="Nereye gitmek istiyorsunuz?" required>
                        </div>
                        <div>
                            <label>Giriş Tarihi</label>
                            <input type="date" name="<?php echo $db_reservations_start; ?>" required>
                        </div>
                        <div>
                            <label>Çıkış Tarihi</label>
                            <input type="date" name="<?php echo $db_reservations_end; ?>" required>
                        </div>
                        <div>
                            <label>Ziyaretçi</label>
                            <input type="number" name="<?php echo $db_reservations_guest; ?>" placeholder="Ziyaretçi Sayısı Seçiniz" min="1" required>
                        </div>
                        <button type="submit"><img src="img/search.png"></button>
                    </form>
                </div>
            </div>
        </div>
        <div class="container" id="populer_oda_id">
            <h2 class="sub-title">Popüler Odalar</h2>
            <div class="populer" id="populer_id">
                <!--div>
                    <img src="img/oda1.jpg">
                    <h3>Muğla/Bodrum</h3>
                </div>
                <div>
                    <img src="img/oda2.jpg">
                    <h3>Bursa/Nilüfer</h3>
                </div>
                <div>
                    <img src="img/oda3.jpg">
                    <h3>İzmir/Bornova</h3>
                </div>
                <div>
                    <img src="img/oda4.jpg">
                    <h3>İstanbul/Beyoğlu</h3>
                </div-->
            </div>
            <div class="cta">
                <h3>Paylaşmak Kazandırır</h3>
                <p>Fazla odalarınızı paylaşarak <br>para kazanma fırsatını yakalayın</p>
            </div>
            <h2 class="sub-title">Öne Çıkan Kullanıcı Yorumları</h2>
            <div class="onecikanyorumlar">
                <div>
                    <img src="img/önecikan1.jpg">
                    <p>Odanın huzurlu bir ortamı olmasını ve tasarımında ki sadeliği çok beğendim.</p>
                </div>
                <div>
                    <img src="img/önecikan2.jpg">
                    <p>Yolum düştüğünde kesinlikle tekrardan kalacağım bir oda olacak. Her şey çok güzeldi.</p>
                </div>
                <div>
                    <img src="img/önecikan3.jpg">
                    <p>Bir fiyat performans odası olarak değerlendirebilirim. Ek olarak oda sahibi çok misafirperverdi.</p>
                </div>
            </div>
            <a href="kayit_ol_sayfa.php" class="start-btn">Kazanmaya başlayın</a>
            <div class="hakkinda-msg">
                <h2>Site Hakkında</h2>
                <p>HomeStay bir oda kiralama sitesi projesidir.</p>
            </div>
            <div class="footer">
                <a href="https://facebook.com/"><i class="fab fa-facebook"></i></a>
                <a href="https://instagram.com/"><i class="fab fa-instagram"></i></a>
                <a href="https://youtube.com/"><i class="fab fa-youtube"></i></a>
                <a href="https://twitter.com/"><i class="fab fa-twitter"></i></a>
                <hr>
                <p>Tüm hakları saklıdır, HomeStay 2022.</p>
            </div>
        </div>
    </body>
</html>

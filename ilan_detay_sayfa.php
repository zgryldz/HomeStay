<?php
ini_set('display_errors',true);
error_reporting(E_ALL);

include 'db.php';
include 'session.php';

$result = $db->query("SELECT * FROM $db_rooms WHERE $db_rooms_id=$_GET[$db_rooms_id]");
$row = $result->fetch();
$result = null;

function ilanNo() {
    global $db_rooms_id;
    
    echo "Oda $_GET[$db_rooms_id]";
}

function ilanBasligi() {
    global $row, $db_rooms_title;
    
    echo $row[$db_rooms_title];
}

function lokasyon() {
    global $row, $db_rooms_location;
    
    echo $row[$db_rooms_location];
}

function sure() {
    global $row, $db_rooms_durationStart, $db_rooms_durationEnd;
    
    $dateBaslangic = DateTime::createFromFormat('Y-m-d', $row[$db_rooms_durationStart]);
    $dateBitis = DateTime::createFromFormat('Y-m-d', $row[$db_rooms_durationEnd]);
    
    echo $dateBaslangic->format('d.m.Y') . ' - ' . $dateBitis->format('d.m.Y');
}

function yatakBanyo() {
    global $row, $db_rooms_capacity, $db_rooms_bed, $db_rooms_bath;
    
    echo "$row[$db_rooms_capacity] kişi &nbsp; &nbsp; $row[$db_rooms_bed] yatak &nbsp; &nbsp; $row[$db_rooms_bath] banyo";
}

function aciklama() {
    global $row, $db_rooms_info;
    
    echo $row[$db_rooms_info];
}

function yildiz() {
    global $db, $db_rooms_id, $db_comments, $db_comments_roomId, $db_comments_star;
    
    $result = $db->query("SELECT $db_comments_star FROM $db_comments WHERE $db_comments_roomId=$_GET[$db_rooms_id]");
    $yildizlar = $result->fetchAll();
    $yildizSayisi = count($yildizlar);
    
    if ($yildizSayisi === 0) {
        echo str_repeat('<i class="fa-regular fa-star"></i>', 5);
        return;
    }
    
    $toplam = 0;
    foreach ($yildizlar as $row) {
        $toplam += intval($row[$db_comments_star]);
    }
    $ortalama = floor($toplam / $yildizSayisi);
    echo str_repeat('<i class="fa-solid fa-star"></i>', $ortalama);
    echo str_repeat('<i class="fa-regular fa-star"></i>', 5 - $ortalama);
}

function ilanInceleme() {
    global $db, $db_rooms_id, $db_comments, $db_comments_id, $db_comments_roomId;
    
    $result = $db->query("SELECT $db_comments_id FROM $db_comments WHERE $db_comments_roomId=$_GET[$db_rooms_id]");
    $inceleme = count($result->fetchAll());
    echo "<span>$inceleme inceleme</span>";
}

function fiyat() {
    global $row, $db_rooms_price;
    
    echo "$row[$db_rooms_price]₺ /gün";
}

function galeri() {
    global $db, $row, $db_rooms_id, $db_pictures, $db_pictures_file, $db_pictures_roomId;
    
    $result = $db->query("SELECT $db_pictures_file FROM $db_pictures WHERE $db_pictures_roomId=$row[$db_rooms_id]");
    
    $r = $result->fetch();
    echo "<div class=\"galeri-img-1\"><img src=\"img/$r[$db_pictures_file]\"></div>";
    while ($r = $result->fetch()) {
        echo "<div><img src=\"img/$r[$db_pictures_file]\"></div>";
    }
}

function konum() {
    global $row, $db_rooms_map;
    
    echo $row[$db_rooms_map];
}

function evSahibiResim() {
    global $row, $db_rooms_owner;
    
    echo $row[$db_rooms_owner] === '0' ? 'img/host.png' : '';
}

function evSahibi() {
    global $row, $db, $db_members, $db_members_id, $db_members_firstName, $db_members_lastName, $db_rooms_owner;
    
    $result = $db->query("SELECT $db_members_firstName, $db_members_lastName FROM $db_members WHERE $db_members_id=$row[$db_rooms_owner]");
    $r = $result->fetch();
    echo 'Ev sahibi ' . ($row[$db_rooms_owner] === '0' ? 'Emre' : "$r[$db_members_firstName] $r[$db_members_lastName]");
}

function olanaklar() {
    global $row, $db_rooms_amenityWifi, $db_rooms_amenityTv, $db_rooms_amenityAirConditioner, $db_rooms_amenityHotWater, $db_rooms_amenityShower, $db_rooms_amenityKitchen,
        $db_rooms_amenityFurniture;
    
    $arr = [$db_rooms_amenityWifi, $db_rooms_amenityTv, $db_rooms_amenityAirConditioner, $db_rooms_amenityHotWater, $db_rooms_amenityShower, $db_rooms_amenityKitchen,
        $db_rooms_amenityFurniture];
    foreach ($arr as $v) {

        $olanak = intval($row[$v]);

		$olanaklar[] = $olanak;

    }
	
	
    
    if (!isset($olanaklar)) {
        return;
    }
    if (count($olanaklar) === 0) {
        return;
    }
    
    $iconArr = [$db_rooms_amenityWifi => 'wifi', $db_rooms_amenityTv => 'tv', $db_rooms_amenityAirConditioner => 'snowflake', $db_rooms_amenityHotWater => 'droplet',
        $db_rooms_amenityShower => 'shower', $db_rooms_amenityKitchen => 'kitchen-set', $db_rooms_amenityFurniture => 'couch'];
    $nameArr = [$db_rooms_amenityWifi => 'Wifi', $db_rooms_amenityTv => 'TV', $db_rooms_amenityAirConditioner => 'Klima', $db_rooms_amenityHotWater => 'Sıcak Su',
        $db_rooms_amenityShower => 'Duş', $db_rooms_amenityKitchen => 'Mutfak', $db_rooms_amenityFurniture => 'Mobilya'];
    echo '<hr class="line">';
    echo '<div class="olanaklar">';
    echo 'Bu odanın size sunduğu olanaklar';
    echo '<ul class="ayrıntılar-liste">';
	
    for ($i = 0, $c = count($olanaklar); $i < $c; $i++) {
        $v = $arr[$i];
		if ($olanaklar[$i] === 1){
			echo
				"<li>
					<i class=\"fa-solid fa-$iconArr[$v]\"></i>
					$nameArr[$v]
				</li>";
		}

    }
    echo '</ul>';
    echo '</div>';
}

function yorumlar() {
    global $db, $db_members, $db_members_id, $db_members_firstName, $db_members_lastName, $db_rooms_id,
        $db_comments, $db_comments_id, $db_comments_roomId, $db_comments_owner, $db_comments_comment, $db_comments_date, $db_comments_star;
    
    $result = $db->query("SELECT * FROM $db_comments WHERE $db_comments_roomId=$_GET[$db_rooms_id]");
    while ($row = $result->fetch()) {
        $r = $db->query("SELECT $db_members_firstName, $db_members_lastName FROM $db_members WHERE $db_members_id=$row[$db_comments_owner]")->fetch();
        $doluYildiz = intval($row[$db_comments_star]);
        $tarih = DateTime::createFromFormat('Y-m-d', $row[$db_comments_date])->format('d.m.Y');
        
        echo "<div class=\"comment\"><b>$r[$db_members_firstName] $r[$db_members_lastName]</b>: $row[$db_comments_comment] <b>($tarih)</b> &nbsp;";
        echo str_repeat('<i class="fa-solid fa-star"></i>', $doluYildiz);
        echo str_repeat('<i class="fa-regular fa-star"></i>', 5 - $doluYildiz);
        
        if (girisYapildiMi() && $row[$db_comments_owner] === $_SESSION[$db_members_id]) {
            echo
                "<form action=\"ilan_detay_sayfa.php?$db_rooms_id=$_GET[$db_rooms_id]#yorumlar\" method=\"post\" class=\"deletecomment-form\">
                    <input type=\"hidden\" name=\"$db_comments_id\" value=\"$row[$db_comments_id]\">
                    <input type=\"hidden\" name=\"islem\" value=\"yorumsil\">
                    <input type=\"submit\" value=\"Yorumu Sil\">
                </form>";
        }
        
        echo "</div>";
    }
}

function rezervasyonlar() {
    global $db, $db_rooms_id, $db_reservations, $db_reservations_roomId, $db_reservations_start, $db_reservations_end, $db_members_id, $db_reservations_owner, $db_reservations_id;
	
    
    $result = $db->query("SELECT * FROM $db_reservations WHERE $db_reservations_roomId=$_GET[$db_rooms_id]");
    $allRows = $result->fetchAll();
    if (count($allRows) !== 0) {
        echo '<div>Daha önceden yapılmış rezervasyonlar</div>';
    }
    for ($i = 0, $c = count($allRows); $i < $c; $i++) {
        $dateGiris = DateTime::createFromFormat('Y-m-d', $allRows[$i][$db_reservations_start]);
        $dateCikis = DateTime::createFromFormat('Y-m-d', $allRows[$i][$db_reservations_end]);
		if (girisYapildiMi() && $allRows[$i][$db_reservations_owner] === $_SESSION[$db_members_id]){
			//echo '<span onclick="' . rezervasyonIptal() . '" style="background-color:#00AA00;">' . $dateGiris->format('d.m.Y') . ' - ' . $dateCikis->format('d.m.Y') . ' (Sizin Rezervasyonunuz)</span>';
			
			
			//echo '<span onclick="rezervasyon_sil_sayfa.php" style="background-color:#00AA00;">' . $dateGiris->format('d.m.Y') . ' - ' . $dateCikis->format('d.m.Y') . ' (Sizin Rezervasyonunuz)</span>';
	
			// $_GET[$db_reservations_id]
			
		echo '<a href="rezervasyon_sil_sayfa.php?' . $db_rooms_id . '=' . $_GET[$db_rooms_id] . '&' . 'rez_id' . '=' . $allRows[$i][$db_reservations_id] . '" class="button1" style="background-color:#00AA00; padding:8px 12px; border-radius:0px; display:inline-block; color:#fff; font-size:14px; margin-left:20px; margin-right:20px;">' . $dateGiris->format('d.m.Y') . ' - ' . $dateCikis->format('d.m.Y') . ' (Sizin Rezervasyonunuz, Silmek İçin Tıklayın)</a>';
			
			
			//echo '<button style="background-color:#00AA00;" type="submit" name="rezervasyon" value="iptal">' . $dateGiris->format('d.m.Y') . ' - ' . $dateCikis->format('d.m.Y') . ' (Sizin Rezervasyonunuz) (İptal İçin Tıklayın)</button>';
			
		}else{
			echo '<span>' . $dateGiris->format('d.m.Y') . ' - ' . $dateCikis->format('d.m.Y') . '</span>';
		}
        
    }
	// -> rezervasyonu yapan $db_reservations_owner
	// -> uygulamada oturumu açan $db_members_id
	
}

function konutTipi() {
    global $row, $db_rooms_housingType;
    
    echo "Konut Tipi: $row[$db_rooms_housingType]";
}

function yorumYap($ilanId, $ekleyen, $yorum, $tarih, $yildiz) {
    global $db, $db_rooms_id, $db_comments, $db_comments_roomId, $db_comments_owner, $db_comments_comment;
    
    $modifiedYorum = htmlspecialchars(trim(str_replace(["\r\n", "\n", "\r"], ' ', $yorum)), ENT_QUOTES);
    
    $query = $db->prepare("INSERT INTO $db_comments VALUES (NULL, ?, ?, ?, ?, ?)");
    $query->execute([$ilanId, $ekleyen, $modifiedYorum, $tarih, $yildiz]);
}

function yorumSil($yorumId) {
    global $db, $db_comments, $db_comments_id;
    
    $modifiedYorumId = trim($yorumId);
    $db->query("DELETE FROM $db_comments WHERE $db_comments_id=$yorumId");
}

function musaitlikDurumu($giris, $cikis, $ziyaretciSayisi) {
    global $db, $row, $db_rooms_id, $db_rooms_capacity, $db_rooms_durationStart, $db_rooms_durationEnd,
        $db_reservations, $db_reservations_roomId, $db_reservations_start, $db_reservations_end;
    
    $dateGiris = DateTime::createFromFormat('Y-m-d', $giris);
    $dateCikis = DateTime::createFromFormat('Y-m-d', $cikis);
    $dateBaslangic = DateTime::createFromFormat('Y-m-d', $row[$db_rooms_durationStart]);
    $dateBitis = DateTime::createFromFormat('Y-m-d', $row[$db_rooms_durationEnd]);
    
    if ($dateGiris->diff($dateCikis)->invert) {
        return 'Giriş tarihi çıkış tarihinin ilerisinde olamaz.';
    }
    if ($dateBaslangic->diff($dateGiris)->invert) {
        return 'Giriş tarihi ilan tarihinin gerisinde olamaz.';
    }
    if ($dateCikis->diff($dateBitis)->invert) {
        return 'Çıkış tarihi ilan tarihinin ilerisinde olamaz.';
    }
    if (intval($ziyaretciSayisi) > intval($row[$db_rooms_capacity])) {
        return 'Ziyaretçi sayısı ilandaki misafir sayısından büyük olamaz.';
    }
    
    $result = $db->query("SELECT $db_reservations_start, $db_reservations_end FROM $db_reservations WHERE $db_reservations_roomId=$row[$db_rooms_id]");
    if (!$result) {
        return 'Rezervasyon yapılamadı.';
    }
    while ($rezervasyon = $result->fetch()) {
        $rDateGiris = DateTime::createFromFormat('Y-m-d', $rezervasyon[$db_reservations_start]);
        $rDateCikis = DateTime::createFromFormat('Y-m-d', $rezervasyon[$db_reservations_end]);
        
        $girisTarihiRezervasyonlaKesistiMi = $dateGiris->diff($rDateGiris)->invert !== $dateGiris->diff($rDateCikis)->invert;
        $cikisTarihiRezervasyonlaKesistiMi = $dateCikis->diff($rDateGiris)->invert !== $dateCikis->diff($rDateCikis)->invert;
        if ($girisTarihiRezervasyonlaKesistiMi || $cikisTarihiRezervasyonlaKesistiMi) {
            return 'Belirttiğiniz tarih başka bir rezervasyon tarihiyle kesişiyor.';
        }
        
        $rezervasyonTarihiGirisinVeCikisinArasindaMi = $dateGiris->diff($rDateGiris)->invert !== $dateCikis->diff($rDateGiris)->invert;
        if ($rezervasyonTarihiGirisinVeCikisinArasindaMi) {
            return 'Belirttiğiniz tarih başka bir rezervasyon tarihiyle kesişiyor.';
        }
    }
    
    return $dateGiris->format('d.m.Y') . ' - ' . $dateCikis->format('d.m.Y') . ' tarihleri arasında ' . $ziyaretciSayisi . ' ziyaretçi için oda müsait. ';//en sonda boşluk var
}

function rezervasyonYap($giris, $cikis, $ziyaretciSayisi) {
    global $db, $row, $db_members_id, $db_rooms_id, $db_rooms_capacity, $db_rooms_durationStart, $db_rooms_durationEnd,
        $db_reservations, $db_reservations_roomId, $db_reservations_start, $db_reservations_end;
    
    $durum = musaitlikDurumu($giris, $cikis, $ziyaretciSayisi);
    if ($durum === rtrim($durum)) {
        return $durum;
    }
    
    $query = $db->prepare("INSERT INTO $db_reservations VALUES (NULL, ?, ?, ?, ?, ?)");
    $result = $query->execute([$row[$db_rooms_id], $_SESSION[$db_members_id], $ziyaretciSayisi, $giris, $cikis]);
    if (!$result) {
        return 'Rezervasyon yapılamadı.';
    }
    $dateGiris = DateTime::createFromFormat('Y-m-d', $giris);
    $dateCikis = DateTime::createFromFormat('Y-m-d', $cikis);
    return $dateGiris->format('d.m.Y') . ' - ' . $dateCikis->format('d.m.Y') . ' tarihleri arasında ' . $ziyaretciSayisi . ' ziyaretçi için rezervasyon yapıldı.';
}

if ($_POST) {
    $islem = $_POST['islem'];
    if ($islem === 'yorumyap') {
        yorumYap($_GET[$db_rooms_id], $_SESSION[$db_members_id], $_POST[$db_comments_comment], date('Y-m-d'), $_POST[$db_comments_star]);
    } else if ($islem === 'yorumsil') {
        yorumSil($_POST[$db_comments_id]);
    } else if ($islem === 'musaitlik') {
        $message = musaitlikDurumu($_POST[$db_rooms_durationStart], $_POST[$db_rooms_durationEnd], $_POST[$db_rooms_capacity]);
    } else if ($islem === 'rezervasyon') {
        $message = rezervasyonYap($_POST[$db_rooms_durationStart], $_POST[$db_rooms_durationEnd], $_POST[$db_rooms_capacity]);
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>İlan Detayları</title>
        <link rel="icon" href="img/favicon.ico">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
        <script>
            function yildizSec(n) {
                const elm = document.querySelector('.comment-yildiz').lastElementChild;
                const arr = [...document.querySelector('.comment-form').getElementsByTagName('i')];
                
                if (n == elm.value) n = 0;
                
                for (var i = 0; i < n; i++)
                    arr[i].className = 'fa-solid fa-star';
                for (var i = n; i < arr.length; i++)
                    arr[i].className = 'fa-regular fa-star';
                elm.value = n;
            }
			
			
        </script>
    </head>
    <body>
        <nav class="navbar-white">
            <a href="ana_sayfa.php">
                <img src="img/logo-red.png" class="logo">
            </a>
            <ul class="nav-links">
                <li><a href="ana_sayfa.php?#populer_oda_id">En Beğenilen Odalar</a></li>
                <li><a href="ilanlar_sayfa.php">Seyahat Edin</a></li>
            </ul>
            <div>
                <?php if (girisYapildiMi()): ?>
                    <p class="adsoyad"><?php echo "$_SESSION[$db_members_firstName] $_SESSION[$db_members_lastName]"; ?></p>
                <?php endif; ?>
                <?php if (girisYapildiMi() && $_SESSION[$db_members_id] === $row[$db_rooms_owner]): ?>
                    <a href="ilani_sil_sayfa.php?<?php echo "$db_rooms_id=$_GET[$db_rooms_id]"; ?>" class="ilanisil-btn">İlanı Sil</a>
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
        <div class="oda-detaylari">
            <div class="oda-baslik">
                <h1><?php ilanNo(); ?></h1>
                <div class="row">
                    <div>
                        <?php yildiz(); ?>
                        <?php ilanInceleme(); ?>
                    </div>
                    <div>
                        <p>Lokasyon: <?php lokasyon(); ?>, &nbsp; &nbsp; <i class="fa-solid fa-calendar-days"></i> <?php sure(); ?> &nbsp; <?php konutTipi(); ?></p>
                    </div>
                </div>
            </div>
            <div class="galeri">
                <?php galeri(); ?>
            </div>
            <div class="ek-detaylar">
                <h2><?php ilanBasligi(); ?></h2>
                <p><?php yatakBanyo(); ?></p>
                <h4><?php fiyat(); ?></h4>
            </div>
            <hr class="line">
            <?php if (isset($message)): ?>
                <div class="sonuc" id="sonuc"><?php echo $message; ?></div>
            <?php endif; ?>
            <form class="arama-form" action="ilan_detay_sayfa.php?<?php echo "$db_rooms_id=$_GET[$db_rooms_id]"; ?>#sonuc" method="post">
                <div>
                    <label>Giriş Tarihi</label>
                    <input type="date" name="<?php echo $db_rooms_durationStart; ?>" value="<?php echo isset($message) ? $_POST[$db_rooms_durationStart] : '' ; ?>"
                        min="<?php echo $row[$db_rooms_durationStart]; ?>" max="<?php echo $row[$db_rooms_durationEnd]; ?>" required>
                </div>
                <div>
                    <label>Çıkış Tarihi</label>
                    <input type="date" name="<?php echo $db_rooms_durationEnd; ?>" value="<?php echo isset($message) ? $_POST[$db_rooms_durationEnd] : '' ; ?>"
                        min="<?php echo $row[$db_rooms_durationStart]; ?>" max="<?php echo $row[$db_rooms_durationEnd]; ?>" required>
                </div>
                <div class="ziyaretci-alani">
                    <label>Ziyaretçi</label>
                    <input type="number" name="<?php echo $db_rooms_capacity; ?>" value="<?php echo isset($message) ? $_POST[$db_rooms_capacity] : '' ; ?>"
                        placeholder="Ziyaretçi Sayısı Seçiniz" min="1" required>
                </div>
                <span>
                    <button type="submit" name="islem" value="musaitlik">Müsaitlik Durumunu Öğren</button>
                    <button type="submit" name="islem" value="rezervasyon">Rezervasyon Yap</button>
                </span>
            </form>
            <div class="rezervasyonlar">
                <?php rezervasyonlar(); ?>
            </div>
            <?php olanaklar(); ?>
            <hr class="line">
            <p class="oda-bilgi"><?php aciklama(); ?></p>
            <hr class="line">
            <div class="konum">
                <h3>Haritadaki Konumu</h3>
                <iframe src="<?php konum(); ?>" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <b><?php lokasyon(); ?></b>
                <p>Kendi eviniz gibi..</p>
            </div>
            <hr class="line">
            <div class="evsahibi">
                <img src="<?php evSahibiResim(); ?>">
                <div>
                    <h2><?php echo evSahibi(); ?></h2>
                    <!--p>
                        <span>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="far fa-star"></i>
                        </span>&nbsp; &nbsp; 230 inceleme &nbsp; &nbsp; Geri dönüş oranı 100% &nbsp; &nbsp; Ortalama cevap süresi: 60dk
                    </p-->
                </div>
            </div>
            <hr class="line">
            <div id="yorumlar">
            <?php yorumlar(); ?>
            </div>
            <?php if (girisYapildiMi()): ?>
            <form action="ilan_detay_sayfa.php?<?php echo "$db_rooms_id=$_GET[$db_rooms_id]"; ?>#yorumlar" method="post" class="comment-form">
                <div class="comment-yildiz">
                    <div class="yildizlar">
                        <i class="fa-regular fa-star" onclick="yildizSec(1)"></i>
                        <i class="fa-regular fa-star" onclick="yildizSec(2)"></i>
                        <i class="fa-regular fa-star" onclick="yildizSec(3)"></i>
                        <i class="fa-regular fa-star" onclick="yildizSec(4)"></i>
                        <i class="fa-regular fa-star" onclick="yildizSec(5)"></i>
                    </div>
                    <input type="number" name="<?php echo $db_comments_star; ?>" value="0" min="1" max="5" tabindex="-1" required>
                </div>
                <textarea name="yorum" required></textarea>
                <input type="hidden" name="islem" value="yorumyap">
                <input type="submit" value="Yorum Yap">
            </form>
            <?php endif; ?>
        </div>
        <div class="container">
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

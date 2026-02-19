<?php
ini_set('display_errors',true);
error_reporting(E_ALL);

include 'db.php';
include 'session.php';

if (!girisYapildiMi()) {
    header('Location:giris_yap_sayfa.php');
}

function ilanEkle($ekleyen, $lokasyon, $kisi, $yatak, $banyo, $fiyat, $aciklama, $baslik, $sureBaslangic, $sureBitis, $olanakWifi, $olanakTv, $olanakKlima, $olanakSicakSu, $olanakDus,
        $olanakMutfak, $olanakMobilya, $konutTipi, $konum, $dosya) {
    global $db, $db_rooms, $db_rooms_id, $db_pictures;
    
    $dateBaslangic = DateTime::createFromFormat('Y-m-d', $sureBaslangic);
    $dateBitis = DateTime::createFromFormat('Y-m-d', $sureBitis);
    if ($dateBaslangic->diff($dateBitis)->invert) {
        return 'Başlangıç tarihi bitiş tarihinin ilerisinde olamaz.';
    }
    
    $modifiedLokasyon = htmlspecialchars(trim($lokasyon), ENT_QUOTES);
    $modifiedAciklama = htmlspecialchars(trim(str_replace(["\r\n", "\n", "\r"], ' ', $aciklama)), ENT_QUOTES);
    $modifiedBaslik = htmlspecialchars(trim($baslik), ENT_QUOTES);
    $modifiedKonum = htmlspecialchars(trim($konum), ENT_QUOTES);
    
    $query = $db->prepare("INSERT INTO $db_rooms VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $result = $query->execute([$ekleyen, $modifiedLokasyon, $kisi, $yatak, $banyo, $fiyat, $modifiedAciklama, $modifiedBaslik, $sureBaslangic, $sureBitis, $olanakWifi, $olanakTv,
        $olanakKlima, $olanakSicakSu, $olanakDus, $olanakMutfak, $olanakMobilya, $konutTipi, $modifiedKonum]);
    if (!$result) {
        return 'İlan eklenemedi.';
    }
    
    $ilanId = $db->query("SELECT $db_rooms_id FROM $db_rooms ORDER BY $db_rooms_id DESC LIMIT 1")->fetch()[$db_rooms_id];
    for ($i = 0, $c = count($dosya['name']); $i < $c; $i++) {
        $fileFullName = $dosya['name'][$i];
        $arr = explode('.', $fileFullName);
        $fileExtension = end($arr);
        $fileFullRename = 'ilan' . $ilanId . '_' . ($i + 1) . '.' . $fileExtension;
        
        $query = $db->prepare("INSERT INTO $db_pictures VALUES (NULL, ?, ?)");
        $result = $query->execute([$ilanId, $fileFullRename]);
        if (!$result) {
            return 'İlan eklenemedi.';
        }
        $uploaded = move_uploaded_file($dosya['tmp_name'][$i], "img/$fileFullRename");
    }
    
    return 'İlan eklendi.';
}

if ($_POST) {
    $message = ilanEkle($_SESSION[$db_members_id], $_POST[$db_rooms_location], $_POST[$db_rooms_capacity], $_POST[$db_rooms_bed], $_POST[$db_rooms_bath], $_POST[$db_rooms_price],
        $_POST[$db_rooms_info], $_POST[$db_rooms_title], $_POST[$db_rooms_durationStart], $_POST[$db_rooms_durationEnd], isset($_POST[$db_rooms_amenityWifi]) ? 1 : 0,
        isset($_POST[$db_rooms_amenityTv]) ? 1 : 0, isset($_POST[$db_rooms_amenityAirConditioner]) ? 1 : 0, isset($_POST[$db_rooms_amenityHotWater]) ? 1 : 0,
        isset($_POST[$db_rooms_amenityShower]) ? 1 : 0, isset($_POST[$db_rooms_amenityKitchen]) ? 1 : 0, isset($_POST[$db_rooms_amenityFurniture]) ? 1 : 0, $_POST[$db_rooms_housingType],
        $_POST[$db_rooms_map], $_FILES[$db_pictures_file]);
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>İlan Ekle</title>
        <link rel="icon" href="img/favicon.ico">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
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
                <?php if (girisYapildiMi()): ?>
                    <a href="cikis_yap_sayfa.php" class="cikis-btn">Çıkış Yap</a>
                <?php endif; ?>
            </div>
            <font-awesome-icon icon="fa-solid fa-user-secret" />
        </nav>
        <form action="ilan_ekle_sayfa.php" method="post" enctype="multipart/form-data" class="ilanekle-form">
            <input type="hidden" name="MAX_FILE_SIZE" value="5000000">
            <?php if (isset($message)): ?>
                <div class="sonuc"><?php echo $message; ?></div>
            <?php endif; ?>
            <div class="ilanflex">
                <div>
                    Lokasyon <input type="text" name="<?php echo $db_rooms_location; ?>" required>
                    Kaç Kişilik <input type="number" name="<?php echo $db_rooms_capacity; ?>" min="1" required>
                    Yatak Sayısı <input type="number" name="<?php echo $db_rooms_bed; ?>" min="1" required>
                    Banyo Sayısı <input type="number" name="<?php echo $db_rooms_bath; ?>" min="1" required>
                    Fiyat <input type="number" name="<?php echo $db_rooms_price; ?>" min="0" required>
                </div>
                <div>
                    Konum (Google Maps linki) <input type="text" name="<?php echo $db_rooms_map; ?>" required>
                    İlan Başlığı <input type="text" name="<?php echo $db_rooms_title; ?>" required>
                    Oda Hakkında Açıklama <textarea name="<?php echo $db_rooms_info; ?>" required></textarea>
                    Başlangıç Tarihi <input type="date" name="<?php echo $db_rooms_durationStart; ?>" min="<?php echo date('Y-m-d'); ?>" max="2023-01-01" required>
                    Bitiş Tarihi <input type="date" name="<?php echo $db_rooms_durationEnd; ?>" min="<?php echo date('Y-m-d'); ?>" max="2023-01-01" required>
                    <input type="file" name="<?php echo $db_pictures_file; ?>[]" accept="image/*" multiple required>
                </div>
                <div>
                    <label><i class="fa-solid fa-wifi"></i> Wifi - <input type="checkbox" name="<?php echo $db_rooms_amenityWifi; ?>"></label>
                    <label><i class="fa-solid fa-tv"></i> TV - <input type="checkbox" name="<?php echo $db_rooms_amenityTv; ?>"></label>
                    <label><i class="fa-solid fa-snowflake"></i> Klima - <input type="checkbox" name="<?php echo $db_rooms_amenityAirConditioner; ?>"></label>
                    <label><i class="fa-solid fa-droplet"></i> Sıcak Su - <input type="checkbox" name="<?php echo $db_rooms_amenityHotWater; ?>"></label>
                    <label><i class="fa-solid fa-shower"></i> Duş - <input type="checkbox" name="<?php echo $db_rooms_amenityShower; ?>"></label>
                    <label><i class="fa-solid fa-kitchen-set"></i> Mutfak - <input type="checkbox" name="<?php echo $db_rooms_amenityKitchen; ?>"></label>
                    <label><i class="fa-solid fa-couch"></i> Mobilya - <input type="checkbox" name="<?php echo $db_rooms_amenityFurniture; ?>"></label>
                    <select name="<?php echo $db_rooms_housingType; ?>" required>
                        <option value="">--Konut Tipi--</option>
                        <option value="<?php echo $db_rooms_housingApartment; ?>">Daire</option>
                        <option value="<?php echo $db_rooms_housingResidence; ?>">Rezidans</option>
                        <option value="<?php echo $db_rooms_housingDetachedHouse; ?>">Müstakil Ev</option>
                        <option value="<?php echo $db_rooms_housingVilla; ?>">Villa</option>
                        <option value="<?php echo $db_rooms_housingMansion; ?>">Konak</option>
                    </select>
                </div>
            </div>
            <input type="submit" value="İlan Ekle">
        </form>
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

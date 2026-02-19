<?php
ini_set('display_errors',true);
error_reporting(E_ALL);

include 'db.php';
include 'session.php';

function kayitOl($ad, $soyad, $eposta, $sifre) {
    global $db, $db_members, $db_members_id, $db_members_firstName, $db_members_lastName, $db_members_mail, $db_members_password;
    
    $modifiedAd = htmlspecialchars(trim($ad), ENT_QUOTES);
    $modifiedSoyad = htmlspecialchars(trim($soyad), ENT_QUOTES);
    $modifiedEposta = trim($eposta);
    
    $query = $db->prepare("SELECT COUNT(*) FROM $db_members WHERE $db_members_mail=?");
    $result = $query->execute([$modifiedEposta]);
    if (!$result) {
        return 'Kayıt olunamadı.';
    }
    if (intval($query->fetch()['COUNT(*)']) !== 0) {
        return 'Bu e-posta daha önce kullanılmış.';
    }
    
    $query = $db->prepare("INSERT INTO $db_members VALUES (NULL, ?, ?, ?, ?)");
    $result = $query->execute([$modifiedAd, $modifiedSoyad, $modifiedEposta, $sifre]);
    if (!$result) {
        return 'Kayıt olunamadı.';
    }
    
    $result = $db->query("SELECT $db_members_id FROM $db_members ORDER BY $db_members_id DESC LIMIT 1");
    if (!$result) {
        return 'Kayıt olunamadı.';
    }
    $row = $result->fetch();
    $_SESSION[$db_members_id] = $row[$db_members_id];
    $_SESSION[$db_members_firstName] = $modifiedAd;
    $_SESSION[$db_members_lastName] = $modifiedSoyad;
    $_SESSION[$db_members_mail] = $modifiedEposta;
    $_SESSION[$db_members_password] = $sifre;
    return 'Kayıt olundu.';
}

if ($_POST) {
    $message = kayitOl($_POST[$db_members_firstName], $_POST[$db_members_lastName], $_POST[$db_members_mail], $_POST[$db_members_password]);
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Kayıt Ol</title>
        <link rel="icon" href="img/favicon.ico">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    </head>
    <body>
        <div class="header">
            <nav>
                <a href="ana_sayfa.php"><img src="img/logo.png" class="logo"></a>
                <ul class="nav-links">
                    <li><a href="ana_sayfa.php">En Beğenilen Odalar</a></li>
                    <li><a href="ilanlar_sayfa.php">Seyahat Edin</a></li>
                </ul>
                <?php if (girisYapildiMi()): ?>
                    <p class="adsoyad"><?php echo "$_SESSION[$db_members_firstName] $_SESSION[$db_members_lastName]"; ?></p>
                <?php endif; ?>
                <?php if (!girisYapildiMi()): ?>
                    <a href="giris_yap_sayfa.php" class="giris-btn">Giriş Yap</a>
                <?php endif; ?>
                <font-awesome-icon icon="fa-solid fa-user-secret" />
            </nav>
            <form action="kayit_ol_sayfa.php" method="post" class="kayit-form">
                <?php if (isset($message)): ?>
                    <div class="sonuc"><?php echo $message; ?></div>
                <?php endif; ?>
                Ad <input type="text" name="<?php echo $db_members_firstName; ?>" required>
                Soyad <input type="text" name="<?php echo $db_members_lastName; ?>" required>
                E-Posta <input type="email" name="<?php echo $db_members_mail; ?>" required>
                Şifre <input type="password" name="<?php echo $db_members_password; ?>" required>
                <input type="submit" value="Kayıt Ol">
            </form>
        </div>
    </body>
</html>

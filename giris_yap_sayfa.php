<?php
ini_set('display_errors',true);
error_reporting(E_ALL);

include 'db.php';
include 'session.php';

function girisYap($eposta, $sifre) {
    global $db, $db_members, $db_members_id, $db_members_firstName, $db_members_lastName, $db_members_mail, $db_members_password;
    
    $modifiedEposta = trim($eposta);
    
    $query = $db->prepare("SELECT * FROM $db_members WHERE $db_members_mail=? AND $db_members_password=?");
    $result = $query->execute([$modifiedEposta, $sifre]);
    
    if (!$result) {
        return 'Giriş yapılamadı.';
    }
    
    $row = $query->fetch();
    if (!$row) {
        return 'Giriş yapılamadı.';
    }
    $_SESSION[$db_members_id] = $row[$db_members_id];
    $_SESSION[$db_members_firstName] = $row[$db_members_firstName];
    $_SESSION[$db_members_lastName] = $row[$db_members_lastName];
    $_SESSION[$db_members_mail] = $row[$db_members_mail];
    $_SESSION[$db_members_password] = $row[$db_members_password];
    return 'Giriş yapıldı.';
}

if ($_POST) {
    $message = girisYap($_POST[$db_members_mail], $_POST[$db_members_password]);
}
?>
<!DOCTYPE html>
<html lang="tr">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Giriş Yap</title>
        <link rel="icon" href="img/favicon.ico">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    </head>
    <body>
        <div class="header">
            <nav>
                <a href="ana_sayfa.php">
                    <img src="img/logo.png" class="logo">
                </a>
                <ul class="nav-links">
                    <li><a href="ana_sayfa.php">En Beğenilen Odalar</a></li>
                    <li><a href="ilanlar_sayfa.php">Seyahat Edin</a></li>
                </ul>
                <?php if (girisYapildiMi()): ?>
                    <p class="adsoyad"><?php echo "$_SESSION[$db_members_firstName] $_SESSION[$db_members_lastName]"; ?></p>
                <?php endif; ?>
                <?php if (!girisYapildiMi()): ?>
                    <a href="kayit_ol_sayfa.php" class="kayit-btn">Kayıt Ol</a>
                <?php endif; ?>
                <font-awesome-icon icon="fa-solid fa-user-secret" />
            </nav>
            <form action="giris_yap_sayfa.php" method="post" class="giris-form">
                <?php if (isset($message)): ?>
                    <div class="sonuc"><?php echo $message; ?></div>
                <?php endif; ?>
                E-Posta <input type="email" name="<?php echo $db_members_mail; ?>" required>
                Şifre <input type="password" name="<?php echo $db_members_password; ?>" required>
                <input type="submit" value="Giriş Yap">
            </form>
        </div>
    </body>
</html>

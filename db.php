<?php
$db_members = 'kullanicilar';
$db_members_id = 'id';
$db_members_firstName = 'ad';
$db_members_lastName = 'soyad';
$db_members_mail = 'eposta';
$db_members_password = 'sifre';

$db_rooms = 'ilanlar';
$db_rooms_id = 'id';
$db_rooms_owner = 'ekleyen';
$db_rooms_location = 'lokasyon';
$db_rooms_capacity = 'kisi';
$db_rooms_bed = 'yatak';
$db_rooms_bath = 'banyo';
$db_rooms_price = 'fiyat';
$db_rooms_info = 'aciklama';
$db_rooms_title = 'baslik';
$db_rooms_durationStart = 'sure_baslangic';
$db_rooms_durationEnd = 'sure_bitis';
$db_rooms_amenityWifi = 'olanak_wifi';
$db_rooms_amenityTv = 'olanak_tv';
$db_rooms_amenityAirConditioner = 'olanak_klima';
$db_rooms_amenityHotWater = 'olanak_sicak_su';
$db_rooms_amenityShower = 'olanak_dus';
$db_rooms_amenityKitchen = 'olanak_mutfak';
$db_rooms_amenityFurniture = 'olanak_mobilya';
$db_rooms_housingType = 'konut_tipi';
$db_rooms_housingApartment = 'Daire';//veritabanında olmayacak
$db_rooms_housingResidence = 'Rezidans';//veritabanında olmayacak
$db_rooms_housingDetachedHouse = 'Müstakil Ev';//veritabanında olmayacak
$db_rooms_housingVilla = 'Villa';//veritabanında olmayacak
$db_rooms_housingMansion = 'Konak';//veritabanında olmayacak
$db_rooms_map = 'konum';

$db_pictures = 'fotograflar';
$db_pictures_id = 'id';
$db_pictures_roomId = 'ilan_id';
$db_pictures_file = 'dosya';

$db_comments = 'yorumlar';
$db_comments_id = 'id';
$db_comments_roomId = 'ilan_id';
$db_comments_owner = 'ekleyen';
$db_comments_comment = 'yorum';
$db_comments_date = 'tarih';
$db_comments_star = 'yildiz';

$db_reservations = 'rezervasyonlar';
$db_reservations_id = 'id';
$db_reservations_roomId = 'ilan_id';
$db_reservations_owner = 'ekleyen';
$db_reservations_guest = 'misafir';
$db_reservations_start = 'giris';
$db_reservations_end = 'cikis';

$db = new PDO('mysql:host=localhost;dbname=bitirmeproje', 'root', 'root');
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

register_shutdown_function(function() {
    global $db;
    $db = null;
});

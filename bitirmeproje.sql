-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Anamakine: localhost:3306
-- Üretim Zamanı: 21 Ağu 2022, 16:34:30
-- Sunucu sürümü: 5.7.24
-- PHP Sürümü: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `bitirmeproje`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `fotograflar`
--

CREATE TABLE `fotograflar` (
  `id` int(11) NOT NULL,
  `ilan_id` int(11) NOT NULL,
  `dosya` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Tablo döküm verisi `fotograflar`
--

INSERT INTO `fotograflar` (`id`, `ilan_id`, `dosya`) VALUES
(1, 1, 'ilan1_1.png'),
(2, 1, 'ilan1_2.png'),
(3, 1, 'ilan1_3.png'),
(4, 1, 'ilan1_4.png'),
(5, 1, 'ilan1_5.png'),
(6, 2, 'ilan2_1.webp'),
(7, 2, 'ilan2_2.webp'),
(8, 2, 'ilan2_3.webp'),
(9, 2, 'ilan2_4.webp'),
(10, 2, 'ilan2_5.webp'),
(11, 3, 'ilan3_1.webp'),
(12, 3, 'ilan3_2.webp'),
(13, 3, 'ilan3_3.webp'),
(14, 3, 'ilan3_4.webp'),
(15, 3, 'ilan3_5.webp'),
(16, 4, 'ilan4_1.webp'),
(17, 4, 'ilan4_2.webp'),
(18, 4, 'ilan4_3.webp'),
(19, 4, 'ilan4_4.webp'),
(20, 4, 'ilan4_5.webp'),
(21, 5, 'ilan5_1.jpg'),
(22, 5, 'ilan5_2.jpg'),
(23, 5, 'ilan5_3.jpg'),
(24, 5, 'ilan5_4.jpg'),
(25, 5, 'ilan5_5.jpg'),
(26, 6, 'ilan6_1.webp'),
(27, 6, 'ilan6_2.webp'),
(28, 6, 'ilan6_3.webp'),
(29, 6, 'ilan6_4.webp'),
(30, 6, 'ilan6_5.webp'),
(41, 9, 'ilan9_1.jpg'),
(42, 9, 'ilan9_2.jpg'),
(43, 9, 'ilan9_3.webp'),
(44, 9, 'ilan9_4.webp'),
(45, 9, 'ilan9_5.webp'),
(47, 11, 'ilan11_1.webp'),
(48, 11, 'ilan11_2.webp'),
(49, 11, 'ilan11_3.webp'),
(50, 11, 'ilan11_4.webp'),
(51, 11, 'ilan11_5.webp');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ilanlar`
--

CREATE TABLE `ilanlar` (
  `id` int(11) NOT NULL,
  `ekleyen` int(11) NOT NULL,
  `lokasyon` varchar(256) NOT NULL,
  `kisi` int(11) NOT NULL,
  `yatak` int(11) NOT NULL,
  `banyo` int(11) NOT NULL,
  `fiyat` int(11) NOT NULL,
  `aciklama` varchar(1024) NOT NULL,
  `baslik` varchar(256) NOT NULL,
  `sure_baslangic` varchar(256) NOT NULL,
  `sure_bitis` varchar(256) NOT NULL,
  `olanak_wifi` tinyint(1) NOT NULL,
  `olanak_tv` tinyint(1) NOT NULL,
  `olanak_klima` tinyint(1) NOT NULL,
  `olanak_sicak_su` tinyint(1) NOT NULL,
  `olanak_dus` tinyint(1) NOT NULL,
  `olanak_mutfak` tinyint(1) NOT NULL,
  `olanak_mobilya` tinyint(1) NOT NULL,
  `konut_tipi` varchar(256) NOT NULL,
  `konum` varchar(1024) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Tablo döküm verisi `ilanlar`
--

INSERT INTO `ilanlar` (`id`, `ekleyen`, `lokasyon`, `kisi`, `yatak`, `banyo`, `fiyat`, `aciklama`, `baslik`, `sure_baslangic`, `sure_bitis`, `olanak_wifi`, `olanak_tv`, `olanak_klima`, `olanak_sicak_su`, `olanak_dus`, `olanak_mutfak`, `olanak_mobilya`, `konut_tipi`, `konum`) VALUES
(1, 0, 'İstanbul/Eminönü', 2, 2, 2, 6000, '', '', '2022-07-13', '2022-07-29', 1, 1, 1, 1, 1, 1, 1, 'Rezidans', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3010.6012805316022!2d28.961785815662168!3d41.012099427138104!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cab98e07ad3f31%3A0xf285645152f5e863!2zQXZydXBhIFlha2FzxLEsIFPDvGxleW1hbml5ZSwgMzQxMTYgRmF0aWgvxLBzdGFuYnVs!5e0!3m2!1str!2str!4v1661099232072!5m2!1str!2str'),
(2, 0, 'Bursa/Nilüfer', 3, 3, 1, 2500, '', '', '2022-08-01', '2022-08-30', 1, 0, 0, 0, 0, 0, 1, 'Daire', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12193.809033489939!2d28.894924690978577!3d40.176747565256456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14ca1060796f9339%3A0xe526c5fe5a898b7c!2zWWF5bGFjxLFrLCBOaWzDvGZlci9CdXJzYQ!5e0!3m2!1str!2str!4v1658681062393!5m2!1str!2str'),
(3, 0, 'Rize/Çayeli', 2, 2, 1, 2000, '', '', '2022-08-03', '2022-09-13', 1, 1, 1, 1, 0, 1, 1, 'Daire', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d48123.03416462283!2d40.70280430854742!3d41.07577637672589!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x406668688312f46d%3A0x6786dd3a25285075!2zw4dheWVsaSwgUml6ZQ!5e0!3m2!1str!2str!4v1658680629164!5m2!1str!2str'),
(4, 0, 'Kocaeli/Karamürsel', 4, 4, 1, 3000, '', '', '2022-08-05', '2022-10-05', 1, 0, 0, 1, 1, 1, 1, 'Müstakil Ev', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d96815.39442148608!2d29.52170152984306!3d40.68540140839541!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cb1826765283a1%3A0xe3dafa5220f1ea52!2sKaram%C3%BCrsel%2C%20Kocaeli!5e0!3m2!1str!2str!4v1658680608104!5m2!1str!2str'),
(5, 0, 'İstanbul/Bağcılar', 2, 2, 1, 4200, '', '', '2022-08-07', '2022-09-07', 1, 0, 0, 0, 0, 1, 1, 'Daire', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d48145.61155774405!2d28.805223308351334!3d41.04492640787635!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14caa53c38a5db77%3A0xe1b6d8f8973f9ff0!2zQmHEn2PEsWxhci_EsHN0YW5idWw!5e0!3m2!1str!2str!4v1658680651370!5m2!1str!2str'),
(6, 0, 'Muğla/Fethiye', 1, 1, 1, 4000, '', '', '2022-09-10', '2022-12-10', 1, 1, 1, 1, 0, 1, 1, 'Villa', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5990.130837474645!2d41.29763516959609!3d41.35093178474171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4067b75371661589%3A0xd4aee3a7fd4818da!2sArhavi%2C%20Artvin!5e0!3m2!1str!2str!4v1658680552472!5m2!1str!2strhttps://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d10766.52265993979!2d29.120295740410857!3d36.652703812887935!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14c0439b0db6b13b%3A0x87150704244f70d7!2zRmV0aGl5ZSwgTXXEn2xh!5e0!3m2!1str!2str!4v1659283211743!5m2!1str!2str'),
(9, 1, 'İstanbul/Etiler', 3, 2, 2, 4500, 'test', 'İstanbul Etiler de 3 Kişilik Oda', '2022-08-07', '2022-08-31', 1, 0, 1, 1, 1, 1, 1, 'Rezidans', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3007.4089721618175!2d29.037488933490167!3d41.081910117599904!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cab6047ec3d5c3%3A0x156bc3feb7e8d4d1!2zRXRpbGVyLCBHw7xsxZ9lbiBTay4gMjktNywgMzQzMzcgQmXFn2lrdGHFny_EsHN0YW5idWw!5e0!3m2!1str!2str!4v1661099439065!5m2!1str!2str'),
(11, 1, 'İzmir/Alaçatı', 3, 2, 2, 5000, 'Oda açıklamaları test...', 'İzmir/Alaçatı da Doğa Manzaralı Oda', '2022-08-30', '2022-10-30', 1, 1, 1, 1, 1, 1, 1, 'Müstakil Ev', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1565.7444752641454!2d26.388758291561945!3d38.291337861488124!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14bb78f201e088a7%3A0x6b1120dff47cdf9b!2zQWxhw6dhdMSxLCAzNTkzMCDDh2XFn21lL8Swem1pcg!5e0!3m2!1str!2str!4v1661099530969!5m2!1str!2str');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int(11) NOT NULL,
  `ad` varchar(256) NOT NULL,
  `soyad` varchar(256) NOT NULL,
  `eposta` varchar(256) NOT NULL,
  `sifre` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`id`, `ad`, `soyad`, `eposta`, `sifre`) VALUES
(1, 'Yiğit', 'Demir', 'yigittest@hotmail.com', 'yigit123'),
(2, 'test', 'test', 'test@hotmail.com', 'test');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `rezervasyonlar`
--

CREATE TABLE `rezervasyonlar` (
  `id` int(11) NOT NULL,
  `ilan_id` int(11) NOT NULL,
  `ekleyen` varchar(256) NOT NULL,
  `misafir` int(11) NOT NULL,
  `giris` varchar(256) NOT NULL,
  `cikis` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Tablo döküm verisi `rezervasyonlar`
--

INSERT INTO `rezervasyonlar` (`id`, `ilan_id`, `ekleyen`, `misafir`, `giris`, `cikis`) VALUES
(3, 9, '2', 2, '2022-08-18', '2022-08-25'),
(5, 9, '1', 2, '2022-08-13', '2022-08-17'),
(7, 11, '1', 3, '2022-09-02', '2022-09-10');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yorumlar`
--

CREATE TABLE `yorumlar` (
  `id` int(11) NOT NULL,
  `ilan_id` int(11) NOT NULL,
  `ekleyen` int(11) NOT NULL,
  `yorum` varchar(1024) NOT NULL,
  `tarih` varchar(256) NOT NULL,
  `yildiz` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Tablo döküm verisi `yorumlar`
--

INSERT INTO `yorumlar` (`id`, `ilan_id`, `ekleyen`, `yorum`, `tarih`, `yildiz`) VALUES
(1, 1, 1, 'Mümkün olduğunca kısa sürede tekrardan kalacağım çok memnunum.', '2022-08-07', 4),
(3, 5, 1, 'test', '2022-08-21', 4),
(4, 4, 1, 'test2', '2022-08-21', 3),
(5, 11, 1, 'Mükemmel', '2022-08-21', 5);

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `fotograflar`
--
ALTER TABLE `fotograflar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `ilanlar`
--
ALTER TABLE `ilanlar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `rezervasyonlar`
--
ALTER TABLE `rezervasyonlar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `yorumlar`
--
ALTER TABLE `yorumlar`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `fotograflar`
--
ALTER TABLE `fotograflar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- Tablo için AUTO_INCREMENT değeri `ilanlar`
--
ALTER TABLE `ilanlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `rezervasyonlar`
--
ALTER TABLE `rezervasyonlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Tablo için AUTO_INCREMENT değeri `yorumlar`
--
ALTER TABLE `yorumlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

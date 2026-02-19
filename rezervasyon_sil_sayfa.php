<?php
ini_set('display_errors',true);
error_reporting(E_ALL);

include 'db.php';
include 'session.php';


if ($_GET) {
    //$db->query("DELETE FROM $db_rooms WHERE $db_rooms_id=$_GET[$db_rooms_id]");
	//$db->query("DELETE FROM $db_pictures WHERE $db_pictures_roomId=$_GET[$db_rooms_id]");
	//$db->query("DELETE FROM $db_reservations WHERE $db_reservations_roomId=$_GET[$db_rooms_id]");
	//$db->query("DELETE FROM $db_comments WHERE $db_comments_roomId=$_GET[$db_rooms_id]");
	$db->query("DELETE FROM $db_reservations WHERE $db_reservations_roomId=$_GET[$db_rooms_id] AND $db_reservations_owner=$_SESSION[$db_members_id] AND $db_reservations_id = $_GET[rez_id]");
	
}
header('Location:ilan_detay_sayfa.php?id=' . $_GET[$db_rooms_id]);
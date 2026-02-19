<?php
include 'session.php';
session_destroy();
header('Location:ana_sayfa.php');

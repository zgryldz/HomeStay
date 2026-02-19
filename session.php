<?php
session_start();

function girisYapildiMi() {
    return count($_SESSION) !== 0;
}

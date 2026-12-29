<?php
session_start();
$_SESSION['csrf']='__CSRF__';
ob_start();
require dirname(__DIR__).'/index.php';
file_put_contents(__DIR__.'/home.html',str_replace(date('Y'). ' DISNEYLUXE','__YEAR__ DISNEYLUXE',ob_get_clean()));

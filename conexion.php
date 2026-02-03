<?php
$host = "127.0.0.1"; 
$user = "root";
$pass = "";
$db   = "boxeo";

$cn = new mysqli($host, $user, $pass, $db);
if ($cn->connect_error) { die("Error: " . $cn->connect_error); }
$cn->set_charset("utf8");

if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Nombre de tu marca
$nombre_tienda = "APEX COMBAT"; 
?>
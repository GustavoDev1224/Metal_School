<?php

$host = "127.0.0.1";
$user = "root";
$pass = "dev";
$bd = "escola_metal";
$port = 3308;

$mysqli = new mysqli($host, $user, $pass, $bd, $port);

if ($mysqli->connect_errno) {
    die("Erro de conexão: " . $mysqli->connect_error);
}

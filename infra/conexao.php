<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "crud_aula";
$porta = 3306;

$conn = new mysqli($host, $user, $password, $database, $porta);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8");
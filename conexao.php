<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'campos';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

?>
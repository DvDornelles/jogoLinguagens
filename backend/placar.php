<?php
header('Content-Type: application/json; charset=utf-8');

$bruto = file_get_contents('php://input'); //é como o post, mas funciona melhor para json puro
$dados = json_decode($bruto ?: '', true); //operador elvis --> se estiver vazio ou false ele deixa vazio do jeito certo. Passar null para o decode pode dar errado

if



?>
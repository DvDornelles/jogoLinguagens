<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); //trocar para o link do jogo da vercel
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { //caso o navegador queira saber as opções
    http_response_code(204);
    exit;
}

try {
    $pdo = new PDO( //cria a ponte com o banco. PDO é uma classe, isso é o constructor dela. __DIR__ é o caminho do arquivo php atual.
        'sqlite:' . __DIR__ . '/placar.sqlite',
        null,
        null,
        [
            
        ]
    );

}
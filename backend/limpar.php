<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/banco.sqlite', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$apagados = $pdo->exec("DELETE FROM placar WHERE LOWER(nome) = 'teste'");
$apagados += $pdo->exec("DELETE FROM placar WHERE LOWER(nome) = 'davi'");

echo $apagados;

?>
<?php
header('Content-Type: application/json; charset=utf-8');

$bruto = file_get_contents('php://input'); //é como o post, mas funciona melhor para json puro
$dados = json_decode($bruto ?: '', true); //operador elvis --> se estiver vazio ou false ele deixa vazio do jeito certo. Passar null para o decode pode dar errado

if(!is_array($dados)){
    http_response_code(400);
    echo json_encode(['ok' => false, 'erro' => 'JSON inválido']);
    exit;
}

$nome = trim((string)($dados['nome'] ?? ''));
$seg = (int)($dados['seg'] ?? 0);
$min = (int)($dados['min'] ?? 0);

//banco
$pdo = new PDO('sqlite:' . __DIR__ . '/banco.sqlite', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$pdo->exec("
    CREATE TABLE IF NOT EXISTS placar(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL,
        min INTEGER NOT NULL,
        seg INTEGER NOT NULL
    );
");

$stmt = $pdo->prepare('INSERT INTO placar (nome, min, seg) VALUES(:nome, :min, :seg)');
$stmt->execute([
    ':nome' => $nome,
    ':min' => $min,
    ':seg' => $seg,
]);

echo json_encode(['ok' => true, 'mensagem' => 'Salvo com sucesso!']);

?>
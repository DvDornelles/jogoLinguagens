<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: https://jogolinguagens.vercel.app');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$host = 'sql303.infinityfree.com';
$port = '3306';
$db   = 'if0_43595737_placardoeliot';
$user = 'if0_43595737';
$pass = 'Mi221210';

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS timer (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(60) NOT NULL,
            seg INT NOT NULL,
            min INT NOT NULL,
            data TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $bruto = file_get_contents('php://input');
        $dados = json_decode($bruto ?: '', true);

        if (!is_array($dados)) {
            http_response_code(400);
            echo json_encode(['erro' => 'JSON inválido.']);
            exit;
        }

        $nome = trim((string) ($dados['nome'] ?? ''));
        $min = filter_var($dados['min'] ?? null, FILTER_VALIDATE_INT);
        $seg = filter_var($dados['seg'] ?? null, FILTER_VALIDATE_INT);

        if (
            $nome === '' ||
            mb_strlen($nome) > 30 ||
            $min === false ||
            $seg === false ||
            $min < 0 ||
            $seg < 0 ||
            $seg >= 60
        ) {
            http_response_code(400);
            echo json_encode(['erro' => 'Nome ou tempo inválido.']);
            exit;
        }

        if (($min * 60) + $seg <= 0) {
            http_response_code(400);
            echo json_encode(['erro' => 'O tempo precisa ser maior que zero.']);
            exit;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO timer (nome, seg, min) VALUES (:nome, :seg, :min)'
        );
        $stmt->execute([
            ':nome' => $nome,
            ':seg'  => $seg,
            ':min'  => $min,
        ]);
    }

    $stmtRanking = $pdo->query(
        'SELECT id, nome, min, seg, data FROM timer ORDER BY min ASC, seg ASC, id ASC LIMIT 10'
    );
    $ranking = $stmtRanking->fetchAll();

    echo json_encode([
        'ok' => true,
        'ranking' => $ranking,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'erro' => 'Erro ao processar o placar.',
    ]);
}
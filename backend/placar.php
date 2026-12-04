<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // [NOVO] libera requisições de outras origens/portas
header('Access-Control-Allow-Methods: GET, POST, OPTIONS'); // [ALTERADO] incluído GET e OPTIONS
header('Access-Control-Allow-Headers: Content-Type'); // [NOVO] permite header Content-Type em preflight

$metodo = $_SERVER['REQUEST_METHOD'] ?? ''; // [NOVO] guarda o método HTTP da requisição

if ($metodo === 'OPTIONS') { // [NOVO] responde preflight CORS sem processar lógica
    http_response_code(204);
    exit;
}

try { // [NOVO] abre bloco try para capturar erros de conexão ou SQL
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

    if ($metodo === 'GET') { // [NOVO] bloco completo para buscar/pegar o ranking
        $stmt = $pdo->query("
            SELECT id, nome, min, seg
            FROM placar
            ORDER BY (min * 60 + seg) ASC, id ASC
            LIMIT 20
        ");
        $ranking = $stmt->fetchAll();

        echo json_encode([
            'ok' => true,
            'ranking' => $ranking,
        ]);
        exit;
    }

    if ($metodo === 'POST') { // [NOVO] isola o fluxo de inserção apenas para requisições POST
        $bruto = file_get_contents('php://input'); // é como o post, mas funciona melhor para json puro
        $dados = json_decode($bruto ?: '', true); // operador elvis --> se estiver vazio ou false ele deixa vazio do jeito certo. Passar null para o decode pode dar errado

        if (!is_array($dados)) {
            http_response_code(400); // [ALTERADO] de 404 para 400 (Bad Request)
            echo json_encode(['ok' => false, 'erro' => 'JSON inválido']);
            exit;
        }

        $nome = trim((string)($dados['nome'] ?? ''));
        $min = (int)($dados['min'] ?? 0); // [ALTERADO] ordem alinhada com (nome, min, seg)
        $seg = (int)($dados['seg'] ?? 0);

        $stmt = $pdo->prepare('INSERT INTO placar (nome, min, seg) VALUES(:nome, :min, :seg)'); // [ALTERADO] VALUES no plural
        $stmt->execute([
            ':nome' => $nome,
            ':min' => $min,
            ':seg' => $seg,
        ]);

        echo json_encode([
            'ok' => true, // [ALTERADO] booleano true em vez da string 'true'
            'id' => (int)$pdo->lastInsertId(), // [NOVO] retorna o ID gerado no banco
            'mensagem' => 'Salvo com sucesso!',
        ]);
        exit; // [NOVO] encerra execução após responder o POST
    }

    http_response_code(405); // [NOVO] retorna 405 para métodos diferentes de GET, POST e OPTIONS
    echo json_encode(['ok' => false, 'erro' => 'Método não permitido']);
} catch (Throwable $e) { // [NOVO] trata exceções sem vazar erro interno cru
    http_response_code(500);
    echo json_encode(['ok' => false, 'erro' => 'Erro no servidor']);
}
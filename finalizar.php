<?php
/**
 * Finalização da compra (demonstrativa). É uma funcionalidade reservada:
 * só responde a utilizadores com sessão iniciada e com token CSRF válido.
 */
require_once __DIR__ . '/includes/auth.php';
iniciar_sessao();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function resposta(int $codigo, bool $ok, string $mensagem): void
{
    http_response_code($codigo);
    echo json_encode(['ok' => $ok, 'mensagem' => $mensagem], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    resposta(405, false, 'Método não permitido.');
}
if (!esta_autenticado()) {
    resposta(401, false, 'Tens de iniciar sessão para finalizar a compra.');
}
if (!csrf_validar($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
    resposta(403, false, 'Pedido inválido. Atualiza a página e tenta novamente.');
}

$nome = explode(' ', utilizador_sessao()['nome'])[0];
resposta(200, true, "Compra concluída, {$nome}! As chaves seguem por email (demonstrativo).");

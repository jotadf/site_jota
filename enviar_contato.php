<?php
/**
 * Recebe o formulário de contato (via AJAX) e salva no banco.
 * Sempre responde em JSON: { "sucesso": true|false, "mensagem": "..." }
 */
require_once 'includes/dados.php';

header('Content-Type: application/json; charset=utf-8');

function responder($sucesso, $mensagem)
{
    echo json_encode(['sucesso' => $sucesso, 'mensagem' => $mensagem]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    responder(false, 'Método não permitido.');
}

$nome     = trim($_POST['nome'] ?? '');
$email    = trim($_POST['email'] ?? '');
$mensagem = trim($_POST['mensagem'] ?? '');

// Validação no servidor (nunca confie só na validação do navegador)
if ($nome === '' || $mensagem === '') {
    responder(false, 'Preencha todos os campos.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    responder(false, 'Informe um e-mail válido.');
}
if (mb_strlen($nome) > 100 || mb_strlen($email) > 150 || mb_strlen($mensagem) > 2000) {
    responder(false, 'Algum campo passou do tamanho permitido.');
}

if (salvarMensagem($nome, $email, $mensagem)) {
    responder(true, 'Mensagem enviada! Obrigado pelo contato.');
}

responder(false, 'Não foi possível salvar sua mensagem agora. Tente pelo WhatsApp.');

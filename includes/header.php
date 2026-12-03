<?php
require_once __DIR__ . '/../config.php';

// Cada página define $titulo e $paginaAtual antes de incluir este arquivo
$titulo = isset($titulo) ? $titulo . ' | ' . SITE_NOME : SITE_NOME;
$paginaAtual = isset($paginaAtual) ? $paginaAtual : '';

$menu = [
    'inicio'  => ['Início', 'index.php'],
    'plugins' => ['Plugins Moodle', 'index.php#plugins'],
    'videos'  => ['Vídeos', 'index.php#videos'],
    'contato' => ['Contato', 'contato.php'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(SITE_DESCRICAO) ?>">
    <title><?= e($titulo) ?></title>

    <!-- Bootstrap 5 e Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Estilo próprio -->
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-code-slash"></i> <?= e(SITE_NOME) ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto">
                <?php foreach ($menu as $chave => [$rotulo, $link]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $chave === $paginaAtual ? 'active' : '' ?>" href="<?= e($link) ?>">
                            <?= e($rotulo) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>

<main>

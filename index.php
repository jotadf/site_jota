<?php
require_once 'includes/dados.php';

$titulo = 'Início';
$paginaAtual = 'inicio';
$plugins = listarPlugins();
$disciplinas = listarDisciplinas();

require 'includes/header.php';
?>

<!-- Banner de apresentação -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-auto text-center">
                <!-- Troque pelo seu retrato: <img src="assets/img/foto.jpg" class="foto" alt="Prof. Jota"> -->
                <div class="foto mx-auto"><i class="bi bi-person-fill"></i></div>
            </div>
            <div class="col-md">
                <h1 class="display-5 fw-bold">Olá, eu sou o Prof. Jota</h1>
                <p class="lead mb-4">
                    Professor de TI na Escola Técnica de Brasília desde 2007, coordenador do
                    NSI (Núcleo de Suporte a Informática) e desenvolvedor de plugins para o Moodle.
                </p>
                <a href="#plugins" class="btn btn-light btn-lg me-2 mb-2">
                    <i class="bi bi-puzzle"></i> Meus plugins
                </a>
                <a href="contato.php" class="btn btn-outline-light btn-lg mb-2">
                    <i class="bi bi-chat-dots"></i> Fale comigo
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Sobre -->
<section id="sobre" class="secao">
    <div class="container">
        <h2 class="secao-titulo text-center">Sobre mim</h2>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-mortarboard text-primary"></i> Docência</h5>
                        <p class="card-text">
                            Leciono na Escola Técnica de Brasília desde 2007. Atualmente ministro aulas nas disciplinas:
                        </p>
                        <?php foreach ($disciplinas as $disciplina): ?>
                            <span class="badge text-bg-primary badge-disciplina mb-2 me-1"><?= e($disciplina) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-pc-display text-primary"></i> Coordenação do NSI</h5>
                        <p class="card-text">
                            Coordeno o NSI (Núcleo de Suporte a Informática) da escola, cuidando da infraestrutura
                            e do suporte de TI para alunos, professores e servidores.
                        </p>
                        <h5 class="card-title mt-4"><i class="bi bi-puzzle text-primary"></i> Desenvolvimento Moodle</h5>
                        <p class="card-text">
                            Desenvolvo plugins para o Moodle com foco em gamificação e acompanhamento dos alunos,
                            todos publicados no diretório oficial de plugins.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Plugins Moodle -->
<section id="plugins" class="secao bg-light">
    <div class="container">
        <h2 class="secao-titulo text-center">Plugins para Moodle</h2>
        <div class="row g-4">
            <?php foreach ($plugins as $plugin): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card card-plugin h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-warning align-self-start mb-2"><?= e($plugin['tipo']) ?></span>
                            <h5 class="card-title"><?= e($plugin['nome']) ?></h5>
                            <p class="card-text flex-grow-1"><?= e($plugin['descricao']) ?></p>
                            <a href="<?= e($plugin['url']) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                                Ver no Moodle <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Vídeos -->
<section id="videos" class="secao">
    <div class="container text-center">
        <h2 class="secao-titulo">Canal no YouTube</h2>
        <p class="lead">Vídeos sobre programação, Moodle e tecnologia.</p>
        <a href="<?= e(YOUTUBE_URL) ?>" target="_blank" rel="noopener" class="btn btn-danger btn-lg">
            <i class="bi bi-youtube"></i> Acessar o canal
        </a>
    </div>
</section>

<?php require 'includes/footer.php'; ?>

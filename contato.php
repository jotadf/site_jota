<?php
require_once 'config.php';

$titulo = 'Contato';
$paginaAtual = 'contato';

require 'includes/header.php';
?>

<section class="secao">
    <div class="container">
        <h1 class="secao-titulo text-center">Contato</h1>
        <p class="lead text-center mb-5">Escolha a forma que preferir para falar comigo.</p>

        <!-- Links de contato -->
        <div class="row g-4 justify-content-center mb-5">
            <div class="col-md-4">
                <div class="card card-contato h-100 text-center shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-whatsapp icone cor-whatsapp"></i>
                        <h5 class="card-title mt-2">WhatsApp</h5>
                        <p class="card-text">Mande uma mensagem direto pelo WhatsApp.</p>
                        <a href="<?= e(linkWhatsapp()) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp">
                            Conversar no WhatsApp
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-contato h-100 text-center shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-linkedin icone cor-linkedin"></i>
                        <h5 class="card-title mt-2">LinkedIn</h5>
                        <p class="card-text">Veja meu perfil profissional e conecte-se comigo.</p>
                        <a href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener" class="btn btn-linkedin">
                            Ver perfil no LinkedIn
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-contato h-100 text-center shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-youtube icone cor-youtube"></i>
                        <h5 class="card-title mt-2">YouTube</h5>
                        <p class="card-text">Assista aos vídeos do meu canal.</p>
                        <a href="<?= e(YOUTUBE_URL) ?>" target="_blank" rel="noopener" class="btn btn-danger">
                            Acessar o canal
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulário de contato (enviado via jQuery/AJAX e salvo no MySQL) -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-3">Deixe uma mensagem</h4>
                        <form id="formContato" novalidate>
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome</label>
                                <input type="text" class="form-control" id="nome" name="nome" maxlength="100" required>
                                <div class="invalid-feedback">Informe seu nome.</div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" class="form-control" id="email" name="email" maxlength="150" required>
                                <div class="invalid-feedback">Informe um e-mail válido.</div>
                            </div>
                            <div class="mb-3">
                                <label for="mensagem" class="form-label">Mensagem</label>
                                <textarea class="form-control" id="mensagem" name="mensagem" rows="5" maxlength="2000" required></textarea>
                                <div class="invalid-feedback">Escreva sua mensagem.</div>
                            </div>
                            <button type="submit" class="btn btn-primary">Enviar mensagem</button>
                        </form>
                        <div id="retornoContato" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>

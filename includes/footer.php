</main>

<footer class="bg-dark text-light py-4 mt-5">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <p class="mb-0">&copy; <?= date('Y') ?> <?= e(SITE_NOME) ?>. Todos os direitos reservados.</p>
        <div class="redes fs-4">
            <a href="<?= e(linkWhatsapp()) ?>" target="_blank" rel="noopener" class="text-light me-3" title="WhatsApp">
                <i class="bi bi-whatsapp"></i>
            </a>
            <a href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener" class="text-light me-3" title="LinkedIn">
                <i class="bi bi-linkedin"></i>
            </a>
            <a href="<?= e(YOUTUBE_URL) ?>" target="_blank" rel="noopener" class="text-light" title="YouTube">
                <i class="bi bi-youtube"></i>
            </a>
        </div>
    </div>
</footer>

<!-- Botão flutuante do WhatsApp -->
<a href="<?= e(linkWhatsapp()) ?>" target="_blank" rel="noopener" class="whatsapp-flutuante" title="Fale comigo no WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>

<!-- jQuery e Bootstrap -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Scripts próprios -->
<script src="assets/js/main.js"></script>
</body>
</html>

<?php
/**
 * Configurações gerais do site.
 * Altere aqui os dados do banco e os links de contato.
 */

// ---------- Banco de dados (MySQL) ----------
define('DB_HOST', 'localhost');
define('DB_NOME', 'site_jota');
define('DB_USUARIO', 'root');
define('DB_SENHA', '');

// ---------- Dados do site ----------
define('SITE_NOME', 'Prof. Jota');
define('SITE_DESCRICAO', 'Professor de TI na Escola Técnica de Brasília e desenvolvedor Moodle.');

// ---------- Contatos ----------
// WhatsApp: somente números, com código do país (55) e DDD (61). Ex.: 5561999999999
define('WHATSAPP_NUMERO', '5561998242656');
define('WHATSAPP_MENSAGEM', 'Olá, Prof. Jota! Vim pelo seu site.');
define('LINKEDIN_URL', 'https://www.linkedin.com/in/SEU-PERFIL/');
define('YOUTUBE_URL', 'https://www.youtube.com/@jotadf');

// Monta o link do WhatsApp (wa.me) com a mensagem inicial
function linkWhatsapp()
{
    return 'https://wa.me/' . WHATSAPP_NUMERO . '?text=' . rawurlencode(WHATSAPP_MENSAGEM);
}

// Escapa texto antes de exibir no HTML (evita XSS)
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

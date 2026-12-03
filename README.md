# Site pessoal do Prof. Jota

Site feito com PHP, MySQL, HTML, jQuery e Bootstrap 5.

## Estrutura

```
site_jota/
├── index.php            Página inicial (sobre, plugins Moodle, YouTube)
├── contato.php          Área de contatos (WhatsApp, LinkedIn, YouTube) e formulário
├── enviar_contato.php   Recebe o formulário via AJAX e salva no MySQL
├── config.php           Dados do banco e links de contato  <-- edite aqui
├── includes/
│   ├── header.php       Cabeçalho e menu (comum a todas as páginas)
│   ├── footer.php       Rodapé, botão do WhatsApp e scripts
│   ├── conexao.php      Conexão PDO com o MySQL
│   └── dados.php        Funções que buscam/salvam os dados
├── assets/css/estilo.css
├── assets/js/main.js    Scripts jQuery (voltar ao topo, envio do formulário)
├── assets/img/          Coloque aqui sua foto (foto.jpg)
└── database/site_jota.sql
```

## Como rodar (XAMPP)

1. Copie a pasta `site_jota` para `C:\xampp\htdocs\`.
2. Inicie o Apache e o MySQL no painel do XAMPP.
3. No phpMyAdmin, importe `database/site_jota.sql`.
4. Ajuste usuário e senha do banco em `config.php`, se necessário.
5. Acesse http://localhost/site_jota/

Para testar sem o Apache, rode `php -S localhost:8000` dentro da pasta e acesse http://localhost:8000

O site funciona mesmo sem o banco: os plugins usam uma lista padrão, e apenas o
formulário de contato precisa do MySQL.

## Personalizar os contatos

Em `config.php`:

- `WHATSAPP_NUMERO`: só números, com 55 + DDD. Ex.: `5561999999999`
- `WHATSAPP_MENSAGEM`: texto que já aparece digitado ao abrir o WhatsApp
- `LINKEDIN_URL`: endereço do seu perfil

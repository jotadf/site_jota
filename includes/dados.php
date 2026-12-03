<?php
/**
 * Funções que buscam os dados exibidos no site.
 * Se o banco estiver disponível, os dados vêm do MySQL;
 * caso contrário, usamos a lista padrão abaixo.
 */
require_once __DIR__ . '/conexao.php';

function listarPlugins()
{
    $pdo = conectar();
    if ($pdo) {
        try {
            return $pdo->query('SELECT * FROM plugins ORDER BY ordem, nome')->fetchAll();
        } catch (PDOException $erro) {
            error_log('Erro ao listar plugins: ' . $erro->getMessage());
        }
    }

    // Lista padrão (mesmos dados do arquivo database/site_jota.sql)
    return [
        [
            'nome'      => 'Block Game',
            'tipo'      => 'Bloco',
            'descricao' => 'Gamificação simples para o Moodle: avatar, pontuação por atividades, bônus diário e por conclusão de curso, níveis com barra de progresso e ranking de alunos e de grupos.',
            'url'       => 'https://marketplace.moodle.com/plugins/block_game',
        ],
        [
            'nome'      => 'Trail format',
            'tipo'      => 'Formato de curso',
            'descricao' => 'Formato de curso que organiza as seções em forma de trilha, com recursos de gamificação e adaptado para dispositivos móveis.',
            'url'       => 'https://marketplace.moodle.com/plugins/format_trail',
        ],
        [
            'nome'      => 'Grade overview',
            'tipo'      => 'Bloco',
            'descricao' => 'Resumo das notas dos alunos: o professor escolhe as atividades e o bloco calcula a nota final por soma, média ou maior nota.',
            'url'       => 'https://marketplace.moodle.com/plugins/block_grade_overview',
        ],
        [
            'nome'      => 'Availability Block Game by level',
            'tipo'      => 'Restrição de acesso',
            'descricao' => 'Libera atividades e seções do curso somente para os alunos que atingirem um determinado nível no Block Game.',
            'url'       => 'https://marketplace.moodle.com/plugins/availability_game',
        ],
    ];
}

function listarDisciplinas()
{
    return [
        'Linguagem de Programação: PHP',
        'Linguagem de Programação: Java',
        'Banco de Dados',
        'Desenvolvimento de Projetos',
        'Sistemas Operacionais Avançados',
    ];
}

/**
 * Salva uma mensagem do formulário de contato.
 * Retorna true se salvou, false se não foi possível.
 */
function salvarMensagem($nome, $email, $mensagem)
{
    $pdo = conectar();
    if (!$pdo) {
        return false;
    }

    try {
        $sql = 'INSERT INTO mensagens (nome, email, mensagem) VALUES (:nome, :email, :mensagem)';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':nome'     => $nome,
            ':email'    => $email,
            ':mensagem' => $mensagem,
        ]);
    } catch (PDOException $erro) {
        error_log('Erro ao salvar mensagem: ' . $erro->getMessage());
        return false;
    }
}

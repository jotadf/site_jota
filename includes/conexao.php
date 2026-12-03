<?php
/**
 * Conexão com o MySQL usando PDO.
 * conectar() devolve a conexão ou null se o banco não estiver disponível,
 * assim o site continua funcionando mesmo antes de o banco ser criado.
 */
require_once __DIR__ . '/../config.php';

function conectar()
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NOME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USUARIO, DB_SENHA, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    } catch (PDOException $erro) {
        error_log('Erro de conexão: ' . $erro->getMessage());
        return null;
    }
}

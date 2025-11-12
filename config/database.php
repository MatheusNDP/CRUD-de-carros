<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

/**
 * Classe Database (Singleton)
 * - Mantém uma única conexão PDO com o SQLite
 * - Garante criação das tabelas na primeira execução
 * - Aplica PRAGMAs úteis para web (WAL, FK, etc.)
 */
class Database {
    private static ?Database $instance = null; // guarda instância única
    private PDO $pdo;                           // conexão PDO

    private function __construct() {
        try {
            // Abre conexão PDO com DSN vindo do config (sqlite:/caminho/para/database.sqlite)
            $this->pdo = new PDO(DB_DSN, null, null, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // lança exceções
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // fetch como array associativo
            ]);

            // PRAGMAs recomendados para SQLite em apps web
            $this->pdo->exec("PRAGMA foreign_keys = ON;");   // ativa chaves estrangeiras
            $this->pdo->exec("PRAGMA journal_mode = WAL;");  // melhora concorrência/escrita
            $this->pdo->exec("PRAGMA synchronous = NORMAL;");// equilíbrio entre segurança e performance

            // Cria tabelas caso não existam (primeira execução)
            $this->createTablesIfNeeded();
        } catch (PDOException $e) {
            // Em produção, prefira logar o erro ao invés de exibir
            die("Erro na conexão: " . $e->getMessage());
        }
    }

    // Retorna a instância única (cria se não existir)
    public static function getInstance(): Database {
        if (!self::$instance) self::$instance = new self();
        return self::$instance;
    }

    // Exponibiliza a conexão PDO
    public function getConnection(): PDO { return $this->pdo; }

    // Verifica se uma tabela existe no banco
    private function tableExists(string $name): bool {
        $s = $this->pdo->prepare("SELECT name FROM sqlite_master WHERE type='table' AND name=?");
        $s->execute([$name]);
        return (bool)$s->fetch();
    }

    /**
     * Cria tabelas (users, carros) se não existirem.
     * Também cria um usuário admin padrão para testes.
     */
    private function createTablesIfNeeded(): void {
        // Tabela de usuários (login)
        if (!$this->tableExists('users')) {
            $this->pdo->exec("
                CREATE TABLE users (
                    id         INTEGER PRIMARY KEY AUTOINCREMENT,
                    nome       TEXT NOT NULL,
                    email      TEXT NOT NULL UNIQUE,
                    senha      TEXT NOT NULL,
                    created_at TEXT DEFAULT (datetime('now'))
                );
            ");

            // Usuário de teste: admin@admin / admin
            $stmt = $this->pdo->prepare("INSERT INTO users (nome,email,senha) VALUES (?,?,?)");
            $stmt->execute(['Administrador','admin@admin', password_hash('admin', PASSWORD_DEFAULT)]);
        }

        // Tabela de carros (entidade do CRUD)
        if (!$this->tableExists('carros')) {
            $this->pdo->exec("
                CREATE TABLE carros (
                    id         INTEGER PRIMARY KEY AUTOINCREMENT,
                    marca      TEXT NOT NULL,
                    modelo     TEXT NOT NULL,
                    ano        INTEGER NOT NULL CHECK(ano >= 1900), -- valida ano mínimo
                    placa      TEXT NOT NULL UNIQUE,                 -- placa única
                    cor        TEXT NOT NULL,
                    created_at TEXT DEFAULT (datetime('now'))
                );
            ");

            // Índice para melhorar buscas por marca/modelo
            $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_carros_marca_modelo ON carros(marca,modelo);");
        }
    }
}

// Bootstrap: ao incluir este arquivo, garante que a conexão seja criada
// e as tabelas existam (útil para primeira execução do projeto).
Database::getInstance();

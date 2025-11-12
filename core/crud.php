<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

/* classe de operações CRUD usando PDO */
class CrudOperations {
    private PDO $conn;
    public function __construct(PDO $pdo) { $this->conn = $pdo; }

    /* crio um registro na tabela */
    public function create(string $table, array $data): array {
        try {
            if (!$data) throw new Exception("Dados vazios.");
            $fields = array_keys($data);
            $placeholders = implode(',', array_fill(0, count($fields), '?'));
            $stmt = $this->conn->prepare(
                "INSERT INTO {$table} (" . implode(',', $fields) . ") VALUES ({$placeholders})"
            );
            $ok = $stmt->execute(array_values($data));
            return ['success'=>$ok, 'id'=>$this->conn->lastInsertId()];
        } catch (Throwable $e) {
            return ['success'=>false, 'message'=>$e->getMessage()];
        }
    }

    /* leio registros com condições opcionais, limit/offset */
    public function read(string $table, array $cond=[], ?int $limit=null, ?int $offset=null): array {
        try {
            $sql="SELECT * FROM {$table}";
            $params=[];
            if ($cond) {
                $w=[];
                foreach($cond as $f=>$v){ $w[]="$f = ?"; $params[]=$v; }
                $sql .= " WHERE " . implode(' AND ', $w);
            }
            if ($limit !== null) {
                $sql .= " LIMIT ".(int)$limit;
                if ($offset !== null) $sql .= " OFFSET ".(int)$offset;
            }
            $stmt=$this->conn->prepare($sql);
            $stmt->execute($params);
            $rows=$stmt->fetchAll();
            return ['success'=>true, 'data'=>$rows, 'count'=>count($rows)];
        } catch (Throwable $e) {
            return ['success'=>false, 'message'=>$e->getMessage()];
        }
    }

    /* atualizo registros com base nas condições */
    public function update(string $table, array $data, array $cond): array {
        try {
            if (!$data || !$cond) throw new Exception("Dados/condições vazios.");
            $set=[]; $params=[];
            foreach($data as $f=>$v){ $set[]="$f = ?"; $params[]=$v; }
            $w=[];
            foreach($cond as $f=>$v){ $w[]="$f = ?"; $params[]=$v; }
            $stmt=$this->conn->prepare("UPDATE {$table} SET ".implode(',',$set)." WHERE ".implode(' AND ',$w));
            $stmt->execute($params);
            return ['success'=>true, 'affected_rows'=>$stmt->rowCount()];
        } catch (Throwable $e) {
            return ['success'=>false, 'message'=>$e->getMessage()];
        }
    }

    /* deleto registros com base nas condições */
    public function delete(string $table, array $cond): array {
        try {
            if (!$cond) throw new Exception("Condições vazias.");
            $w=[]; $params=[];
            foreach($cond as $f=>$v){ $w[]="$f = ?"; $params[]=$v; }
            $stmt=$this->conn->prepare("DELETE FROM {$table} WHERE ".implode(' AND ',$w));
            $stmt->execute($params);
            return ['success'=>true, 'affected_rows'=>$stmt->rowCount()];
        } catch (Throwable $e) {
            return ['success'=>false, 'message'=>$e->getMessage()];
        }
    }
}

/* atalho: retorno uma instância pronta para uso */
function crud(): CrudOperations {
    return new CrudOperations(Database::getInstance()->getConnection());
}

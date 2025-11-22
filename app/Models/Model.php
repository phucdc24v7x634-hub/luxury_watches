<?php
namespace App\Models;

use App\Core\Database;

abstract class Model {
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];
    protected $attributes = [];

    public function __construct($attributes = []) {
        $this->fill($attributes);
    }

    public function fill($attributes) {
        foreach ($attributes as $key => $value) {
            if (in_array($key, $this->fillable)) {
                $this->attributes[$key] = $value;
            }
        }
        return $this;
    }

    public function __get($key) {
        return $this->attributes[$key] ?? null;
    }

    public function __set($key, $value) {
        $this->attributes[$key] = $value;
    }

    public static function getConnection() {
        return Database::getInstance()->getConnection();
    }

    public static function all() {
        $model = new static();
        $stmt = self::getConnection()->query("SELECT * FROM {$model->table}");
        return $stmt->fetchAll(\PDO::FETCH_CLASS, get_called_class());
    }

    public static function find($id) {
        $model = new static();
        $stmt = self::getConnection()->prepare("SELECT * FROM {$model->table} WHERE {$model->primaryKey} = ?");
        $stmt->execute([$id]);
        return $stmt->fetchObject(get_called_class());
    }

    public static function where($column, $value) {
         $model = new static();
         $stmt = self::getConnection()->prepare("SELECT * FROM {$model->table} WHERE {$column} = ?");
         $stmt->execute([$value]);
         return $stmt->fetchAll(\PDO::FETCH_CLASS, get_called_class());
    }

  
    public static function whereMultiple($conditions = []) {
        $model = new static();
        $sql = "SELECT * FROM {$model->table}";
        $params = [];
        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $col => $val) {
                $clauses[] = "$col = ?";
                $params[] = $val;
            }
            $sql .= " WHERE " . implode(' AND ', $clauses);
        }

        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_CLASS, get_called_class());
    }

    public function save() {
        if (empty($this->attributes[$this->primaryKey])) {
            return $this->insert();
        }
        return $this->update();
    }
    protected function insert() {
    if (isset($this->attributes['sku'])) {
        $conn = self::getConnection();
        $sku = $this->attributes['sku'];
        $stmtCheck = $conn->prepare("SELECT COUNT(*) FROM {$this->table} WHERE sku = ?");
        $stmtCheck->execute([$sku]);
        $count = $stmtCheck->fetchColumn();

        if ($count > 0) {
            $stmtMax = $conn->query("SELECT MAX(sku) as max_sku FROM {$this->table}");
            $maxSku = $stmtMax->fetch(\PDO::FETCH_ASSOC)['max_sku'] ?? 0;
            $this->attributes['sku'] = $maxSku + 1;
        }
    }
    $columns = implode(', ', array_keys($this->attributes));
    $placeholders = ':' . implode(', :', array_keys($this->attributes));
    $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
    $stmt = self::getConnection()->prepare($sql);
    foreach ($this->attributes as $key => $value) {
        $stmt->bindValue(":$key", $value);
    }
    $stmt->execute();
    $this->attributes[$this->primaryKey] = self::getConnection()->lastInsertId();
    return true;
}
    protected function update() {
        $set = [];
        foreach ($this->attributes as $key => $value) {
            if ($key !== $this->primaryKey) {
                $set[] = "$key = :$key";
            }
        }
        $set = implode(', ', $set);
        
        $sql = "UPDATE {$this->table} SET $set WHERE {$this->primaryKey} = :id";
        $stmt = self::getConnection()->prepare($sql);
        
        foreach ($this->attributes as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        
        return $stmt->execute();
    }

   public function delete() {
    try {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = self::getConnection()->prepare($sql);
        return $stmt->execute([$this->attributes[$this->primaryKey]]);

    } catch (\PDOException $e) {
        if ($e->getCode() == '23000') {
            $conn = self::getConnection();
            $fkQuery = $conn->prepare("
                SELECT TABLE_NAME, COLUMN_NAME 
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                WHERE REFERENCED_TABLE_NAME = ?
                AND REFERENCED_COLUMN_NAME = ?
                AND CONSTRAINT_SCHEMA = DATABASE()
            ");
            $fkQuery->execute([$this->table, $this->primaryKey]);
            $children = $fkQuery->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($children as $child) {
                $childTable = $child['TABLE_NAME'];
                $childColumn = $child['COLUMN_NAME'];

                $delChild = $conn->prepare("DELETE FROM {$childTable} WHERE {$childColumn} = ?");
                $delChild->execute([$this->attributes[$this->primaryKey]]);
            }
            $stmt = $conn->prepare($sql);
            return $stmt->execute([$this->attributes[$this->primaryKey]]);
        }

        throw $e;
    }
}

}

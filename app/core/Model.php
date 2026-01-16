<?php
class Model
{
    protected $db;
    protected $table;
    protected $primaryKey = 'id';

    public function __construct()
    {
        $this->db = new Database();
    }

    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // ใน Model.php
    public function all()
    {
        $sql = "SELECT * FROM {$this->table}";
        $result = $this->db->getConnection()->query($sql); // เปลี่ยนเป็น getConnection()->query()
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function where($conditions)
    {
        $sql = "SELECT * FROM {$this->table} WHERE ";
        $params = [];
        $types = '';

        foreach ($conditions as $field => $value) {
            $sql .= "{$field} = ? AND ";
            $params[] = $value;
            $types .= $this->getParamType($value);
        }

        $sql = rtrim($sql, " AND ");
        $stmt = $this->db->getConnection()->prepare($sql);

        if ($params) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    // ใน Model.php
    public function insert($data)
    {
        $fields = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $types = '';
        $values = [];

        foreach ($data as $value) {
            $types .= $this->getParamType($value);
            $values[] = $value;
        }

        $sql = "INSERT INTO {$this->table} ({$fields}) VALUES ({$placeholders})";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            return $stmt->insert_id; // เปลี่ยนเป็น $stmt->insert_id
        }

        return false;
    }

    public function update($id, $data)
    {
        $setClause = [];
        $params = [];
        $types = '';

        foreach ($data as $field => $value) {
            $setClause[] = "{$field} = ?";
            $params[] = $value;
            $types .= $this->getParamType($value);
        }

        $params[] = $id;
        $types .= 'i';

        $setString = implode(', ', $setClause);
        $sql = "UPDATE {$this->table} SET {$setString} WHERE {$this->primaryKey} = ?";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param($types, ...$params);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    private function getParamType($value)
    {
        if (is_int($value)) return 'i';
        if (is_double($value)) return 'd';
        return 's';
    }
}

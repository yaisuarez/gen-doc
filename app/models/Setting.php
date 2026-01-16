<?php
class Setting extends Model {
    protected $table = 'tbl_settings';
    
    public function getAllByCategory() {
        $sql = "SELECT * FROM {$this->table} ORDER BY category, `order`, id";
        $result = $this->db->query($sql);
        
        $settings = [];
        while ($row = $result->fetch_assoc()) {
            $category = $row['category'];
            if (!isset($settings[$category])) {
                $settings[$category] = [];
            }
            $settings[$category][] = $row;
        }
        
        return $settings;
    }
    
    public function getByKey($key) {
        $sql = "SELECT * FROM {$this->table} WHERE `key` = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("s", $key);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getValue($key, $default = null) {
        $setting = $this->getByKey($key);
        return $setting ? $setting['value'] : $default;
    }
    
    public function setValue($key, $value) {
        $setting = $this->getByKey($key);
        
        if ($setting) {
            // อัปเดตค่าเดิม
            return $this->update($setting['id'], ['value' => $value]);
        } else {
            // เพิ่มใหม่
            return $this->insert([
                'key' => $key,
                'value' => $value
            ]);
        }
    }
    
    public function getPublicSettings() {
        $sql = "SELECT `key`, value FROM {$this->table} WHERE is_public = 1";
        $result = $this->db->query($sql);
        
        $settings = [];
        while ($row = $result->fetch_assoc()) {
            $settings[$row['key']] = $row['value'];
        }
        
        return $settings;
    }
    
    public function getSettingsArray() {
        $sql = "SELECT `key`, value FROM {$this->table}";
        $result = $this->db->query($sql);
        
        $settings = [];
        while ($row = $result->fetch_assoc()) {
            $settings[$row['key']] = $row['value'];
        }
        
        return $settings;
    }
    
    public function updateMultiple($data) {
        $success = true;
        
        foreach ($data as $key => $value) {
            if (!$this->setValue($key, $value)) {
                $success = false;
            }
        }
        
        return $success;
    }
    
    public function getCategories() {
        $sql = "SELECT DISTINCT category FROM {$this->table} ORDER BY 
                CASE category 
                    WHEN 'general' THEN 1
                    WHEN 'user' THEN 2
                    WHEN 'security' THEN 3
                    WHEN 'email' THEN 4
                    WHEN 'system' THEN 5
                    ELSE 6
                END";
        $result = $this->db->query($sql);
        
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row['category'];
        }
        
        return $categories;
    }
    
    public function decodeOptions($optionsJson) {
        if (empty($optionsJson)) {
            return [];
        }
        
        $options = json_decode($optionsJson, true);
        return is_array($options) ? $options : [];
    }
}
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?php echo $title; ?></h1>
        <a href="<?php echo BASE_URL; ?>/settings" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> กลับ
        </a>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION['success']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $_SESSION['error']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <form method="POST" action="<?php echo BASE_URL; ?>/settings/update">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?php echo $title; ?></h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if (empty($settings)): ?>
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> ยังไม่มีการตั้งค่าในหมวดหมู่นี้
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($settings as $setting): ?>
                        <div class="col-md-6 mb-3">
                            <?php echo renderSettingField($setting); ?>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php if (!empty($settings)): ?>
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="<?php echo BASE_URL; ?>/settings" class="btn btn-secondary">ยกเลิก</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> บันทึกการตั้งค่า
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php 
// ฟังก์ชันสำหรับแสดงฟิลด์ตั้งค่า (เหมือนใน index.php)
function renderSettingField($setting) {
    $fieldId = 'setting_' . $setting['key'];
    $options = json_decode($setting['options'] ?? '[]', true) ?: [];
    
    $html = '<div class="mb-3">';
    $html .= '<label for="' . $fieldId . '" class="form-label">';
    $html .= htmlspecialchars($setting['label']);
    if ($setting['is_public'] == 1) {
        $html .= ' <span class="badge bg-info">สาธารณะ</span>';
    }
    $html .= '</label>';
    
    switch ($setting['type']) {
        case 'textarea':
            $html .= '<textarea class="form-control" id="' . $fieldId . '" name="' . $fieldId . '" rows="3">';
            $html .= htmlspecialchars($setting['value'] ?? '');
            $html .= '</textarea>';
            break;
            
        case 'number':
            $html .= '<input type="number" class="form-control" id="' . $fieldId . '" name="' . $fieldId . '" ';
            $html .= 'value="' . htmlspecialchars($setting['value'] ?? '') . '">';
            break;
            
        case 'email':
            $html .= '<input type="email" class="form-control" id="' . $fieldId . '" name="' . $fieldId . '" ';
            $html .= 'value="' . htmlspecialchars($setting['value'] ?? '') . '">';
            break;
            
        case 'password':
            $html .= '<input type="password" class="form-control" id="' . $fieldId . '" name="' . $fieldId . '" ';
            $html .= 'value="' . htmlspecialchars($setting['value'] ?? '') . '">';
            break;
            
        case 'select':
            $html .= '<select class="form-select" id="' . $fieldId . '" name="' . $fieldId . '">';
            foreach ($options as $option) {
                $selected = ($setting['value'] == $option) ? 'selected' : '';
                $html .= '<option value="' . htmlspecialchars($option) . '" ' . $selected . '>';
                $html .= htmlspecialchars($option) . '</option>';
            }
            $html .= '</select>';
            break;
            
        case 'checkbox':
            $checked = ($setting['value'] == '1') ? 'checked' : '';
            $html .= '<div class="form-check form-switch">';
            $html .= '<input type="hidden" name="' . $fieldId . '" value="0">';
            $html .= '<input class="form-check-input" type="checkbox" role="switch" ';
            $html .= 'id="' . $fieldId . '" name="' . $fieldId . '" value="1" ' . $checked . '>';
            $html .= '<label class="form-check-label" for="' . $fieldId . '">เปิดใช้งาน</label>';
            $html .= '</div>';
            break;
            
        case 'radio':
            foreach ($options as $option) {
                $checked = ($setting['value'] == $option) ? 'checked' : '';
                $radioId = $fieldId . '_' . $option;
                $html .= '<div class="form-check">';
                $html .= '<input class="form-check-input" type="radio" ';
                $html .= 'id="' . $radioId . '" name="' . $fieldId . '" value="' . htmlspecialchars($option) . '" ' . $checked . '>';
                $html .= '<label class="form-check-label" for="' . $radioId . '">' . htmlspecialchars($option) . '</label>';
                $html .= '</div>';
            }
            break;
            
        case 'text':
        default:
            $html .= '<input type="text" class="form-control" id="' . $fieldId . '" name="' . $fieldId . '" ';
            $html .= 'value="' . htmlspecialchars($setting['value'] ?? '') . '">';
            break;
    }
    
    if (!empty($setting['description'])) {
        $html .= '<div class="form-text">' . htmlspecialchars($setting['description']) . '</div>';
    }
    
    $html .= '</div>';
    return $html;
}
?>
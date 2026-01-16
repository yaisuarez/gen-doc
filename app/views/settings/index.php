<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>ตั้งค่าระบบ</h1>
        <div>
            <a href="<?php echo BASE_URL; ?>/settings/create" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> เพิ่มการตั้งค่า
            </a>
        </div>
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
    
    <!-- เมนูหมวดหมู่ -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="nav nav-pills nav-fill" id="settingsTab" role="tablist">
                        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">
                            <i class="bi bi-gear-wide-connected"></i> ทั้งหมด
                        </button>
                        <button class="nav-link" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button">
                            <i class="bi bi-house-door"></i> ทั่วไป
                        </button>
                        <button class="nav-link" id="user-tab" data-bs-toggle="tab" data-bs-target="#user" type="button">
                            <i class="bi bi-people"></i> ผู้ใช้
                        </button>
                        <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button">
                            <i class="bi bi-shield-check"></i> ความปลอดภัย
                        </button>
                        <button class="nav-link" id="email-tab" data-bs-toggle="tab" data-bs-target="#email" type="button">
                            <i class="bi bi-envelope"></i> อีเมล
                        </button>
                        <button class="nav-link" id="system-tab" data-bs-toggle="tab" data-bs-target="#system" type="button">
                            <i class="bi bi-cpu"></i> ระบบ
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ฟอร์มตั้งค่าทั้งหมด -->
    <form method="POST" action="<?php echo BASE_URL; ?>/settings/update">
        <div class="tab-content" id="settingsTabContent">
            <!-- ทั้งหมด -->
            <div class="tab-pane fade show active" id="all" role="tabpanel">
                <?php foreach ($settingsByCategory as $category => $settings): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <?php 
                                $categoryNames = [
                                    'general' => 'ทั่วไป',
                                    'user' => 'ผู้ใช้',
                                    'security' => 'ความปลอดภัย',
                                    'email' => 'อีเมล',
                                    'system' => 'ระบบ'
                                ];
                                echo $categoryNames[$category] ?? ucfirst($category); 
                                ?>
                                <span class="badge bg-light text-dark"><?php echo count($settings); ?></span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php foreach ($settings as $setting): ?>
                                <div class="col-md-6 mb-3">
                                    <?php echo renderSettingField($setting); ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- แต่ละหมวดหมู่ -->
            <?php foreach ($categories as $category): ?>
            <div class="tab-pane fade" id="<?php echo $category; ?>" role="tabpanel">
                <?php if (isset($settingsByCategory[$category])): ?>
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <?php 
                                $categoryNames = [
                                    'general' => 'ทั่วไป',
                                    'user' => 'ผู้ใช้',
                                    'security' => 'ความปลอดภัย',
                                    'email' => 'อีเมล',
                                    'system' => 'ระบบ'
                                ];
                                echo $categoryNames[$category] ?? ucfirst($category); 
                                ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php foreach ($settingsByCategory[$category] as $setting): ?>
                                <div class="col-md-6 mb-3">
                                    <?php echo renderSettingField($setting); ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> ยังไม่มีการตั้งค่าในหมวดหมู่นี้
                    </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- ปุ่มบันทึก -->
        <div class="card mt-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="<?php echo BASE_URL; ?>/dashboard" class="btn btn-secondary">ยกเลิก</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> บันทึกการตั้งค่าทั้งหมด
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php 
// ฟังก์ชันสำหรับแสดงฟิลด์ตั้งค่า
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

<!-- Script สำหรับ Tab -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // เก็บ tab ที่ active ไว้ใน sessionStorage
    const tabEl = document.querySelector('#settingsTab button[data-bs-target="#all"]');
    const tab = new bootstrap.Tab(tabEl);
    
    document.querySelectorAll('#settingsTab button').forEach(button => {
        button.addEventListener('click', function() {
            const target = this.getAttribute('data-bs-target');
            sessionStorage.setItem('activeSettingsTab', target);
        });
    });
    
    // คืนค่า tab ที่เคยเลือกไว้
    const activeTab = sessionStorage.getItem('activeSettingsTab');
    if (activeTab) {
        const tabTrigger = document.querySelector(`#settingsTab button[data-bs-target="${activeTab}"]`);
        if (tabTrigger) {
            const tab = new bootstrap.Tab(tabTrigger);
            tab.show();
        }
    }
});
</script>
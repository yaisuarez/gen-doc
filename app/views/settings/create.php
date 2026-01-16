<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">เพิ่มการตั้งค่าใหม่</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>/settings/store">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="key" class="form-label">Key *</label>
                            <input type="text" class="form-control" id="key" name="key" 
                                   placeholder="site_name, admin_email, etc." required>
                            <div class="form-text">ใช้ภาษาอังกฤษตัวพิมพ์เล็กและ underscore (_) เท่านั้น</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="value" class="form-label">ค่าเริ่มต้น</label>
                            <input type="text" class="form-control" id="value" name="value">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="label" class="form-label">ชื่อแสดงผล *</label>
                            <input type="text" class="form-control" id="label" name="label" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">หมวดหมู่</label>
                            <select class="form-select" id="category" name="category">
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>">
                                    <?php 
                                    $categoryNames = [
                                        'general' => 'ทั่วไป',
                                        'user' => 'ผู้ใช้',
                                        'security' => 'ความปลอดภัย',
                                        'email' => 'อีเมล',
                                        'system' => 'ระบบ'
                                    ];
                                    echo $categoryNames[$cat] ?? ucfirst($cat); 
                                    ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">คำอธิบาย</label>
                        <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="type" class="form-label">ประเภท</label>
                            <select class="form-select" id="type" name="type">
                                <option value="text">Text</option>
                                <option value="textarea">Textarea</option>
                                <option value="number">Number</option>
                                <option value="email">Email</option>
                                <option value="password">Password</option>
                                <option value="select">Select</option>
                                <option value="checkbox">Checkbox</option>
                                <option value="radio">Radio</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="order" class="form-label">ลำดับ</label>
                            <input type="number" class="form-control" id="order" name="order" value="0">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">การมองเห็น</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_public" name="is_public" value="1">
                                <label class="form-check-label" for="is_public">
                                    สาธารณะ (สามารถอ่านได้โดยผู้ใช้ทั่วไป)
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3" id="options-container" style="display: none;">
                        <label for="options" class="form-label">Options (สำหรับ Select/Radio)</label>
                        <textarea class="form-control" id="options" name="options" rows="3" 
                                  placeholder='["option1", "option2", "option3"]'></textarea>
                        <div class="form-text">กรอกเป็น JSON array เช่น ["option1", "option2", "option3"]</div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle"></i> คำแนะนำ</h6>
                        <ul class="mb-0">
                            <li>Key ต้องไม่ซ้ำกับที่มีอยู่แล้ว</li>
                            <li>เลือกประเภทให้เหมาะสมกับข้อมูลที่จะเก็บ</li>
                            <li>ลำดับใช้สำหรับการเรียงแสดงผล</li>
                            <li>การตั้งค่าสาธารณะสามารถอ่านได้โดยผู้ใช้ทั่วไป</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?php echo BASE_URL; ?>/settings" class="btn btn-secondary">ย้อนกลับ</a>
                        <button type="submit" class="btn btn-primary">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('type').addEventListener('change', function() {
    const type = this.value;
    const optionsContainer = document.getElementById('options-container');
    
    if (type === 'select' || type === 'radio') {
        optionsContainer.style.display = 'block';
    } else {
        optionsContainer.style.display = 'none';
    }
});
</script>
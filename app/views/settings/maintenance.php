<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">โหมดซ่อมบำรุง</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo BASE_URL; ?>/settings/maintenance">
                        <div class="alert alert-warning">
                            <h5><i class="bi bi-exclamation-triangle"></i> คำเตือน</h5>
                            <p class="mb-0">
                                เมื่อเปิดโหมดซ่อมบำรุง ผู้ใช้ทั่วไปจะไม่สามารถเข้าถึงระบบได้ 
                                ยกเว้นผู้ดูแลระบบ
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" 
                                       id="maintenance_mode" name="enable" 
                                       <?php echo $maintenanceMode == '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="maintenance_mode">
                                    <strong>เปิดโหมดซ่อมบำรุง</strong>
                                </label>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">ข้อความแสดงผล</label>
                            <textarea class="form-control" id="message" name="message" rows="4"><?php 
                                echo htmlspecialchars($maintenanceMessage); 
                            ?></textarea>
                            <div class="form-text">ข้อความนี้จะแสดงให้ผู้ใช้ทั่วไปเห็นเมื่อเข้าถึงระบบ</div>
                        </div>
                        
                        <div class="alert alert-info">
                            <h6><i class="bi bi-info-circle"></i> ข้อมูล</h6>
                            <ul class="mb-0">
                                <li>ผู้ดูแลระบบสามารถเข้าถึงระบบได้ปกติ</li>
                                <li>ผู้ใช้ทั่วไปจะเห็นข้อความที่กำหนดเท่านั้น</li>
                                <li>เหมาะสำหรับการอัปเดตระบบหรือแก้ไขข้อผิดพลาดสำคัญ</li>
                            </ul>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="<?php echo BASE_URL; ?>/settings" class="btn btn-secondary">ย้อนกลับ</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> บันทึกการตั้งค่า
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
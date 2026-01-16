<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">เพิ่มกลุ่มใหม่</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>/groups/store">
                    <div class="mb-3">
                        <label for="name" class="form-label">ชื่อกลุ่ม *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               placeholder="เช่น ผู้จัดการ, พนักงานขาย, ผู้ดูแลระบบ" required>
                        <div class="form-text">ชื่อกลุ่มต้องไม่ซ้ำกับที่มีอยู่แล้ว</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">คำอธิบาย</label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="3" placeholder="อธิบายหน้าที่หรือบทบาทของกลุ่ม"></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle"></i> ข้อมูลเพิ่มเติม</h6>
                        <p class="mb-0">กลุ่มระบบที่สร้างโดยอัตโนมัติ:</p>
                        <ul class="mb-0">
                            <li><strong>Administrator</strong> - ผู้ดูแลระบบ มีสิทธิ์ทั้งหมด</li>
                            <li><strong>User</strong> - ผู้ใช้ทั่วไป มีสิทธิ์พื้นฐาน</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?php echo BASE_URL; ?>/groups" class="btn btn-secondary">ย้อนกลับ</a>
                        <button type="submit" class="btn btn-primary">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
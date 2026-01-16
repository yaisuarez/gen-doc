<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">เพิ่มสิทธิ์ใหม่</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>/permissions/store">
                    <div class="mb-3">
                        <label for="name" class="form-label">ชื่อสิทธิ์ (Name) *</label>
                        <input type="text" class="form-control" id="name" name="name"
                            placeholder="เช่น user_create, content_read" required>
                        <div class="form-text">
                            ใช้รูปแบบ: resource_operation (เช่น user_create, content_update)
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="display_name" class="form-label">ชื่อแสดงผล *</label>
                        <input type="text" class="form-control" id="display_name" name="display_name"
                            placeholder="เช่น สร้างผู้ใช้, อ่านเนื้อหา" required>
                    </div>

                    <div class="mb-3">
                        <label for="operation" class="form-label">Operation</label>
                        <select class="form-select" id="operation" name="operation">
                            <option value="create">Create (สร้าง)</option>
                            <option value="read">Read (อ่าน)</option>
                            <option value="update">Update (แก้ไข)</option>
                            <option value="delete">Delete (ลบ)</option>
                            <option value="manage">Manage (จัดการ)</option>
                        </select>
                    </div>

                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle"></i> คำแนะนำ</h6>
                        <ul class="mb-0">
                            <li>ชื่อสิทธิ์ควรเป็นภาษาอังกฤษตัวพิมพ์เล็กและใช้ underscore (_) คั่น</li>
                            <li>Operation ระบุประเภทของการดำเนินการ</li>
                            <li>ตัวอย่าง: user_create, content_update, settings_manage</li>
                        </ul>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo BASE_URL; ?>/permissions/manage" class="btn btn-secondary">ย้อนกลับ</a>
                        <button type="submit" class="btn btn-primary">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">แก้ไขสิทธิ์: <?php echo htmlspecialchars($permission['display_name']); ?></h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>/permissions/update/<?php echo $permission['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">ชื่อสิทธิ์</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($permission['name']); ?>" disabled>
                        <div class="form-text">ไม่สามารถแก้ไขชื่อสิทธิ์ได้</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="display_name" class="form-label">ชื่อแสดงผล *</label>
                        <input type="text" class="form-control" id="display_name" name="display_name" 
                               value="<?php echo htmlspecialchars($permission['display_name']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="operation" class="form-label">Operation</label>
                        <select class="form-select" id="operation" name="operation">
                            <option value="create" <?php echo $permission['operation'] == 'create' ? 'selected' : ''; ?>>Create (สร้าง)</option>
                            <option value="read" <?php echo $permission['operation'] == 'read' ? 'selected' : ''; ?>>Read (อ่าน)</option>
                            <option value="update" <?php echo $permission['operation'] == 'update' ? 'selected' : ''; ?>>Update (แก้ไข)</option>
                            <option value="delete" <?php echo $permission['operation'] == 'delete' ? 'selected' : ''; ?>>Delete (ลบ)</option>
                            <option value="manage" <?php echo $permission['operation'] == 'manage' ? 'selected' : ''; ?>>Manage (จัดการ)</option>
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?php echo BASE_URL; ?>/permissions/manage" class="btn btn-secondary">ย้อนกลับ</a>
                        <button type="submit" class="btn btn-primary">อัปเดต</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
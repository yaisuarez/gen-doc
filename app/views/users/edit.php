<?php
$active_menu = 'users';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-pencil me-2"></i>แก้ไขผู้ใช้
                </h5>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?php echo $_SESSION['error']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <form action="<?php echo BASE_URL; ?>/users/update/<?php echo $user['id']; ?>" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">ชื่อผู้ใช้ *</label>
                            <input type="text" class="form-control" id="username" name="username" 
                                   value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="fullname" class="form-label">ชื่อ-นามสกุล *</label>
                            <input type="text" class="form-control" id="fullname" name="fullname" 
                                   value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">อีเมล *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    
                    <!-- แสดงเฉพาะ admin -->
                    <?php if (Session::get('group_id') == 1): ?>
                        <div class="mb-3">
                            <label for="group_id" class="form-label">กลุ่ม</label>
                            <select class="form-select" id="group_id" name="group_id">
                                <?php foreach ($groups as $group): ?>
                                    <option value="<?php echo $group['id']; ?>" 
                                        <?php echo $user['group_id'] == $group['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($group['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">สถานะ</label>
                            <select class="form-select" id="status" name="status">
                                <option value="1" <?php echo $user['status'] == 1 ? 'selected' : ''; ?>>ใช้งาน</option>
                                <option value="0" <?php echo $user['status'] == 0 ? 'selected' : ''; ?>>ระงับ</option>
                            </select>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="group_id" value="<?php echo $user['group_id']; ?>">
                        <input type="hidden" name="status" value="<?php echo $user['status']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">รหัสผ่านใหม่</label>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="เว้นว่างไว้หากไม่ต้องการเปลี่ยนรหัสผ่าน">
                        <small class="text-muted">กรอกเฉพาะเมื่อต้องการเปลี่ยนรหัสผ่าน</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">ยืนยันรหัสผ่านใหม่</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?php echo BASE_URL; ?>/users" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>ย้อนกลับ
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>บันทึกการแก้ไข
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Password match validation
        $('#password, #confirm_password').on('keyup', function() {
            if ($('#password').val() !== '') {
                if ($('#password').val() !== $('#confirm_password').val()) {
                    $('#confirm_password').addClass('is-invalid');
                    $('#confirm_password').removeClass('is-valid');
                } else {
                    $('#confirm_password').removeClass('is-invalid');
                    $('#confirm_password').addClass('is-valid');
                }
            } else {
                $('#confirm_password').removeClass('is-invalid is-valid');
            }
        });
    });
</script>
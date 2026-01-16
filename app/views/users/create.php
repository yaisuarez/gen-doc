<div class="container-fluid">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <!-- Navigation content from Dashboard -->
    </nav>

    <div class="container-fluid mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>เพิ่มผู้ใช้ใหม่</h4>
                    </div>
                    <div class="card-body">
                        <!-- แสดงข้อความแจ้งเตือน -->
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $_SESSION['error'];
                                unset($_SESSION['error']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="/besttelecom/users/store" id="createUserForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ชื่อผู้ใช้ *</label>
                                    <input type="text" name="username" class="form-control" required
                                        autocomplete="username">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">อีเมล *</label>
                                    <input type="email" name="email" class="form-control" required
                                        autocomplete="email">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">รหัสผ่าน *</label>
                                    <input type="password" name="password" class="form-control" required
                                        autocomplete="new-password"
                                        minlength="8">
                                    <div class="form-text">รหัสผ่านต้องมีความยาวอย่างน้อย 8 ตัวอักษร</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ยืนยันรหัสผ่าน *</label>
                                    <input type="password" name="confirm_password" class="form-control" required
                                        autocomplete="new-password">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ชื่อ-สกุล</label>
                                    <input type="text" name="fullname" class="form-control"
                                        autocomplete="name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">กลุ่มผู้ใช้</label>
                                    <select name="group_id" class="form-select" required>
                                        <option value="">-- กรุณาเลือกกลุ่ม --</option>
                                        <?php foreach ($groups as $group): ?>
                                            <option value="<?php echo $group['id']; ?>"
                                                <?php echo (isset($user) && $user['group_id'] == $group['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($group['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="status" value="1" checked
                                        id="statusCheck">
                                    <label class="form-check-label" for="statusCheck">
                                        เปิดใช้งานบัญชี
                                    </label>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/besttelecom/users" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>กลับ
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>บันทึก
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ตรวจสอบความถูกต้องของรหัสผ่านก่อนส่งฟอร์ม
    document.getElementById('createUserForm').addEventListener('submit', function(e) {
        const password = document.querySelector('input[name="password"]').value;
        const confirmPassword = document.querySelector('input[name="confirm_password"]').value;

        // ตรวจสอบความยาวรหัสผ่าน
        if (password.length < 8) {
            e.preventDefault();
            alert('รหัสผ่านต้องมีความยาวอย่างน้อย 8 ตัวอักษร');
            return false;
        }

        // ตรวจสอบว่ารหัสผ่านตรงกันหรือไม่
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('รหัสผ่านไม่ตรงกัน กรุณาตรวจสอบอีกครั้ง');
            return false;
        }

        return true;
    });

    // แสดง/ซ่อนรหัสผ่าน (optional feature)
    function togglePasswordVisibility(fieldId) {
        const field = document.getElementById(fieldId);
        const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
        field.setAttribute('type', type);
    }
</script>
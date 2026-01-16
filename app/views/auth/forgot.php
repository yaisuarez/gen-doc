<?php

/**
 * Forgot Password View File
 */
?>

<div class="auth-card">
    <!-- Logo & Header -->
    <div class="auth-header">
        <div class="auth-logo-container">
            <div class="auth-logo-icon">
                <i class="fas fa-key"></i>
            </div>
            <div class="auth-logo-text">
                <h1 class="auth-logo-title">ลืมรหัสผ่าน</h1>
                <div class="auth-logo-subtitle">กู้คืนรหัสผ่านของคุณ</div>
            </div>
        </div>
        <p class="auth-welcome-text">กรอกอีเมลเพื่อรับลิงก์กู้คืนรหัสผ่าน</p>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="auth-alert auth-alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i>
            <?php echo htmlspecialchars($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="ปิด"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="auth-alert auth-alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        ระบบกู้คืนรหัสผ่านกำลังอยู่ในระหว่างการพัฒนา
    </div>

    <div class="text-center mt-4">
        <a href="<?php echo baseUrl('/auth/login'); ?>" class="auth-btn-primary">
            <i class="fas fa-sign-in-alt"></i>
            กลับไปหน้าเข้าสู่ระบบ
        </a>
    </div>
</div>
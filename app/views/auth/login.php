<?php
// ใช้ layout พิเศษสำหรับ login
$layout = 'auth';
?>

<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-md-8 col-lg-6 col-xl-5">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <!-- Logo -->
                    <div class="text-center mb-5">
                        <div class="bg-primary rounded-circle p-3 d-inline-block mb-3">
                            <i class="bi bi-telephone-fill text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h2 class="fw-bold text-primary">BestTelecom</h2>
                        <p class="text-muted">ระบบบริหารจัดการ</p>
                    </div>

                    <!-- Messages -->
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?php echo $_SESSION['error']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle me-2"></i>
                            <?php echo $_SESSION['success']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['success']); ?>
                    <?php endif; ?>

                    <!-- Login Form -->
                    <form method="POST" action="<?php echo BASE_URL; ?>/login">
                        <div class="mb-4">
                            <label for="username" class="form-label fw-bold">
                                <i class="bi bi-person me-2"></i>ชื่อผู้ใช้หรืออีเมล
                            </label>
                            <input type="text"
                                class="form-control form-control-lg"
                                id="username"
                                name="username"
                                placeholder="กรอกชื่อผู้ใช้หรืออีเมล"
                                required
                                autofocus>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold">
                                <i class="bi bi-lock me-2"></i>รหัสผ่าน
                            </label>
                            <input type="password"
                                class="form-control form-control-lg"
                                id="password"
                                name="password"
                                placeholder="กรอกรหัสผ่าน"
                                required>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                                <label class="form-check-label" for="remember">
                                    จดจำฉัน
                                </label>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-box-arrow-in-right me-2"></i>เข้าสู่ระบบ
                            </button>
                        </div>
                    </form>

                    <!-- Additional Links -->
                    <div class="text-center mt-4">
                        <a href="<?php echo BASE_URL; ?>/forgot-password" class="text-decoration-none">
                            <i class="bi bi-key me-1"></i>ลืมรหัสผ่าน?
                        </a>
                    </div>

                    <!-- Test Credentials -->
                    <div class="card border-info mt-4">
                        <div class="card-body p-3">
                            <h6 class="card-title text-info mb-2">
                                <i class="bi bi-info-circle me-2"></i>ข้อมูลสำหรับทดสอบ
                            </h6>
                            <div class="row">
                                <div class="col-6">
                                    <small class="d-block text-muted">ผู้ดูแลระบบ</small>
                                    <small><strong>admin</strong> / password</small>
                                </div>
                                <div class="col-6">
                                    <small class="d-block text-muted">ผู้ใช้ทั่วไป</small>
                                    <small><strong>user1</strong> / password</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="text-center mt-4 pt-3 border-top">
                        <small class="text-muted">
                            &copy; <?php echo date('Y'); ?> BestTelecom. All rights reserved.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Auto focus on username field
        $('#username').focus();

        // Prevent form resubmission
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }

        // Enter key to submit
        $('input').keypress(function(e) {
            if (e.which == 13) {
                $('form').submit();
                return false;
            }
        });
    });
</script>
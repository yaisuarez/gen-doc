<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title . ' | ' : ''; ?><?php echo site_name(); ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <!-- Additional CSS -->
    <?php echo $additional_css ?? ''; ?>
</head>

<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container-fluid">
            <!-- Sidebar Toggle -->
            <button class="navbar-toggler me-2" type="button" id="sidebarToggle">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Brand -->
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>/dashboard">
                <i class="bi bi-telephone-fill me-2"></i>
                <strong>BestTelecom</strong>
            </a>

            <!-- Right Nav Items -->
            <div class="navbar-nav ms-auto">
                <!-- Notifications -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell"></i>
                        <span class="badge bg-danger badge-number">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <h6 class="dropdown-header">การแจ้งเตือน</h6>
                        <a class="dropdown-item d-flex align-items-center" href="#">
                            <div class="me-3">
                                <div class="bg-primary rounded-circle p-2">
                                    <i class="bi bi-person-plus text-white"></i>
                                </div>
                            </div>
                            <div>
                                <span class="small text-muted">5 นาทีที่แล้ว</span>
                                <p class="mb-0">มีผู้ใช้ใหม่สมัครสมาชิก</p>
                            </div>
                        </a>
                        <a class="dropdown-item d-flex align-items-center" href="#">
                            <div class="me-3">
                                <div class="bg-success rounded-circle p-2">
                                    <i class="bi bi-check-circle text-white"></i>
                                </div>
                            </div>
                            <div>
                                <span class="small text-muted">1 ชั่วโมงที่แล้ว</span>
                                <p class="mb-0">อัปเดตระบบสำเร็จ</p>
                            </div>
                        </a>
                        <a class="dropdown-item text-center small text-primary" href="#">
                            ดูทั้งหมด
                        </a>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                        <div class="avatar me-2">
                            <?php
                            $fullname = Session::get('fullname');
                            $initial = !empty($fullname) ? strtoupper(substr($fullname, 0, 1)) : 'U';
                            ?>
                            <span class="avatar-initial bg-primary"><?php echo $initial; ?></span>
                        </div>
                        <div class="d-none d-md-block">
                            <span class="fw-bold"><?php echo htmlspecialchars($fullname); ?></span>
                            <small class="d-block text-light">
                                <?php echo Session::get('group_id') == 1 ? 'Administrator' : 'User'; ?>
                            </small>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="<?php echo BASE_URL; ?>/profile">
                            <i class="bi bi-person me-2"></i> โปรไฟล์
                        </a>
                        <a class="dropdown-item" href="<?php echo BASE_URL; ?>/settings">
                            <i class="bi bi-gear me-2"></i> ตั้งค่า
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?php echo BASE_URL; ?>/logout">
                            <i class="bi bi-box-arrow-right me-2"></i> ออกจากระบบ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h5 class="mb-0">เมนูนำทาง</h5>
        </div>
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu ?? '') == 'dashboard' ? 'active' : ''; ?>"
                        href="<?php echo BASE_URL; ?>/dashboard">
                        <i class="bi bi-speedometer2 me-2"></i>
                        <span>แดชบอร์ด</span>
                    </a>
                </li>

                <!-- Admin Only -->
                <?php if (Session::get('group_id') == 1): ?>
                    <!-- Users -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($active_menu ?? '') == 'users' ? 'active' : ''; ?>"
                            href="<?php echo BASE_URL; ?>/users">
                            <i class="bi bi-people me-2"></i>
                            <span>จัดการผู้ใช้</span>
                        </a>
                    </li>

                    <!-- Groups -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($active_menu ?? '') == 'groups' ? 'active' : ''; ?>"
                            href="<?php echo BASE_URL; ?>/groups">
                            <i class="bi bi-diagram-3 me-2"></i>
                            <span>จัดการกลุ่ม</span>
                        </a>
                    </li>

                    <!-- Permissions -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($active_menu ?? '') == 'permissions' ? 'active' : ''; ?>"
                            href="<?php echo BASE_URL; ?>/permissions">
                            <i class="bi bi-shield-check me-2"></i>
                            <span>สิทธิ์การใช้งาน</span>
                        </a>
                    </li>

                    <!-- Activity Logs -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($active_menu ?? '') == 'activity-logs' ? 'active' : ''; ?>"
                            href="<?php echo BASE_URL; ?>/activity-logs">
                            <i class="bi bi-clock-history me-2"></i>
                            <span>บันทึกกิจกรรม</span>
                        </a>
                    </li>

                    <!-- Settings -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($active_menu ?? '') == 'settings' ? 'active' : ''; ?>"
                            href="<?php echo BASE_URL; ?>/settings">
                            <i class="bi bi-gear me-2"></i>
                            <span>ตั้งค่าระบบ</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Reports -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu ?? '') == 'reports' ? 'active' : ''; ?>"
                        href="<?php echo BASE_URL; ?>/reports">
                        <i class="bi bi-graph-up me-2"></i>
                        <span>รายงาน</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Sidebar Footer -->
        <div class="sidebar-footer mt-auto">
            <div class="small text-muted px-3">
                เวอร์ชัน 1.0.0
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container-fluid pt-4">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/dashboard">หน้าแรก</a></li>
                    <li class="breadcrumb-item active"><?php echo $title ?? 'แดชบอร์ด'; ?></li>
                </ol>
            </nav>

            <!-- Page Content -->
            <?php echo $content; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-light border-top">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span class="text-muted">
                        &copy; 2026 <strong>BestTelecom</strong>. All rights reserved.
                    </span>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="text-muted">
                        เวลาเซิร์ฟเวอร์: <?php echo date('d/m/Y H:i:s'); ?>
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- ในส่วนท้ายของ body -->
    <!-- jQuery ต้องมาก่อน -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Custom JS -->
    <script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>

    <!-- Additional JS -->
    <?php echo $additional_js ?? ''; ?>

    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;"></div>
</body>

</html>
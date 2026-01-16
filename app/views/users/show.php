<div class="container-fluid">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <!-- Navigation content from Dashboard -->
    </nav>

    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2><i class="fas fa-user me-2"></i>ข้อมูลผู้ใช้</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/besttelecom/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="/besttelecom/users">ผู้ใช้</a></li>
                        <li class="breadcrumb-item active">ดูข้อมูล</li>
                    </ol>
                </nav>
            </div>
            <a href="/besttelecom/users" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>กลับ
            </a>
        </div>

        <!-- แสดงข้อความแจ้งเตือน -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0"><i class="fas fa-id-card me-2"></i>ข้อมูลผู้ใช้: <?php echo htmlspecialchars($user['username'] ?? ''); ?></h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-4 text-center">
                                <div class="mb-3">
                                    <div class="avatar-circle bg-primary text-white d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 100px; height: 100px; font-size: 2rem;">
                                        <?php echo strtoupper(substr($user['username'] ?? '', 0, 1)); ?>
                                    </div>
                                </div>
                                <div>
                                    <span class="badge bg-<?php echo ($user['status'] ?? 0) == 1 ? 'success' : 'danger'; ?> fs-6">
                                        <?php echo ($user['status'] ?? 0) == 1 ? 'เปิดใช้งาน' : 'ปิดใช้งาน'; ?>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted">ชื่อผู้ใช้</label>
                                        <p class="form-control-plaintext fs-5"><?php echo htmlspecialchars($user['username'] ?? ''); ?></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted">อีเมล</label>
                                        <p class="form-control-plaintext fs-5"><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted">ชื่อ-สกุล</label>
                                        <p class="form-control-plaintext fs-5"><?php echo htmlspecialchars($user['fullname'] ?? '-'); ?></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted">กลุ่มผู้ใช้</label>
                                        <p>
                                            <span class="badge bg-secondary fs-6">
                                                <?php
                                                $group_name = $user['group_name'] ?? 'ไม่ระบุ';
                                                if (empty($group_name) || $group_name === NULL) {
                                                    // ถ้าไม่มี group_name ให้แสดงตาม group_id
                                                    switch ($user['group_id'] ?? 0) {
                                                        case 1:
                                                            echo 'Administrator';
                                                            break;
                                                        case 2:
                                                            echo 'Manager';
                                                            break;
                                                        case 3:
                                                            echo 'User';
                                                            break;
                                                        case 4:
                                                            echo 'Editor';
                                                            break;
                                                        case 9:
                                                            echo 'Administrator (ID 9)';
                                                            break;
                                                        default:
                                                            echo 'ไม่ระบุ (ID: ' . ($user['group_id'] ?? 'N/A') . ')';
                                                    }
                                                } else {
                                                    echo htmlspecialchars($group_name);
                                                }
                                                ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted">สร้างเมื่อ</label>
                                        <p class="form-control-plaintext">
                                            <?php
                                            if (!empty($user['created_at'])) {
                                                echo date('d/m/Y H:i', strtotime($user['created_at']));
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted">อัพเดทล่าสุด</label>
                                        <p class="form-control-plaintext">
                                            <?php
                                            if (!empty($user['updated_at']) && $user['updated_at'] !== '0000-00-00 00:00:00') {
                                                echo date('d/m/Y H:i', strtotime($user['updated_at']));
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <div>
                                <a href="/besttelecom/users/edit/<?php echo $user['id']; ?>" class="btn btn-warning">
                                    <i class="fas fa-edit me-2"></i>แก้ไขข้อมูล
                                </a>
                            </div>
                            <div>
                                <?php if ($user['id'] != ($_SESSION['user_id'] ?? 0)): ?>
                                    <button onclick="confirmDelete(<?php echo $user['id']; ?>)" class="btn btn-danger">
                                        <i class="fas fa-trash me-2"></i>ลบผู้ใช้
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-secondary" disabled title="ไม่สามารถลบบัญชีตัวเองได้">
                                        <i class="fas fa-trash me-2"></i>ลบผู้ใช้
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(userId) {
        if (confirm('คุณแน่ใจที่จะลบผู้ใช้นี้?')) {
            window.location.href = '/besttelecom/users/delete/' + userId;
        }
    }
</script>
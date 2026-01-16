<?php if (!isset($group)) {
    header('Location: /besttelecom/groups');
    exit();
} ?>

<div class="container-fluid">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <!-- Navigation content from Dashboard -->
    </nav>

    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2><i class="fas fa-users me-2"></i>รายละเอียดกลุ่มผู้ใช้</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/besttelecom/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="/besttelecom/groups">กลุ่มผู้ใช้</a></li>
                        <li class="breadcrumb-item active">รายละเอียด</li>
                    </ol>
                </nav>
            </div>
            <a href="/besttelecom/groups" class="btn btn-secondary">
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

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>ข้อมูลกลุ่ม</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-muted">ชื่อกลุ่ม</label>
                            <p class="form-control-plaintext fs-5"><?php echo htmlspecialchars($group['name'] ?? ''); ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted">คำอธิบาย</label>
                            <p class="form-control-plaintext"><?php echo htmlspecialchars($group['description'] ?? '-'); ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted">รหัสกลุ่ม</label>
                            <p class="form-control-plaintext"><?php echo $group['id']; ?></p>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <a href="/besttelecom/groups/edit/<?php echo $group['id']; ?>" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>แก้ไขกลุ่ม
                            </a>
                            <button onclick="confirmDelete(<?php echo $group['id']; ?>, '<?php echo htmlspecialchars($group['name'] ?? ''); ?>')"
                                class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>ลบกลุ่ม
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user-friends me-2"></i>สมาชิกในกลุ่ม (<?php echo count($users ?? []); ?> คน)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($users)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>ชื่อผู้ใช้</th>
                                            <th>อีเมล</th>
                                            <th>ชื่อ-สกุล</th>
                                            <th>สถานะ</th>
                                            <th>เข้าร่วมเมื่อ</th>
                                            <th>จัดการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $user): ?>
                                            <tr>
                                                <td><?php echo $user['id']; ?></td>
                                                <td><?php echo htmlspecialchars($user['username'] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars($user['email'] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars($user['fullname'] ?? '-'); ?></td>
                                                <td>
                                                    <?php if (($user['status'] ?? 0) == 1): ?>
                                                        <span class="badge bg-success">เปิดใช้งาน</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">ปิดใช้งาน</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    if (!empty($user['created_at'])) {
                                                        echo date('d/m/Y H:i', strtotime($user['created_at']));
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="/besttelecom/users/show/<?php echo $user['id']; ?>"
                                                        class="btn btn-sm btn-outline-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">ยังไม่มีสมาชิกในกลุ่มนี้</h5>
                                <p class="text-muted">คุณสามารถเพิ่มผู้ใช้และกำหนดให้อยู่ในกลุ่มนี้ได้</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(groupId, groupName) {
        if (confirm('คุณแน่ใจที่จะลบกลุ่ม "' + groupName + '" นี้?\n\nหมายเหตุ: กลุ่มที่มีสมาชิกอยู่จะไม่สามารถลบได้')) {
            window.location.href = '/besttelecom/groups/delete/' + groupId;
        }
    }
</script>
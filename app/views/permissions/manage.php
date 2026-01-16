<?php if (!isset($permission)) {
    header('Location: /besttelecom/permissions');
    exit();
} ?>

<div class="container-fluid">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <!-- Navigation content from Dashboard -->
    </nav>
    
    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2><i class="fas fa-key me-2"></i>รายละเอียดสิทธิ์</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/besttelecom/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="/besttelecom/permissions">สิทธิ์</a></li>
                        <li class="breadcrumb-item active">รายละเอียด</li>
                    </ol>
                </nav>
            </div>
            <a href="/besttelecom/permissions" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>กลับ
            </a>
        </div>
        
        <!-- แสดงข้อความแจ้งเตือน -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>ข้อมูลสิทธิ์</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-muted">ชื่อสิทธิ์</label>
                            <p class="form-control-plaintext fs-5">
                                <code><?php echo htmlspecialchars($permission['name'] ?? ''); ?></code>
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-muted">ชื่อแสดง</label>
                            <p class="form-control-plaintext fs-5"><?php echo htmlspecialchars($permission['display_name'] ?? ''); ?></p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-muted">Operation</label>
                            <p>
                                <span class="badge bg-info fs-6">
                                    <?php echo htmlspecialchars($permission['operation'] ?? ''); ?>
                                </span>
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-muted">รหัสสิทธิ์</label>
                            <p class="form-control-plaintext"><?php echo $permission['id']; ?></p>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <a href="/besttelecom/permissions/edit/<?php echo $permission['id']; ?>" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>แก้ไขสิทธิ์
                            </a>
                            <button onclick="confirmDelete(<?php echo $permission['id']; ?>, '<?php echo htmlspecialchars($permission['name'] ?? ''); ?>')" 
                                    class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>ลบสิทธิ์
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>กลุ่มที่กำหนดสิทธิ์นี้ (<?php echo count($groups ?? []); ?> กลุ่ม)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($groups)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>ชื่อกลุ่ม</th>
                                            <th>คำอธิบาย</th>
                                            <th>จำนวนสิทธิ์</th>
                                            <th>จัดการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($groups as $group): ?>
                                            <tr>
                                                <td><?php echo $group['id']; ?></td>
                                                <td><?php echo htmlspecialchars($group['name'] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars($group['description'] ?? ''); ?></td>
                                                <td>
                                                    <?php
                                                    try {
                                                        $db = Database::getInstance();
                                                        $count = $db->fetch("
                                                            SELECT COUNT(*) as count FROM tbl_permission_role 
                                                            WHERE role_id = :role_id
                                                        ", ['role_id' => $group['id']]);
                                                        echo '<span class="badge bg-info">' . $count['count'] . ' สิทธิ์</span>';
                                                    } catch (Exception $e) {
                                                        echo '<span class="badge bg-secondary">N/A</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="/besttelecom/groups/view/<?php echo $group['id']; ?>" 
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
                                <h5 class="text-muted">ยังไม่มีการกำหนดสิทธิ์นี้ให้กับกลุ่มใด</h5>
                                <p class="text-muted">คุณสามารถกำหนดสิทธิ์นี้ให้กับกลุ่มได้ที่หน้าแก้ไขสิทธิ์</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(permissionId, permissionName) {
    if (confirm('คุณแน่ใจที่จะลบสิทธิ์ "' + permissionName + '" นี้?\n\nหมายเหตุ: การลบสิทธิ์จะลบการกำหนดสิทธิ์ในกลุ่มทั้งหมด')) {
        window.location.href = '/besttelecom/permissions/delete/' + permissionId;
    }
}
</script>
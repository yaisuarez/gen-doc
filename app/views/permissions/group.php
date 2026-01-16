<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>จัดการสิทธิ์ในระบบ</h1>
        <a href="<?php echo BASE_URL; ?>/permissions/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> เพิ่มสิทธิ์ใหม่
        </a>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION['success']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $_SESSION['error']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ชื่อสิทธิ์</th>
                            <th>ชื่อแสดงผล</th>
                            <th>Operation</th>
                            <th>จำนวนกลุ่มที่ใช้</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($permissions as $permission): ?>
                        <?php 
                        // นับจำนวนกลุ่มที่ใช้สิทธิ์นี้
                        $sql = "SELECT COUNT(*) as count FROM tbl_permission_role WHERE permission_id = ?";
                        $stmt = $this->db->getConnection()->prepare($sql);
                        $stmt->bind_param("i", $permission['id']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $row = $result->fetch_assoc();
                        $groupCount = $row['count'];
                        ?>
                        <tr>
                            <td><?php echo $permission['id']; ?></td>
                            <td>
                                <code><?php echo htmlspecialchars($permission['name']); ?></code>
                            </td>
                            <td><?php echo htmlspecialchars($permission['display_name']); ?></td>
                            <td>
                                <span class="badge bg-info"><?php echo $permission['operation']; ?></span>
                            </td>
                            <td>
                                <?php if ($groupCount > 0): ?>
                                    <span class="badge bg-primary"><?php echo $groupCount; ?> กลุ่ม</span>
                                <?php else: ?>
                                    <span class="text-muted">ยังไม่มีกลุ่มใช้</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo BASE_URL; ?>/permissions/edit/<?php echo $permission['id']; ?>" 
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" 
                                        onclick="confirmDelete(<?php echo $permission['id']; ?>, '<?php echo htmlspecialchars($permission['display_name']); ?>')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(permissionId, permissionName) {
    if (confirm('คุณแน่ใจว่าต้องการลบสิทธิ์ "' + permissionName + '"?')) {
        window.location.href = '<?php echo BASE_URL; ?>/permissions/delete/' + permissionId;
    }
}
</script>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>จัดการกลุ่ม</h1>
        <a href="<?php echo BASE_URL; ?>/groups/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> เพิ่มกลุ่มใหม่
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
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ชื่อกลุ่ม</th>
                        <th>คำอธิบาย</th>
                        <th>จำนวนสมาชิก</th>
                        <th>วันที่สร้าง</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($groups as $group): ?>
                    <?php 
                    // ดึงจำนวนสมาชิกในกลุ่ม
                    $userModel = new User();
                    $memberCount = count($userModel->where(['group_id' => $group['id']]));
                    ?>
                    <tr>
                        <td><?php echo $group['id']; ?></td>
                        <td>
                            <?php echo htmlspecialchars($group['name']); ?>
                            <?php if ($group['id'] == 9): ?>
                                <span class="badge bg-danger ms-2">ระบบ</span>
                            <?php elseif ($group['id'] == 11): ?>
                                <span class="badge bg-info ms-2">ระบบ</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($group['description']); ?></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>/groups/members/<?php echo $group['id']; ?>" 
                               class="text-decoration-none">
                                <?php echo $memberCount; ?> คน
                            </a>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($group['created_at'])); ?></td>
                        <td>
                            <?php if ($group['id'] != 9 && $group['id'] != 11): ?>
                                <a href="<?php echo BASE_URL; ?>/groups/edit/<?php echo $group['id']; ?>" 
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" 
                                        onclick="confirmDelete(<?php echo $group['id']; ?>, '<?php echo htmlspecialchars($group['name']); ?>')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php else: ?>
                                <span class="text-muted">ไม่สามารถแก้ไขได้</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmDelete(groupId, groupName) {
    if (confirm('คุณแน่ใจว่าต้องการลบกลุ่ม "' + groupName + '"?')) {
        window.location.href = '<?php echo BASE_URL; ?>/groups/delete/' + groupId;
    }
}
</script>
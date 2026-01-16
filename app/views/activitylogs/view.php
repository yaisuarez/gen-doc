<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>รายละเอียดบันทึกกิจกรรม</h1>
        <a href="<?php echo BASE_URL; ?>/activity-logs" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> กลับ
        </a>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">ข้อมูลบันทึกกิจกรรม</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="120">ID:</th>
                                    <td><?php echo $log['id']; ?></td>
                                </tr>
                                <tr>
                                    <th>วันที่:</th>
                                    <td><?php echo date('d/m/Y', strtotime($log['created_at'])); ?></td>
                                </tr>
                                <tr>
                                    <th>เวลา:</th>
                                    <td><?php echo date('H:i:s', strtotime($log['created_at'])); ?></td>
                                </tr>
                                <tr>
                                    <th>กิจกรรม:</th>
                                    <td>
                                        <span class="badge 
                                            <?php 
                                            $badgeClass = 'bg-secondary';
                                            if (strpos($log['action'], 'login') !== false) $badgeClass = 'bg-success';
                                            elseif (strpos($log['action'], 'logout') !== false) $badgeClass = 'bg-warning';
                                            elseif (strpos($log['action'], 'create') !== false) $badgeClass = 'bg-info';
                                            elseif (strpos($log['action'], 'update') !== false) $badgeClass = 'bg-primary';
                                            elseif (strpos($log['action'], 'delete') !== false) $badgeClass = 'bg-danger';
                                            echo $badgeClass;
                                            ?>
                                        ">
                                            <?php echo htmlspecialchars($log['action']); ?>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="120">IP Address:</th>
                                    <td><code><?php echo htmlspecialchars($log['ip_address']); ?></code></td>
                                </tr>
                                <tr>
                                    <th>ผู้ใช้:</th>
                                    <td>
                                        <?php if ($user): ?>
                                            <strong><?php echo htmlspecialchars($user['fullname']); ?></strong><br>
                                            <small class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></small><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">ไม่พบข้อมูลผู้ใช้</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <?php if (!empty($log['details'])): ?>
                    <div class="mt-3">
                        <h6>รายละเอียด:</h6>
                        <div class="card">
                            <div class="card-body bg-light">
                                <?php echo nl2br(htmlspecialchars($log['details'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">จัดการ</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?php echo BASE_URL; ?>/activity-logs/user/<?php echo $log['user_id']; ?>" 
                           class="btn btn-outline-primary">
                            <i class="bi bi-person-lines-fill"></i> ดูกิจกรรมของผู้ใช้นี้ทั้งหมด
                        </a>
                        
                        <button type="button" class="btn btn-outline-danger" 
                                onclick="confirmDelete(<?php echo $log['id']; ?>)">
                            <i class="bi bi-trash"></i> ลบบันทึกนี้
                        </button>
                    </div>
                </div>
            </div>
            
            <?php if ($user): ?>
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">ข้อมูลผู้ใช้</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px; font-size: 2rem;">
                            <?php echo strtoupper(substr($user['fullname'], 0, 1)); ?>
                        </div>
                    </div>
                    
                    <table class="table table-sm">
                        <tr>
                            <th>ชื่อ:</th>
                            <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                        </tr>
                        <tr>
                            <th>ชื่อผู้ใช้:</th>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                        </tr>
                        <tr>
                            <th>อีเมล:</th>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                        </tr>
                        <tr>
                            <th>สถานะ:</th>
                            <td>
                                <?php if ($user['status'] == 1): ?>
                                    <span class="badge bg-success">ใช้งาน</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">ระงับ</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                    
                    <div class="d-grid gap-2 mt-2">
                        <a href="<?php echo BASE_URL; ?>/users/edit/<?php echo $user['id']; ?>" 
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> แก้ไขผู้ใช้
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function confirmDelete(logId) {
    if (confirm('คุณแน่ใจว่าต้องการลบบันทึกกิจกรรมนี้?')) {
        window.location.href = '<?php echo BASE_URL; ?>/activity-logs/delete/' + logId;
    }
}
</script>
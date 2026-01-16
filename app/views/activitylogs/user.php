<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>กิจกรรมของ: <?php echo htmlspecialchars($user['fullname']); ?></h1>
            <p class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></p>
        </div>
        <div>
            <a href="<?php echo BASE_URL; ?>/activity-logs" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> กลับ
            </a>
            <a href="<?php echo BASE_URL; ?>/users/edit/<?php echo $user['id']; ?>" class="btn btn-primary">
                <i class="bi bi-pencil"></i> แก้ไขผู้ใช้
            </a>
        </div>
    </div>
    
    <!-- สถิติผู้ใช้ -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">กิจกรรมทั้งหมด</h6>
                            <h3 class="mb-0"><?php echo $activityCount; ?></h3>
                        </div>
                        <i class="bi bi-activity display-4"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">ข้อมูลผู้ใช้</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-1"><strong>ชื่อผู้ใช้:</strong></p>
                            <p><?php echo htmlspecialchars($user['username']); ?></p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>อีเมล:</strong></p>
                            <p><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>สถานะ:</strong></p>
                            <p>
                                <?php if ($user['status'] == 1): ?>
                                    <span class="badge bg-success">ใช้งาน</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">ระงับ</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ตารางกิจกรรม -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">บันทึกกิจกรรมของผู้ใช้</h5>
        </div>
        <div class="card-body">
            <?php if (empty($logs)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-activity display-4"></i>
                    <p class="mt-3">ไม่มีบันทึกกิจกรรมสำหรับผู้ใช้นี้</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="80">ID</th>
                                <th width="150">วันที่/เวลา</th>
                                <th>กิจกรรม</th>
                                <th>รายละเอียด</th>
                                <th width="120">IP Address</th>
                                <th width="80">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?php echo $log['id']; ?></td>
                                <td>
                                    <div><?php echo date('d/m/Y', strtotime($log['created_at'])); ?></div>
                                    <small class="text-muted"><?php echo date('H:i:s', strtotime($log['created_at'])); ?></small>
                                </td>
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
                                <td>
                                    <?php echo htmlspecialchars($log['details'] ?? ''); ?>
                                    <?php if (!empty($log['details']) && strlen($log['details']) > 100): ?>
                                        <br>
                                        <small>
                                            <a href="#" class="text-decoration-none" 
                                               onclick="showDetails(<?php echo $log['id']; ?>)">
                                                <i class="bi bi-chevron-down"></i> ดูทั้งหมด
                                            </a>
                                        </small>
                                        <div id="details-<?php echo $log['id']; ?>" class="d-none">
                                            <?php echo nl2br(htmlspecialchars($log['details'])); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <code><?php echo htmlspecialchars($log['ip_address']); ?></code>
                                </td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/activity-logs/view/<?php echo $log['id']; ?>" 
                                       class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function showDetails(logId) {
    const detailsDiv = document.getElementById('details-' + logId);
    if (detailsDiv.classList.contains('d-none')) {
        detailsDiv.classList.remove('d-none');
    } else {
        detailsDiv.classList.add('d-none');
    }
    return false;
}
</script>
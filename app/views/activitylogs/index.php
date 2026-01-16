<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>บันทึกกิจกรรมระบบ</h1>
        <div>
            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#cleanupModal">
                <i class="bi bi-broom"></i> ล้างข้อมูลเก่า
            </button>
            <a href="<?php echo BASE_URL; ?>/activity-logs/export?type=csv&days=30" class="btn btn-success">
                <i class="bi bi-download"></i> Export CSV
            </a>
        </div>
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
    
    <!-- สถิติ -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">กิจกรรมวันนี้</h6>
                            <h3 class="mb-0"><?php echo $todayCount; ?></h3>
                        </div>
                        <i class="bi bi-activity display-4"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">กิจกรรมยอดนิยม</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach ($topActions as $action): ?>
                        <div class="col-md-4 mb-2">
                            <div class="d-flex justify-content-between">
                                <span><?php echo htmlspecialchars($action['action']); ?></span>
                                <span class="badge bg-primary"><?php echo $action['count']; ?> ครั้ง</span>
                            </div>
                            <small class="text-muted">โดย <?php echo $action['unique_users']; ?> ผู้ใช้</small>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ฟอร์มค้นหา -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-search"></i> ค้นหาบันทึกกิจกรรม</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo BASE_URL; ?>/activity-logs" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">ค้นหา</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="ค้นหาจากกิจกรรม, รายละเอียด, ผู้ใช้...">
                </div>
                
                <div class="col-md-3">
                    <label for="action" class="form-label">กิจกรรม</label>
                    <select class="form-select" id="action" name="action">
                        <option value="">ทั้งหมด</option>
                        <?php foreach ($allActions as $act): ?>
                        <option value="<?php echo htmlspecialchars($act); ?>" 
                                <?php echo $selectedAction == $act ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($act); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="user_id" class="form-label">ผู้ใช้</label>
                    <select class="form-select" id="user_id" name="user_id">
                        <option value="">ทั้งหมด</option>
                        <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user['id']; ?>" 
                                <?php echo $selectedUserId == $user['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($user['fullname']); ?> (<?php echo htmlspecialchars($user['username']); ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label for="limit" class="form-label">แสดง</label>
                    <select class="form-select" id="limit" name="limit">
                        <option value="20" <?php echo $selectedLimit == 20 ? 'selected' : ''; ?>>20 รายการ</option>
                        <option value="50" <?php echo $selectedLimit == 50 ? 'selected' : ''; ?>>50 รายการ</option>
                        <option value="100" <?php echo $selectedLimit == 100 ? 'selected' : ''; ?>>100 รายการ</option>
                        <option value="200" <?php echo $selectedLimit == 200 ? 'selected' : ''; ?>>200 รายการ</option>
                    </select>
                </div>
                
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> ค้นหา
                    </button>
                    <a href="<?php echo BASE_URL; ?>/activity-logs" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> ล้าง
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- ตารางบันทึกกิจกรรม -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">บันทึกกิจกรรมล่าสุด</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">ID</th>
                            <th width="150">วันที่/เวลา</th>
                            <th>ผู้ใช้</th>
                            <th>กิจกรรม</th>
                            <th>รายละเอียด</th>
                            <th width="120">IP Address</th>
                            <th width="80">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-clock-history display-4"></i>
                                    <p class="mt-2">ไม่มีบันทึกกิจกรรม</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?php echo $log['id']; ?></td>
                                <td>
                                    <div><?php echo date('d/m/Y', strtotime($log['created_at'])); ?></div>
                                    <small class="text-muted"><?php echo date('H:i:s', strtotime($log['created_at'])); ?></small>
                                </td>
                                <td>
                                    <?php if ($log['user_id']): ?>
                                        <div><strong><?php echo htmlspecialchars($log['fullname'] ?? 'N/A'); ?></strong></div>
                                        <small class="text-muted">@<?php echo htmlspecialchars($log['username'] ?? 'N/A'); ?></small>
                                        <br>
                                        <a href="<?php echo BASE_URL; ?>/activity-logs/user/<?php echo $log['user_id']; ?>" 
                                           class="btn btn-sm btn-outline-primary btn-xs mt-1">
                                            <i class="bi bi-person"></i> ดูทั้งหมด
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">System</span>
                                    <?php endif; ?>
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
                                       class="btn btn-sm btn-info" title="ดูรายละเอียด">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="confirmDelete(<?php echo $log['id']; ?>)" 
                                            title="ลบ">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal ล้างข้อมูลเก่า -->
<div class="modal fade" id="cleanupModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?php echo BASE_URL; ?>/activity-logs/cleanup">
                <div class="modal-header">
                    <h5 class="modal-title">ล้างข้อมูลบันทึกกิจกรรมเก่า</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        การล้างข้อมูลนี้ไม่สามารถกู้คืนได้
                    </div>
                    
                    <div class="mb-3">
                        <label for="days" class="form-label">ล้างข้อมูลที่เก่ากว่า (วัน)</label>
                        <select class="form-select" id="days" name="days" required>
                            <option value="30">30 วัน</option>
                            <option value="60" selected>60 วัน</option>
                            <option value="90">90 วัน</option>
                            <option value="180">180 วัน</option>
                            <option value="365">1 ปี</option>
                        </select>
                        <div class="form-text">
                            เลือกจำนวนวันที่ต้องการล้างข้อมูลบันทึกกิจกรรมที่เก่ากว่า
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle"></i> คำแนะนำ</h6>
                        <ul class="mb-0">
                            <li>ควรเก็บข้อมูลอย่างน้อย 30 วันสำหรับการตรวจสอบ</li>
                            <li>ข้อมูลที่ถูกลบจะไม่สามารถกู้คืนได้</li>
                            <li>ระบบจะบันทึกกิจกรรมการล้างข้อมูลนี้</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-danger">ล้างข้อมูล</button>
                </div>
            </form>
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

function confirmDelete(logId) {
    if (confirm('คุณแน่ใจว่าต้องการลบบันทึกกิจกรรมนี้?')) {
        window.location.href = '<?php echo BASE_URL; ?>/activity-logs/delete/' + logId;
    }
}
</script>
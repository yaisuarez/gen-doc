<?php
$active_menu = 'dashboard';
?>

<div class="row">
    <!-- Stats Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card bg-gradient-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value"><?php echo $totalUsers ?? 0; ?></div>
                        <div class="stat-label">ผู้ใช้ทั้งหมด</div>
                    </div>
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="<?php echo BASE_URL; ?>/users" class="text-white text-decoration-none">
                    ดูรายละเอียด <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card bg-gradient-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value"><?php echo $activeUsers ?? 0; ?></div>
                        <div class="stat-label">ผู้ใช้ที่ใช้งาน</div>
                    </div>
                    <i class="bi bi-person-check"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <small><i class="bi bi-clock me-1"></i> อัปเดตล่าสุด</small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card bg-gradient-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value"><?php echo $totalGroups ?? 0; ?></div>
                        <div class="stat-label">กลุ่มทั้งหมด</div>
                    </div>
                    <i class="bi bi-diagram-3"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="<?php echo BASE_URL; ?>/groups" class="text-white text-decoration-none">
                    ดูรายละเอียด <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card bg-gradient-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-value"><?php echo $todayActivities ?? 0; ?></div>
                        <div class="stat-label">กิจกรรมวันนี้</div>
                    </div>
                    <i class="bi bi-activity"></i>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="<?php echo BASE_URL; ?>/activity-logs" class="text-white text-decoration-none">
                    ดูรายละเอียด <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Users -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-people me-2"></i>ผู้ใช้ล่าสุด
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover datatable">
                        <thead>
                            <tr>
                                <th>ชื่อผู้ใช้</th>
                                <th>ชื่อ-นามสกุล</th>
                                <th>อีเมล</th>
                                <th>กลุ่ม</th>
                                <th>วันที่สร้าง</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($latestUsers)): ?>
                                <?php foreach ($latestUsers as $user): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-initial avatar-sm me-2 bg-primary">
                                                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                            </div>
                                            <?php echo htmlspecialchars($user['username']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <?php if ($user['group_id'] == 1): ?>
                                            <span class="badge bg-danger">Administrator</span>
                                        <?php else: ?>
                                            <span class="badge bg-info">User</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">ไม่มีข้อมูล</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-graph-up me-2"></i>สถิติย่อ
                </h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span>ผู้ใช้ทั้งหมด</span>
                        <span class="badge bg-primary rounded-pill"><?php echo $totalUsers ?? 0; ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span>ผู้ดูแลระบบ</span>
                        <span class="badge bg-danger rounded-pill"><?php echo $adminCount ?? 0; ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span>ผู้ใช้ทั่วไป</span>
                        <span class="badge bg-info rounded-pill"><?php echo $userCount ?? 0; ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span>บันทึกกิจกรรม</span>
                        <span class="badge bg-success rounded-pill"><?php echo $activityCount ?? 0; ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-lightning me-2"></i>ดำเนินการด่วน
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?php echo BASE_URL; ?>/users/create" class="btn btn-primary">
                        <i class="bi bi-person-plus me-2"></i>เพิ่มผู้ใช้ใหม่
                    </a>
                    <a href="<?php echo BASE_URL; ?>/settings" class="btn btn-outline-primary">
                        <i class="bi bi-gear me-2"></i>ตั้งค่าระบบ
                    </a>
                    <a href="<?php echo BASE_URL; ?>/activity-logs" class="btn btn-outline-info">
                        <i class="bi bi-clock-history me-2"></i>ดูบันทึกกิจกรรม
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>จัดการสิทธิ์การใช้งาน</h1>
        <div>
            <a href="<?php echo BASE_URL; ?>/permissions/manage" class="btn btn-info">
                <i class="bi bi-gear"></i> จัดการสิทธิ์ทั้งหมด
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

    <div class="row">
        <!-- กลุ่มทั้งหมด -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-people"></i> กลุ่มทั้งหมด</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ชื่อกลุ่ม</th>
                                    <th>คำอธิบาย</th>
                                    <th>จำนวนสมาชิก</th>
                                    <th>จำนวนสิทธิ์</th>
                                    <th>จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($groups as $group): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($group['name']); ?></strong>
                                            <?php if ($group['id'] == 9): ?>
                                                <span class="badge bg-danger ms-2">Administrator</span>
                                            <?php elseif ($group['id'] == 11): ?>
                                                <span class="badge bg-info ms-2">User</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($group['description'] ?? '-'); ?></td>
                                        <td><?php echo $group['member_count']; ?> คน</td>
                                        <td><?php echo $group['permission_count']; ?> สิทธิ์</td>
                                        <td>
                                            <?php if ($group['id'] != 9): // ไม่แสดงปุ่มจัดการสำหรับ Admin 
                                            ?>
                                                <a href="<?php echo BASE_URL; ?>/permissions/group/<?php echo $group['id']; ?>"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="bi bi-shield-check"></i> จัดการสิทธิ์
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">มีสิทธิ์ทั้งหมด</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- สิทธิ์ทั้งหมดตามหมวดหมู่ -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-list-check"></i> สิทธิ์ทั้งหมดในระบบ</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($permissionsByCategory as $category => $permissions): ?>
                        <div class="mb-3">
                            <h6 class="text-uppercase text-muted">
                                <?php
                                $categoryNames = [
                                    'user' => 'ผู้ใช้',
                                    'content' => 'เนื้อหา',
                                    'settings' => 'ตั้งค่า',
                                    'group' => 'กลุ่ม',
                                    'system' => 'ระบบ',
                                    'permission' => 'สิทธิ์',
                                    'activitylog' => 'บันทึกกิจกรรม',
                                    'dashboard' => 'แดชบอร์ด',
                                    'profile' => 'โปรไฟล์'
                                ];
                                echo $categoryNames[$category] ?? $category;
                                ?>
                                <span class="badge bg-secondary"><?php echo count($permissions); ?></span>
                            </h6>
                            <div class="list-group">
                                <?php foreach ($permissions as $permission): ?>
                                    <div class="list-group-item py-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <small class="text-muted"><?php echo $permission['operation']; ?></small>
                                                <div><?php echo htmlspecialchars($permission['display_name']); ?></div>
                                            </div>
                                            <span class="badge bg-light text-dark"><?php echo $permission['name']; ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
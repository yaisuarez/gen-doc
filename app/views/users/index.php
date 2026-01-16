<?php
$active_menu = 'users';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-people me-2"></i>จัดการผู้ใช้
                </h5>
                <a href="<?php echo BASE_URL; ?>/users/create" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>เพิ่มผู้ใช้ใหม่
                </a>
            </div>

            <div class="card-body">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-2"></i>
                        <?php echo $_SESSION['success']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?php echo $_SESSION['error']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-hover datatable">
                        <thead>
                            <tr>
                                <th width="50">ID</th>
                                <th>ชื่อผู้ใช้</th>
                                <th>ชื่อ-นามสกุล</th>
                                <th>อีเมล</th>
                                <th width="100">กลุ่ม</th>
                                <th width="80">สถานะ</th>
                                <th width="150">วันที่สร้าง</th>
                                <th width="120" class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-people display-4 d-block mb-2"></i>
                                        ยังไม่มีข้อมูลผู้ใช้
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-initial avatar-sm me-2 bg-primary">
                                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                                </div>
                                                <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <?php
                                            if ($user['group_id'] == 1) {
                                                echo '<span class="badge bg-danger">Administrator</span>';
                                            } else {
                                                echo '<span class="badge bg-info">User</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($user['status'] == 1): ?>
                                                <span class="badge bg-success">ใช้งาน</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">ระงับ</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <small>
                                                <i class="bi bi-calendar me-1"></i>
                                                <?php echo date('d/m/Y', strtotime($user['created_at'])); ?><br>
                                                <i class="bi bi-clock me-1"></i>
                                                <?php echo date('H:i', strtotime($user['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="<?php echo BASE_URL; ?>/users/edit/<?php echo $user['id']; ?>"
                                                    class="btn btn-sm btn-warning"
                                                    data-bs-toggle="tooltip" title="แก้ไข">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button type="button"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="confirmDelete(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')"
                                                    data-bs-toggle="tooltip" title="ลบ">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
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
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ยืนยันการลบ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>คุณแน่ใจว่าต้องการลบผู้ใช้ <strong id="deleteUserName"></strong>?</p>
                <p class="text-danger"><small>การกระทำนี้ไม่สามารถย้อนกลับได้</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">ลบ</a>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Initialize DataTable
        $('.datatable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/th.json'
            },
            pageLength: 10,
            responsive: true,
            order: [
                [0, 'desc']
            ]
        });
    });

    // Confirm delete function
    function confirmDelete(userId, userName) {
        $('#deleteUserName').text(userName);
        $('#confirmDeleteBtn').attr('href', '<?php echo BASE_URL; ?>/users/delete/' + userId);

        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }
</script>
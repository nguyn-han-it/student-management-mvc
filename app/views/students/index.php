<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="col-md-9">

    <!-- Tiêu đề và nút thêm sinh viên -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>
            DANH SÁCH SINH VIÊN
            <?php
            if ($selected_class !== '') {
                echo "- LỚP " . htmlspecialchars(
                    $selected_class,
                    ENT_QUOTES,
                    'UTF-8'
                );
            }
            ?>
        </h4>

        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=student-create"
               class="btn btn-success">
                + Thêm sinh viên
            </a>
        <?php endif; ?>
    </div>

    <!-- ==================== PHẦN THÊM MỚI ==================== -->

    <!-- Biểu mẫu tìm kiếm sinh viên -->
  
<form method="GET" action="index.php" class="row g-2 mb-3">

    <input type="hidden" name="action" value="students">

    <!-- Ô tìm kiếm chung -->
    <div class="col-md-8">

        <input type="text"
               name="keyword"
               class="form-control"
               placeholder="Nhập họ tên, MSSV hoặc lớp học"
               value="<?= htmlspecialchars($keyword) ?>">

    </div>

    <!-- Nút tìm kiếm và đặt lại -->
    <div class="col-md-4">

        <button type="submit" class="btn btn-primary">
            Tìm kiếm
        </button>

        <a href="index.php?action=students"
           class="btn btn-secondary">
            Đặt lại
        </a>

    </div>

</form>

    <!-- Hiển thị số lượng sinh viên tìm được -->
    <p class="text-muted">
        Tìm thấy <strong><?= count($students) ?></strong> sinh viên.
    </p>

    <!-- ==================== KẾT THÚC PHẦN THÊM MỚI ==================== -->


    <!-- Bảng danh sách sinh viên -->
    <div class="table-responsive">

        <table class="table table-striped table-hover border align-middle">

            <thead class="table-dark">
                <tr>
                    <th>MSSV</th>
                    <th>Họ và Tên</th>
                    <th>Email</th>
                    <th>Lớp</th>
                    <th>Ngành</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>

            <tbody>

                <!-- Kiểm tra danh sách sinh viên -->
                <?php if (empty($students)): ?>

                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Không tìm thấy sinh viên phù hợp.
                        </td>
                    </tr>

                <?php else: ?>

                    <!-- Duyệt và hiển thị từng sinh viên -->
                    <?php foreach ($students as $st): ?>

                        <tr>

                            <!-- Mã số sinh viên -->
                            <td>
                                <strong>
                                    <?= htmlspecialchars($st->student_id) ?>
                                </strong>
                            </td>

                            <!-- Họ và tên -->
                            <td>
                                <?= htmlspecialchars($st->fullname) ?>
                            </td>

                            <!-- Email -->
                            <td>
                                <?= htmlspecialchars($st->email) ?>
                            </td>

                            <!-- Lớp học -->
                            <td>
                                <span class="badge bg-info text-dark">
                                    <?= htmlspecialchars($st->class_name) ?>
                                </span>
                            </td>

                            <!-- Ngành học -->
                            <td>
                                <?= htmlspecialchars($st->major_name) ?>
                            </td>

                            <!-- Các nút thao tác -->
                            <td class="text-center">

                                <!-- Xem thông tin sinh viên -->
                                <a href="index.php?action=student-detail&id=<?= urlencode($st->student_id) ?>"
                                   class="btn btn-info btn-sm">
                                    Xem
                                </a>

                                <!-- Chỉ Admin được sửa và xóa -->
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>

                                    <a href="index.php?action=student-edit&id=<?= urlencode($st->student_id) ?>"
                                       class="btn btn-warning btn-sm">
                                        Sửa
                                    </a>

                                    <a href="index.php?action=student-delete&id=<?= urlencode($st->student_id) ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Bạn có chắc muốn xóa sinh viên này?')">
                                        Xóa
                                    </a>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
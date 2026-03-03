<?php
// Bắt đầu một phiên làm việc (session)
session_start();

// Tải tệp cấu hình và kết nối cơ sở dữ liệu
require_once __DIR__ . '/../../src/bootstrap.php';

try {
    // Truy vấn thông tin người dùng từ cơ sở dữ liệu
    $stmt = $PDO->prepare("SELECT id, name, email, created_at, updated_at FROM users");
    $stmt->execute();

    // Lưu danh sách người dùng dưới dạng mảng đối tượng
    $userInfoList = $stmt->fetchAll(PDO::FETCH_OBJ);

} catch (PDOException $e) {
    // Hiển thị lỗi và thoát chương trình nếu xảy ra vấn đề khi kết nối
    echo "Lỗi: " . $e->getMessage();
    exit();
}

// Kiểm tra nếu yêu cầu HTTP là POST (hành động xóa)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_POST['id']; // Lấy ID người dùng từ biểu mẫu

    // Kiểm tra ID hợp lệ (là số)
    if (isset($userId) && is_numeric($userId)) {
        try {
            // Kiểm tra trạng thái khóa của tài khoản
            $stmtCheckLocked = $PDO->prepare("SELECT locked FROM users WHERE id = :id");
            $stmtCheckLocked->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmtCheckLocked->execute();
            $user = $stmtCheckLocked->fetch(PDO::FETCH_OBJ);

            if ($user && $user->locked == 0) { // Nếu tài khoản không bị khóa
                // Thực hiện xóa tài khoản khỏi cơ sở dữ liệu
                $stmt = $PDO->prepare("DELETE FROM users WHERE id = :id");
                $stmt->bindParam(':id', $userId, PDO::PARAM_INT);

                if ($stmt->execute()) {
                    // Chuyển hướng lại trang danh sách người dùng sau khi xóa thành công
                    header('Location: account.php');
                    exit();
                } else {
                    // Hiển thị lỗi nếu không thể xóa
                    echo "Lỗi khi xóa tài khoản!";
                }
            } else {
                // Hiển thị lỗi nếu tài khoản bị khóa hoặc không tồn tại
                echo "Tài khoản bị khóa hoặc không tồn tại!";
            }
        } catch (PDOException $e) {
            // Hiển thị lỗi truy vấn
            echo "Lỗi: " . $e->getMessage();
            exit();
        }
    }
}
?>



<!DOCTYPE html>
<html lang="vi">

<head>
    <!-- Cài đặt meta thông tin -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Người dùng</title>

    <!-- Thư viện CSS cho bảng và Bootstrap -->
    <link href="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />

    <style>
        /* Kiểu cho bảng hiển thị người dùng */
        table th, table td {
            text-align: center; /* Canh giữa nội dung */
        }
        table th {
            background-color: #f8f9fa; /* Màu nền tiêu đề */
        }
        .btn-custom {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem; /* Kích thước nút nhỏ hơn */
        }
    </style>
</head>

<body>
    <!-- Thanh điều hướng -->
    <?php include_once __DIR__ . '\nav.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">DANH SÁCH NGƯỜI DÙNG</h2>

        <!-- Thông tin thêm -->
        <div class="row mb-3">
            <div class="col-md-6 offset-md-3 text-center">
                <p>Đây là admin</p>
            </div>
        </div>

        <!-- Bảng hiển thị danh sách người dùng -->
        <div class="table-responsive">
            <table id="contacts" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Tên tài khoản</th>
                        <th scope="col">Email</th>
                        <th scope="col">Thời gian đăng ký</th>
                        <th scope="col">Thời gian đăng nhập gần đây</th>
                        <th scope="col">Xem chi tiết</th> 
                        <th scope="col">Thao tác</th> 
                    </tr>
                </thead>
                <tbody>
                    <!-- Duyệt danh sách người dùng để hiển thị -->
                    <?php foreach ($userInfoList as $userInfo): ?>
                        <tr>
                            <td><?= htmlspecialchars($userInfo->id) ?></td>
                            <td><?= htmlspecialchars($userInfo->name) ?></td>
                            <td><?= htmlspecialchars($userInfo->email) ?></td>
                            <td><?= htmlspecialchars($userInfo->created_at ? date('d/m/Y H:i:s', strtotime($userInfo->created_at)) : 'Chưa có') ?></td>
                            <td><?= htmlspecialchars($userInfo->updated_at ? date('d/m/Y H:i:s', strtotime($userInfo->updated_at)) : 'Chưa có') ?></td>
                            <td><a href="user_details.php?id=<?= $userInfo->id ?>" class="btn btn-info btn-sm btn-custom">Xem chi tiết</a></td>
                            <td>
                                <!-- Biểu mẫu xóa tài khoản -->
                                <form action="account.php" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?');">
                                    <input type="hidden" name="id" value="<?= $userInfo->id ?>">
                                    <button type="submit" class="btn btn-danger btn-sm btn-custom">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Nút quay lại -->
        <div class="text-center">
            <a href="dashboard.php" class="btn btn-secondary mt-3">Quay lại trang Dashboard</a>
        </div>
    </div>

    <!-- Thêm DataTables và cấu hình -->
    <script src="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.js"></script>
    <script>
        // Cấu hình DataTables
        let table = new DataTable('#contacts', {
            responsive: true,
            pagingType: 'simple_numbers'
        });
    </script>
</body>

</html>


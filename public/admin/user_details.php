<?php
// Bắt đầu phiên làm việc (session)
session_start();

// Bao gồm tệp bootstrap để khởi tạo kết nối cơ sở dữ liệu
require_once __DIR__ . '/../../src/bootstrap.php';

// Kiểm tra xem tham số 'id' có tồn tại trong URL không
if (isset($_GET['id'])) {
    // Lấy ID người dùng từ tham số URL
    $userId = $_GET['id'];
    
    try {
        // Chuẩn bị câu lệnh SQL để lấy thông tin người dùng từ cơ sở dữ liệu
        $stmt = $PDO->prepare("SELECT u.id, u.name, i.fullname, i.phone, i.address, i.years, i.avatar FROM users u LEFT JOIN info i ON u.id = i.user_id WHERE u.id = :id");
        
        // Liên kết tham số 'id' với giá trị người dùng từ URL
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        
        // Thực thi câu lệnh SQL
        $stmt->execute();
        
        // Lấy thông tin người dùng từ cơ sở dữ liệu dưới dạng đối tượng
        $userInfo = $stmt->fetch(PDO::FETCH_OBJ);

        // Kiểm tra nếu không tìm thấy thông tin người dùng
        if (!$userInfo) {
            echo "Không tìm thấy người dùng!";  // Thông báo nếu không tìm thấy người dùng
            exit();  // Dừng chương trình
        }

    } catch (PDOException $e) {
        // Nếu có lỗi trong quá trình truy vấn cơ sở dữ liệu
        echo "Lỗi: " . $e->getMessage();  // Hiển thị thông báo lỗi
        exit();  // Dừng chương trình
    }
} else {
    // Nếu không có tham số 'id' trong URL
    echo "ID người dùng không hợp lệ!";  // Thông báo lỗi
    exit();  // Dừng chương trình
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết Người dùng</title>
    <!-- Liên kết tới tệp CSS của Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        /* Các kiểu CSS để làm đẹp giao diện */
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            margin-top: 50px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
        }

        h2 {
            color: #007bff;
            margin-bottom: 20px;
        }

        .avatar {
            height: 120px;
            width: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid black;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .wrapper {
            margin-top: 30px;
        }

        .text-center {
            text-align: center;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }
        
    </style>
</head>

<body>
<?php include_once __DIR__ . '\nav.php'; ?>

<div class="container">
    <!-- Tiêu đề trang chi tiết người dùng -->
    <h2 class="text-center">Chi tiết Người dùng</h2>
    <div class="row">
        <div class="col-md-4 offset-md-4 text-center">
            <!-- Hiển thị ảnh đại diện của người dùng -->
            <img class="avatar" src="<?= !empty($userInfo->avatar) ? "../uploads/" . htmlspecialchars($userInfo->avatar) : "../uploads/avatar.jpg" ?>" alt="Avatar">
            <h3><?= htmlspecialchars($userInfo->name) ?></h3>
            <p><strong>Họ Tên:</strong> <?= htmlspecialchars($userInfo->fullname ?? 'Chưa cập nhật') ?></p>
            <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($userInfo->phone ?? 'Chưa cập nhật') ?></p>
            <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($userInfo->address ?? 'Chưa cập nhật') ?></p>
            <p><strong>Ngày sinh:</strong> <?= htmlspecialchars($userInfo->years ? date('d/m/Y', strtotime($userInfo->years)) : 'Chưa cập nhật') ?></p>
        </div>
    </div>
    <!-- Nút quay lại trang quản lý tài khoản -->
    <div class="wrapper text-center">
        <a href="account.php" class="btn btn-primary">Trở lại</a>
    </div>
</div>

<!-- Liên kết tới tệp JavaScript của Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

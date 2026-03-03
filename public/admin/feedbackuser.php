<?php
session_start();
require_once __DIR__ . '/../../src/bootstrap.php'; // Đảm bảo các tệp cần thiết được tải lên, bao gồm kết nối cơ sở dữ liệu

try {
    // Truy vấn để lấy thông tin liên hệ cùng với tên người dùng từ bảng users
    $stmt = $PDO->prepare("
        SELECT contacts.*, users.name AS username
        FROM contacts
        JOIN users ON contacts.user_id = users.id
    ");
    $stmt->execute(); // Thực hiện truy vấn
    $contacts = $stmt->fetchAll(PDO::FETCH_OBJ); // Lấy tất cả kết quả dưới dạng đối tượng
} catch (PDOException $e) {
    // Hiển thị lỗi nếu kết nối cơ sở dữ liệu thất bại
    echo "Connection failed: " . $e->getMessage();
    exit();
}

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Liên hệ</title>
    <!-- Thêm CSS của DataTables -->
    <link href="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.css" rel="stylesheet">
    <!-- Thêm CSS của Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
        <style>
    /* Các kiểu tùy chỉnh giao diện */
    body {
        background-color: #f8f9fa; 
        font-family: Arial, sans-serif; 
    }

    h2 {
        color: #007bff; 
        margin-bottom: 30px; 
    }

    .container {
        margin-top: 50px; 
        padding: 20px; 
        border-radius: 10px; 
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); 
        background-color: #fff; 
    }

    table {
        border-collapse: collapse;
    }

    th {
        background-color: #007bff;
        color: white; 
    }

    td {
        background-color: #f2f2f2; 
        color: #333; 
    }

    tr:hover {
        background-color: #e9ecef; 
    }

    .wrapper {
        display: flex;
        justify-content: center; 
        margin-top: 20px; 
    }
</style>

</head>

<body>
<?php include_once __DIR__ . '\nav.php'; ?> <!-- Nhúng thanh điều hướng -->
    <div class="container">
        <h2 style="margin-top: 25px;" class="text-center">DANH SÁCH FEEDBACK NGƯỜI DÙNG</h2>
        <div class="row">
            <div class="col-md-6 offset-md-3 text-center">
                <p>Đây là admin</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <!-- Bảng hiển thị danh sách liên hệ -->
                <table id="contacts" class="table table-striped table-bordered" style="max-width: 850px;">
                <thead>
    <tr>
        <th scope="col">ID Người Gửi</th> 
        <th scope="col">Tên Đăng Nhập</th>
        <th scope="col">Họ Tên</th>
        <th scope="col">Email</th>
        <th scope="col">Số điện thoại</th>
        <th scope="col">Chủ đề</th>
        <th scope="col">Nội dung</th>
        <th scope="col">Ngày tạo</th>
        <th>Trạng thái</th>
        <th>Xem chi tiết</th>
    </tr>
</thead>
<tbody>
    <?php foreach ($contacts as $contact): ?> <!-- Duyệt qua từng liên hệ -->
        <tr>
            <td><?= htmlspecialchars($contact->user_id) ?></td> <!-- Hiển thị ID người gửi -->
            <td><?= htmlspecialchars($contact->username) ?></td> <!-- Hiển thị tên đăng nhập -->
            <td><?= htmlspecialchars($contact->fullname) ?></td> <!-- Hiển thị họ tên -->
            <td><?= htmlspecialchars($contact->email) ?></td> <!-- Hiển thị email -->
            <td><?= htmlspecialchars($contact->phone) ?></td> <!-- Hiển thị số điện thoại -->
            <td><?= htmlspecialchars($contact->subject) ?></td> <!-- Hiển thị chủ đề -->
            <td><?= htmlspecialchars($contact->message) ?></td> <!-- Hiển thị nội dung -->
            <td><?= htmlspecialchars($contact->created_at) ?></td> <!-- Hiển thị ngày tạo -->
            <td><?= $contact->status ?></td> <!-- Hiển thị trạng thái -->
            <td><a href="answer.php?id=<?= $contact->id ?>" class="btn btn-info btn-sm">Xem chi tiết</a></td> <!-- Link chi tiết -->
        </tr>
    <?php endforeach; ?>
</tbody>

                </table>
            </div>
        </div>
        <a href="dashboard.php" class="btn btn-secondary mt-3">Quay lại trang Dashboard</a>
    </div>

    <script src="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.js"></script>
    <script>
        // Cấu hình bảng DataTables
        let table = new DataTable('#contacts', {
            responsive: true, // Bảng đáp ứng
            pagingType: 'simple_numbers' // Loại phân trang
        });
    </script>
    <div class="wrapper">
        
        </div> 

</body>

</html>

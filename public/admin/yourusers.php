<?php
// Bắt đầu phiên làm việc (session)
session_start();

// Bao gồm tệp bootstrap để khởi tạo kết nối cơ sở dữ liệu
require_once __DIR__ . '/../../src/bootstrap.php';


try {
    // Chuẩn bị câu lệnh SQL để lấy danh sách người dùng và thông tin từ bảng 'users' và 'info'
    $stmt = $PDO->prepare("SELECT u.id, u.name, i.fullname, i.phone, i.address, i.years, i.avatar FROM users u LEFT JOIN info i ON u.id = i.user_id");
    
    // Thực thi câu lệnh SQL
    $stmt->execute();
    
    // Lấy danh sách thông tin người dùng dưới dạng mảng các đối tượng
    $userInfoList = $stmt->fetchAll(PDO::FETCH_OBJ);

} catch (PDOException $e) {
    // Nếu có lỗi trong quá trình truy vấn cơ sở dữ liệu, hiển thị thông báo lỗi và dừng chương trình
    echo "Lỗi: " . $e->getMessage();
    exit();
}

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Liên hệ</title>
    <!-- Liên kết tới tệp CSS của DataTables để tạo bảng động -->
    <link href="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.css" rel="stylesheet">
    <!-- Liên kết tới tệp CSS của Bootstrap để làm giao diện đẹp -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <style>
        /* Các kiểu CSS để làm đẹp giao diện */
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
<!-- Bao gồm thanh điều hướng -->
<?php include_once __DIR__ . '\nav.php'; ?>

    <div class="container">
        <!-- Tiêu đề trang danh sách người dùng -->
        <h2 style="margin-top: 25px;" class="text-center">DANH SÁCH NGƯỜI DÙNG</h2>
        
        <!-- Hiển thị một đoạn văn giới thiệu admin -->
        <div class="row">
            <div class="col-md-6 offset-md-3 text-center">
                <p>Đây là admin</p>
            </div>
        </div>

        <!-- Bảng hiển thị danh sách người dùng -->
        <div class="row">
            <div class="col-12">
                
                <table id="contacts" class="table table-striped table-bordered" style="max-width: 850px;">
                    <thead>
                        <tr>
                            <th scope="col">Ảnh</th>
                            <th scope="col">ID</th>
                            <th scope="col">Tên tài khoản</th>
                            <th scope="col">Họ Tên</th>
                            <th scope="col">Số điện thoại</th>
                            <th scope="col">Địa chỉ</th>
                            <th scope="col">Ngày sinh</th>
                        </tr>
                    </thead>
                    <tbody>
                    <!-- Lặp qua danh sách người dùng để hiển thị thông tin vào bảng -->
                    <?php foreach ($userInfoList as $userInfo): ?>
                            <tr>
                                <td> 
                                    <!-- Hiển thị ảnh đại diện của người dùng, nếu không có thì hiển thị ảnh mặc định -->
                                    <img style="height: 40px; width: 40px; border-radius: 50%; object-fit: cover;" 
                                    src="<?= !empty($userInfo->avatar) ? "../uploads/" . htmlspecialchars($userInfo->avatar) : "../uploads/avatar.jpg" ?>" 
                                    alt="Avatar" 
                                    class="avatar-preview mt-2">

                                </td>
                                <td><?= htmlspecialchars($userInfo->id) ?></td>
                                <td><?= htmlspecialchars($userInfo->name) ?></td>
                                <td><?= htmlspecialchars($userInfo->fullname ?? '') ?></td>
                                <td><?= htmlspecialchars($userInfo->phone ?? '') ?></td>
                                <td><?= htmlspecialchars($userInfo->address ?? '') ?></td>
                                <td>
                                    <?php
                                    // Hiển thị ngày sinh nếu có, nếu không sẽ hiển thị "01/01/0000"
                                    if (!empty($userInfo->years)) {
                                        $date = DateTime::createFromFormat('Y-m-d', $userInfo->years);
                                        echo htmlspecialchars($date->format('d/m/Y'));
                                    } else {
                                        echo '01/01/0000';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        </div>
        <!-- Nút quay lại trang Dashboard -->
        <a href="dashboard.php" class="btn btn-secondary mt-3">Quay lại trang Dashboard</a>
    </div>

    <!-- Liên kết tới tệp JavaScript của DataTables để bảng có tính năng động (sắp xếp, tìm kiếm) -->
    <script src="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.js"></script>
    <script>
        // Khởi tạo DataTable cho bảng người dùng với tính năng phân trang
        let table = new DataTable('#contacts', {
            responsive: true,
            pagingType: 'simple_numbers'
        });
    </script>
    <div class="wrapper">
        <!-- Phần này để thêm các thành phần khác nếu cần -->
    </div>

</body>

</html>

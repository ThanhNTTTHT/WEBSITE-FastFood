<?php
// Bắt đầu một phiên làm việc (session)
session_start();

// Tải tệp cấu hình và kết nối cơ sở dữ liệu
require_once __DIR__ . '/../../src/bootstrap.php';

// Kiểm tra kết nối cơ sở dữ liệu, nếu không tồn tại, hiển thị lỗi
if (!isset($PDO)) {
    die('Database connection is not established.');
}

// Kiểm tra nếu yêu cầu HTTP là POST (khi người dùng gửi biểu mẫu)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu từ biểu mẫu
    $name = $_POST['name'];               // Tên sản phẩm
    $price = $_POST['price'];             // Giá sản phẩm
    $old_price = $_POST['old_price'] ?? null;  // Giá gốc (nếu có)
    $description = $_POST['description'] ?? ''; // Mô tả sản phẩm
    $category = $_POST['category'] ?? null; // Thể loại sản phẩm
    $status = $_POST['status'] ?? 'active'; // Trạng thái sản phẩm

    // Kiểm tra nếu danh mục chưa được chọn
    if ($category === null) {
        echo "<div class='alert alert-danger'>Danh mục là bắt buộc!</div>";
    } else {
        // Kiểm tra nếu người dùng đã tải lên hình ảnh và không có lỗi
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $targetDir = __DIR__ . '/../img/'; // Thư mục lưu trữ hình ảnh
            $imageName = basename($_FILES['image']['name']); // Tên tệp hình ảnh
            $targetFilePath = $targetDir . $imageName; // Đường dẫn đầy đủ của tệp

            // Di chuyển tệp tải lên vào thư mục đích
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
                $imagePath = 'img/' . $imageName; // Đường dẫn để lưu vào cơ sở dữ liệu
                if ($old_price === '') {
                    $old_price = 0; // Hoặc $old_price = 0 nếu bạn muốn thay bằng số 0
                }
                try {
                    // Chèn sản phẩm mới vào cơ sở dữ liệu
                    $stmt = $PDO->prepare("INSERT INTO products (name, price, old_price, image, description, category, status, date_entered) 
                                           VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
                    $stmt->execute([$name, $price, $old_price, $imagePath, $description, $category, $status]);

                    // Hiển thị thông báo thành công
                    echo "<div class='alert alert-success'>Sản phẩm đã được thêm thành công!</div>";
                } catch (PDOException $e) {
                    // Hiển thị lỗi nếu có vấn đề với cơ sở dữ liệu
                    echo "<div class='alert alert-danger'>Lỗi: " . htmlspecialchars($e->getMessage()) . "</div>";
                }
            } else {
                // Hiển thị lỗi nếu không thể di chuyển tệp
                echo "<div class='alert alert-danger'>Không thể tải lên hình ảnh.</div>";
            }
        } else {
            // Hiển thị lỗi nếu người dùng chưa chọn hình ảnh
            echo "<div class='alert alert-danger'>Vui lòng chọn một hình ảnh để tải lên.</div>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Sản Phẩm</title>
    <!-- Tải thư viện Bootstrap cho giao diện -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Thêm các script JavaScript -->
    <script>
        // Hiển thị hoặc ẩn trường giá gốc khi trạng thái thay đổi
        function toggleOldPriceInput() {
            var status = document.getElementById('status').value;
            var oldPriceInput = document.getElementById('old_price_container');
            if (status === 'discount') {
                oldPriceInput.style.display = 'block';
            } else {
                oldPriceInput.style.display = 'none';
            }
        }

        // Xem trước hình ảnh khi người dùng chọn tệp
        function previewImage(event) {
            var imagePreview = document.getElementById('imagePreview');
            imagePreview.src = URL.createObjectURL(event.target.files[0]);
            imagePreview.style.display = 'block';
        }
    </script>
</head>
<body>
<?php include_once __DIR__ . '/nav.php'; // Thanh điều hướng ?>

<div class="container mt-5">
    <h2>THÊM SẢN PHẨM</h2>

    <!-- Biểu mẫu nhập liệu -->
    <form method="POST" action="" enctype="multipart/form-data">
        <!-- Nhập tên sản phẩm -->
        <div class="form-group">
            <label for="name">Tên sản phẩm:</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <!-- Nhập giá sản phẩm -->
        <div class="form-group">
            <label for="price">Giá (đ)</label>
            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
        </div>
        
        <!-- Nhập giá gốc (chỉ hiển thị khi trạng thái là "Giảm giá") -->
        <div class="form-group" id="old_price_container" style="display: none;">
            <label for="old_price">Giá gốc (đ)</label>
            <input type="number" class="form-control" id="old_price" name="old_price" step="0.01" min="0">
        </div>

        <!-- Tải lên hình ảnh sản phẩm -->
        <div class="form-group">
            <label for="image">Hình ảnh</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*" required onchange="previewImage(event)">
        </div>
        <div class="form-group">
            <img id="imagePreview" src="" alt="Xem trước hình ảnh" style="display: none; width: 130px; height: 150px; margin-top: 10px;">
        </div>

        <!-- Nhập mô tả sản phẩm -->
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
        </div>

        <!-- Chọn thể loại sản phẩm -->
        <div class="form-group">
            <label for="category">Danh mục</label>
            <select class="form-control" id="category" name="category" required>
                <option value="">Chọn danh mục</option>
                <option value="1">THỨC ĂN</option>
                <option value="2">NƯỚC UỐNG</option>
                <option value="3">TRÁNG MIỆNG</option>
                <option value="4">COMBO</option>
                <option value="5">MỲ Ý</option>
            </select>
        </div>

        <!-- Chọn trạng thái sản phẩm -->
        <div class="form-group">
            <label for="status">Trạng thái</label>
            <select class="form-control" id="status" name="status" onchange="toggleOldPriceInput()">
                <option value="active">Đang bán</option>
                <!-- <option value="inactive">Ngừng bán</option> -->
                <option value="discount">Giảm giá</option>
            </select>
        </div>

        <!-- Nút gửi biểu mẫu -->
        <button type="submit" class="btn btn-primary">Thêm ngay</button>
    </form>

    <!-- Liên kết quay lại -->
    <a href="dashboard.php" class="btn btn-secondary mt-3">Quay lại trang Dashboard</a>
</div>


</body>
</html>

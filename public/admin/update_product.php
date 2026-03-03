<?php
// Bắt đầu phiên làm việc (session) để xử lý các biến session như thông báo
session_start();

// Bao gồm tệp bootstrap để khởi tạo kết nối cơ sở dữ liệu
require_once __DIR__ . '/../../src/bootstrap.php';

// Kiểm tra xem đối tượng PDO có tồn tại không, nếu không sẽ thông báo lỗi
if (!isset($PDO)) {
    die('Không tìm thấy');
}

// Kiểm tra xem tham số 'id' có được truyền qua GET hay không. Nếu không có, chuyển hướng với thông báo lỗi
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['message'] = "ID sản phẩm không hợp lệ.";  // Thông báo lỗi nếu không có id sản phẩm
    header('Location: product.php');  // Chuyển hướng về trang danh sách sản phẩm
    exit();
}

// Lưu trữ ID sản phẩm từ tham số URL
$productId = $_GET['id'];

// Truy vấn cơ sở dữ liệu để lấy thông tin sản phẩm theo ID
$stmt = $PDO->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch(PDO::FETCH_OBJ);

// Nếu không tìm thấy sản phẩm, chuyển hướng với thông báo lỗi
if (!$product) {
    $_SESSION['message'] = "Không tìm thấy sản phẩm.";  // Thông báo không tìm thấy sản phẩm
    header('Location: product.php');  // Chuyển hướng về trang danh sách sản phẩm
    exit();
}

// Tạo mã thông báo CSRF nếu chưa tồn tại trong session
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));  // Tạo token CSRF bảo vệ khỏi tấn công CSRF
}

// Kiểm tra nếu có yêu cầu POST (khi người dùng gửi form)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Kiểm tra mã thông báo CSRF từ form có khớp với mã trong session không
    if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Lỗi CSRF: Token không hợp lệ.');  // Nếu không khớp, dừng và báo lỗi CSRF
    }

    // Thu thập dữ liệu từ form và xử lý dữ liệu để tránh lỗi
    $name = htmlspecialchars($_POST['name']);  // Lọc tên sản phẩm
    $price = filter_var($_POST['price'], FILTER_VALIDATE_FLOAT);  // Kiểm tra và lọc giá sản phẩm
    $old_price = $_POST['old_price'] ?? null;  // Lấy giá gốc, nếu không có thì là null
    $description = htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8');  // Mô tả sản phẩm
    $category = $_POST['category'] ?? null;  // Thể loại sản phẩm
    $status = $_POST['status'] ?? 'active';  // Trạng thái sản phẩm, mặc định là 'active'

    // Nếu không chọn thể loại, hiển thị thông báo lỗi
    if ($category === null) {
        echo "<div class='alert alert-danger'>Thể loại là bắt buộc!</div>";  // Cảnh báo nếu thể loại trống
    } else {
        // Xử lý hình ảnh nếu người dùng tải lên
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            // Kiểm tra loại hình ảnh được phép tải lên
            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileMimeType = mime_content_type($_FILES['image']['tmp_name']);
            if (!in_array($fileMimeType, $allowedMimeTypes)) {
                die('Chỉ cho phép tải lên hình ảnh.');  // Thông báo nếu loại file không hợp lệ
            }

            // Kiểm tra kích thước hình ảnh (không quá 2MB)
            if ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                die('Kích thước tệp không được vượt quá 2MB.');  // Thông báo nếu file quá lớn
            }

            // Di chuyển tệp hình ảnh vào thư mục img
            $imagePath = 'img/' . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../img/' . basename($_FILES['image']['name']));
        } else {
            // Nếu không tải lên hình ảnh mới, giữ nguyên hình ảnh hiện tại
            $imagePath = $product->image; 
        }

        // Cập nhật thông tin sản phẩm vào cơ sở dữ liệu
        try {
            $stmt = $PDO->prepare("UPDATE products SET name = ?, price = ?, old_price = ?, image = ?, description = ?, category = ?, status = ? WHERE id = ?");
            $stmt->execute([$name, $price, $old_price, $imagePath, $description, $category, $status, $productId]);

            // Cập nhật thành công, thông báo và chuyển hướng về trang sản phẩm
            $_SESSION['message'] = "Sản phẩm đã được cập nhật.";
            header('Location: product.php?id=' . $productId);  // Chuyển hướng về trang sản phẩm đã cập nhật
            exit();
        } catch (PDOException $e) {
            // Nếu có lỗi khi cập nhật, hiển thị thông báo lỗi
            echo "<div class='alert alert-danger'>Lỗi: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật Sản Phẩm</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<?php include_once __DIR__ . '\nav.php'; ?>
<div class="container mt-5">
    <h2>CẬP NHẬT SẢN PHẨM</h2>
    <!-- Form để người dùng cập nhật thông tin sản phẩm -->
    <form method="POST" action="" enctype="multipart/form-data">
        <!-- Thêm CSRF token vào form để bảo vệ -->
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <!-- Trường nhập tên sản phẩm -->
        <div class="form-group">
            <label for="name">Tên sản phẩm:</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product->name) ?>" required>
        </div>
        
        <!-- Trường nhập giá sản phẩm -->
        <div class="form-group">
            <label for="price">Giá (đ)</label>
            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="<?= htmlspecialchars($product->price) ?>" required>
        </div>

        <!-- Trường nhập giá gốc, chỉ hiện nếu sản phẩm có giá gốc -->
        <div class="form-group" id="old_price_container" style="display: <?= $product->old_price ? 'block' : 'none' ?>;">
            <label for="old_price">Giá gốc (đ)</label>
            <input type="number" class="form-control" id="old_price" name="old_price" step="0.01" min="0" value="<?= htmlspecialchars($product->old_price) ?>">
        </div>

        <!-- Trường nhập hình ảnh -->
        <div class="mb-3">
            <label for="image" class="form-label">Hình ảnh</label><br>
            <?php if ($product->image): ?>
                <img id="image_preview" src="/<?= htmlspecialchars($product->image) ?>" alt="Hình ảnh hiện tại" style="margin-top: 10px; max-width: 150px; max-height: 150px;">
            <?php else: ?>
                <img id="image_preview" src="#" alt="Hình ảnh xem trước" style="display:none; margin-top: 10px; max-width: 150px; max-height: 150px;">
            <?php endif; ?>
            <input type="file" name="image" id="image" class="form-control mt-2" accept="image/*" onchange="previewImage(event)">
        </div>

        <!-- Trường nhập mô tả sản phẩm -->
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($product->description) ?></textarea>
        </div>

        <!-- Trường chọn thể loại sản phẩm -->
        <div class="form-group">
            <label for="category">Thể loại</label>
            <select class="form-control" id="category" name="category" required>
                <option value="">Chọn thể loại</option>
                <option value="1" <?= $product->category == 1 ? 'selected' : '' ?>>THỨC ĂN</option>
                <option value="2" <?= $product->category == 2 ? 'selected' : '' ?>>ĐỒ UỐNG</option>
                <option value="3" <?= $product->category == 3 ? 'selected' : '' ?>>TRÁNG MIỆNG</option>
                <option value="4" <?= $product->category == 4 ? 'selected' : '' ?>>COMBO</option>
                <option value="5" <?= $product->category == 5 ? 'selected' : '' ?>>MỲ Ý</option>

            </select>
        </div>

        <!-- Trường chọn trạng thái sản phẩm -->
        <div class="form-group">
            <label for="status">Trạng thái</label>
            <select class="form-control" id="status" name="status" onchange="toggleOldPriceInput()">
                <option value="active" <?= $product->status == 'active' ? 'selected' : '' ?>>Đang bán</option>
                <option value="discount" <?= $product->status == 'discount' ? 'selected' : '' ?>>Giảm giá</option>
            </select>
        </div>

        <!-- Nút cập nhật và quay lại -->
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="product.php?id=<?= $productId ?>" class="btn btn-secondary">Quay lại</a>
    </form>
</div>



<script>
    // Hàm để hiển thị hoặc ẩn trường giá gốc tùy theo trạng thái sản phẩm
    function toggleOldPriceInput() {
        var status = document.getElementById('status').value;
        var oldPriceInput = document.getElementById('old_price_container');
        var oldPriceField = document.getElementById('old_price');
        
        if (status === 'discount') {
            oldPriceInput.style.display = 'block';  // Hiển thị giá gốc nếu trạng thái giảm giá
        } else {
            oldPriceInput.style.display = 'none';  // Ẩn giá gốc nếu không phải giảm giá
            if (status === 'active') {
                oldPriceField.value = 0;  // Đặt giá gốc bằng 0 nếu trạng thái là đang bán
            }
        }
    }

    // Hàm để xem trước hình ảnh tải lên
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('image_preview');
            output.src = reader.result;
            output.style.display = 'block';  // Hiển thị hình ảnh xem trước
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
</body>
</html>

<?php
session_start(); // Khởi tạo phiên làm việc
require_once __DIR__ . '/../../src/bootstrap.php'; // Bao gồm file cấu hình kết nối cơ sở dữ liệu

$searchQuery = ''; // Biến để lưu trữ truy vấn tìm kiếm
if (isset($_POST['search'])) { // Kiểm tra nếu có dữ liệu tìm kiếm từ người dùng
    $searchQuery = $_POST['search']; // Lấy dữ liệu tìm kiếm
}

// Truy vấn cơ sở dữ liệu để tìm kiếm sản phẩm theo tên
$stmt = $PDO->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY date_entered DESC");
$searchTerm = "%$searchQuery%"; // Thêm dấu % để tìm kiếm theo tên có chứa chuỗi
$stmt->bindParam(1, $searchTerm, PDO::PARAM_STR); // Liên kết tham số vào câu truy vấn
$stmt->execute(); // Thực thi truy vấn
$products = $stmt->fetchAll(PDO::FETCH_OBJ); // Lấy kết quả và lưu vào biến $products

// Xử lý xóa sản phẩm
if (isset($_POST['delete_id'])) { // Kiểm tra nếu có yêu cầu xóa sản phẩm
    $deleteId = $_POST['delete_id']; // Lấy ID của sản phẩm cần xóa
    $stmt = $PDO->prepare("DELETE FROM products WHERE id = ?"); // Chuẩn bị câu lệnh xóa
    $stmt->bindParam(1, $deleteId, PDO::PARAM_INT); // Liên kết tham số với ID sản phẩm cần xóa
    $stmt->execute(); // Thực thi câu lệnh xóa

    $_SESSION['message'] = "Sản phẩm đã được xóa."; // Thêm thông báo vào session
    header('Location: ' . $_SERVER['PHP_SELF']); // Điều hướng lại trang
    exit(); // Dừng chương trình
}
?>
<!DOCTYPE html>
<html lang="vi">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Người dùng</title>
    <!-- Kết nối với thư viện DataTables và Bootstrap -->
    <link href="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
</head>

<body>
<?php include_once __DIR__ . '\nav.php'; ?>
<div class="container">
    <h2 style="margin-top: 40px;" class="text-center">DANH SÁCH SẢN PHẨM</h2>

    <!-- Hiển thị thông báo nếu có thông báo từ phiên -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['message']); ?> <!-- Xóa thông báo sau khi hiển thị -->
    <?php endif; ?>

    <div class="row">
        <div class="col-12">
            <a href="addproduct.php" class="btn btn-primary mb-3">
                <i class="fa fa-plus"></i> Thêm sản phẩm</a>
            <!-- Bảng danh sách sản phẩm -->
            <table id="contacts" class="table table-striped table-bordered" style="width: 100%; font-size: 1.2em;">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Giá gốc</th>
                    <th>Ngày thêm</th>
                    <th>Hình ảnh</th>
                    <th>Mô tả</th>
                    <th>Danh mục</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $index => $product): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($product->name) ?></td>
                    <td><?= number_format($product->price, 2, ',', '.') ?> đ</td>
                    <td><?= number_format($product->old_price, 2, ',', '.') ?> đ</td>
                    <td><?= htmlspecialchars($product->date_entered) ?></td>
                    <td>
                        <?php if ($product->image): ?>
                            <img src="../<?= htmlspecialchars($product->image) ?>" alt="Image" style="width: 100px; height: auto;">
                        <?php else: ?>
                            Không có ảnh
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($product->description) ?></td>
                    <td><?= htmlspecialchars($product->category) ?></td>
                    <td><?= htmlspecialchars($product->status) ?></td>
                    <td>
                        <a href="update_product.php?id=<?= $product->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form action="" method="POST" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?= $product->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <a href="dashboard.php" class="btn btn-secondary mt-3">Quay lại trang Dashboard</a>
</div>

<script src="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-a0e7RiyWQ8DeuBzF+rCQw47wY7HFQ6ZhCUXbr3k57rcP5pgeUwC+68r6d+K2gfpD" crossorigin="anonymous"></script>
<script>
    let table = new DataTable('#contacts', {
        responsive: true,
        pagingType: 'simple_numbers' // Cài đặt phân trang
    });

    setTimeout(() => {
        let alertNode = document.querySelector('.alert');
        if (alertNode) {
            alertNode.classList.remove('show');
            alertNode.classList.add('hide'); // Ẩn thông báo sau 5 giây
        }
    }, 5000);
</script>
<div class="wrapper"></div>

</body>

</html>

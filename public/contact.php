<?php
// Khởi tạo session để theo dõi trạng thái người dùng
session_start();

// Bao gồm tệp cấu hình cho việc kết nối cơ sở dữ liệu thông qua PDO
require_once __DIR__ . '/../src/bootstrap.php';

// Kiểm tra nếu người dùng chưa đăng nhập, chuyển hướng đến trang đăng nhập
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "Vui lòng đăng nhập."; // Gửi thông báo đăng nhập
    header('Location: login1.php'); // Chuyển hướng người dùng đến trang đăng nhập
    exit(); // Dừng script sau khi chuyển hướng
}

// Kiểm tra nếu không có ID liên hệ được truyền vào URL
if (!isset($_GET['contact_id'])) {
    echo "Không tìm thấy thông tin liên hệ."; // Hiển thị thông báo lỗi nếu không có contact_id
    exit(); // Dừng script
}

// Lấy giá trị ID liên hệ từ URL
$contactId = $_GET['contact_id'];
$currentUserId = $_SESSION['user_id']; // Lấy ID người dùng hiện tại từ session

try {
    // Truy vấn cơ sở dữ liệu để lấy thông tin liên hệ từ bảng contacts
    $stmt = $PDO->prepare("SELECT * FROM contacts WHERE id = ? AND user_id = ?");
    // Ràng buộc tham số để tránh SQL Injection
    $stmt->bindParam(1, $contactId, PDO::PARAM_INT);
    $stmt->bindParam(2, $currentUserId, PDO::PARAM_INT);
    $stmt->execute(); // Thực thi câu truy vấn
    $contact = $stmt->fetch(PDO::FETCH_OBJ); // Lấy dữ liệu liên hệ dưới dạng đối tượng

    // Kiểm tra nếu không có kết quả, hiển thị thông báo lỗi
    if (!$contact) {
        echo "Không tìm thấy thông tin liên hệ.";
        exit();
    }
} catch (PDOException $e) {
    // Xử lý lỗi nếu có vấn đề kết nối với cơ sở dữ liệu
    echo "Lỗi kết nối: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Chi tiết phản hồi</title>
    <!-- Bao gồm phần header chung cho trang -->
    <?php include_once __DIR__ . '/../src/partials/header.php'; ?>
    <!-- Liên kết đến tệp CSS của Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<!-- Bao gồm phần navbar của trang -->
<?php include_once __DIR__ . '/../src/partials/navbar.php'; ?>

<div class="container" style="max-width: 760px; padding-top: 50px; padding-bottom:10px;">
    <h2>Chi tiết phản hồi</h2>
    <table class="table table-bordered">
        <tbody>
            <!-- Hiển thị các thông tin chi tiết của phản hồi từ cơ sở dữ liệu -->
            <tr><th>Họ Tên</th><td><?= htmlspecialchars($contact->fullname) ?></td></tr>
            <tr><th>Email</th><td><?= htmlspecialchars($contact->email) ?></td></tr>
            <tr><th>Số điện thoại</th><td><?= htmlspecialchars($contact->phone) ?></td></tr>
            <tr><th>Chủ đề</th><td><?= htmlspecialchars($contact->subject) ?></td></tr>
            <tr><th>Nội dung</th><td><?= htmlspecialchars($contact->message) ?></td></tr>
            <tr><th>Ngày tạo</th><td><?= htmlspecialchars($contact->created_at) ?></td></tr>
            <!-- Hiển thị trả lời nếu có, nếu không sẽ hiển thị "Chưa có trả lời" -->
            <tr><th>Trả lời</th><td><?= htmlspecialchars($contact->answer ?? "Chưa có trả lời") ?></td></tr>
        </tbody>
    </table>
    <!-- Liên kết để quay lại trang thông tin liên hệ -->
    <a href="info.php" class="btn btn-primary">Trở lại</a>
</div>

</body>
<!-- Bao gồm phần footer chung cho trang -->
<?php include_once __DIR__ . '/../src/partials/footer.php'; ?>
</html>

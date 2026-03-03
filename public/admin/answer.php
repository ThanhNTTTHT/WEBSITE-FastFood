<?php
session_start(); // Bắt đầu phiên làm việc để quản lý thông báo hoặc dữ liệu phiên
require_once __DIR__ . '/../../src/bootstrap.php'; // Nạp tệp bootstrap để thiết lập môi trường và kết nối cơ sở dữ liệu

// Kiểm tra xem tham số 'id' trong URL có hợp lệ không
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID không hợp lệ."; // Thông báo lỗi nếu 'id' không tồn tại hoặc không phải số
    exit(); // Dừng thực thi nếu ID không hợp lệ
}

$contactId = $_GET['id']; // Lấy giá trị ID từ URL

try {
    // Truy vấn thông tin liên hệ từ cơ sở dữ liệu dựa trên ID
    $stmt = $PDO->prepare("SELECT id, fullname, phone, email, message, subject, created_at FROM contacts WHERE id = :id");
    $stmt->bindParam(':id', $contactId, PDO::PARAM_INT); // Gắn giá trị ID vào truy vấn
    $stmt->execute(); // Thực thi truy vấn
    $contact = $stmt->fetch(PDO::FETCH_OBJ); // Lấy dữ liệu liên hệ dưới dạng đối tượng

    // Kiểm tra nếu không tìm thấy liên hệ, thông báo lỗi
    if (!$contact) {
        echo "Liên hệ không tồn tại.";
        exit();
    }
} catch (PDOException $e) {
    // Bắt lỗi nếu truy vấn thất bại
    echo "Lỗi: " . $e->getMessage();
    exit();
}

// Xử lý yêu cầu POST khi người dùng gửi phản hồi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answer = $_POST['answer'] ?? ''; // Lấy nội dung phản hồi từ form

    // Kiểm tra nếu nội dung phản hồi không rỗng
    if (!empty($answer)) {
        try {
            // Cập nhật nội dung phản hồi và trạng thái liên hệ trong cơ sở dữ liệu
            $stmt = $PDO->prepare("UPDATE contacts SET answer = :answer, status = 'Đã phản hồi' WHERE id = :id");
            $stmt->bindParam(':answer', $answer, PDO::PARAM_STR); // Gắn nội dung phản hồi
            $stmt->bindParam(':id', $contactId, PDO::PARAM_INT); // Gắn ID liên hệ
            $stmt->execute(); // Thực thi truy vấn

            // Lưu thông báo thành công vào session
            $_SESSION['success_message'] = "Phản hồi đã được gửi thành công.";
            header("Location: answer.php?id=$contactId"); // Chuyển hướng người dùng về cùng trang
            exit();
        } catch (PDOException $e) {
            // Hiển thị lỗi nếu truy vấn thất bại
            echo "Lỗi: " . $e->getMessage();
        }
    } else {
        // Thông báo lỗi nếu nội dung phản hồi rỗng
        echo "Vui lòng nhập nội dung phản hồi.";
    }
}
?>



<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gửi Phản Hồi</title>
    <!-- Nạp CSS Bootstrap từ CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<?php include_once __DIR__ . '/nav.php'; // Nạp thanh điều hướng ?>

<div class="container">
    <h2 class="text-center">Gửi Phản Hồi</h2>

    <!-- Hiển thị thông báo thành công nếu tồn tại -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success_message'] // Hiển thị thông báo thành công ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_message']); // Xóa thông báo sau khi hiển thị ?>
    <?php endif; ?>

    <!-- Hiển thị thông tin liên hệ -->
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">Tên: <?= htmlspecialchars($contact->fullname) ?></h5>
            <p class="card-text">Số điện thoại: <?= htmlspecialchars($contact->phone) ?></p>
            <p class="card-text">Email: <?= htmlspecialchars($contact->email) ?></p>
            <p class="card-text">Chủ đề: <?= htmlspecialchars($contact->subject) ?></p>
            <p class="card-text">Tin nhắn: <?= nl2br(htmlspecialchars($contact->message)) ?></p>
            <p class="card-text"><small class="text-muted">Ngày gửi: <?= date('d/m/Y H:i:s', strtotime($contact->created_at)) ?></small></p>
        </div>
    </div>

    <!-- Form để gửi phản hồi -->
    <form method="post">
        <div class="form-group mb-3">
            <label for="answer">Phản hồi của bạn:</label>
            <textarea class="form-control" id="answer" name="answer" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Gửi phản hồi</button>
        <a href="feedbackuser.php" class="btn btn-primary" style="padding-top: 10px; background-color: red;">Trở lại</a>
    </form>
    
</div>

<!-- Nạp các tệp JS cần thiết -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

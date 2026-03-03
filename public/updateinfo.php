<?php
session_start();
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/classes/upinfo.php';



if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "Vui lòng đăng nhập.";
    header('Location: login1.php');
    exit();
}


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF token không hợp lệ.');
    }

    $userId = $_POST['user_id'];
    $fullname = validateInput($_POST['fullname'] ?? null);
    $phone = validateInput($_POST['phone'] ?? null);
    $address = validateInput($_POST['address'] ?? null);
    $dateOfBirth = $_POST['years'] ?? null;

    $avatar = null;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == UPLOAD_ERR_OK) {
        $uploadsDir = __DIR__ . '/../../public/uploads/';
        $fileName = basename($_FILES['avatar']['name']);
        $targetFilePath = $uploadsDir . $fileName;

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $check = getimagesize($_FILES['avatar']['tmp_name']);
        
        if ($check !== false && in_array($fileExtension, $allowedExtensions)) {
            move_uploaded_file($_FILES['avatar']['tmp_name'], $targetFilePath);
            $avatar = $fileName;
        } else {
            $_SESSION['message'] = "Tập tin không phải là hình ảnh hợp lệ hoặc định dạng không được hỗ trợ.";
            header("Location: info.php");
            exit();
        }
    }


    $stmt = $PDO->prepare("
        UPDATE info SET 
            fullname = COALESCE(?, fullname),
            phone = COALESCE(?, phone),
            address = COALESCE(?, address),
            years = COALESCE(?, years),
            avatar = COALESCE(?, avatar)
        WHERE user_id = ?
    ");
    $stmt->execute([$fullname, $phone, $address, $dateOfBirth, $avatar, $userId]);
    header("Location: info.php?message=Cập nhật thông tin thành công.");
    exit;
}


try {
    $currentUserId = $_SESSION['user_id'];
    $stmt = $PDO->prepare("
        SELECT u.id, u.name, i.fullname, i.phone, i.address, i.years, i.avatar
        FROM users u
        LEFT JOIN info i ON u.id = i.user_id
        WHERE u.id = ?
    ");
    $stmt->bindParam(1, $currentUserId, PDO::PARAM_INT);
    $stmt->execute();
    $userInfo = $stmt->fetch(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}
function validateInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật thông tin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .form-control {
            margin-bottom: 15px;
        }
        .avatar-preview {
            max-width: 150px;
            max-height: 150px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mt-5">Cập nhật thông tin</h2>
        <form action="updateinfo.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="user_id" value="<?= $userInfo->id ?>">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
            <div class="mb-3">
                <strong>Họ tên:</strong>
                <input type="text" class="form-control" name="fullname" value="<?= htmlspecialchars($userInfo->fullname ?? '') ?>" placeholder="Nhập họ tên" required>
                <strong>Điện thoại:</strong>
                <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($userInfo->phone ?? '') ?>" placeholder="Nhập số điện thoại" required>
                <strong>Địa chỉ:</strong>
                <input type="text" class="form-control" name="address" value="<?= htmlspecialchars($userInfo->address ?? '') ?>" placeholder="Nhập địa chỉ" required>
                <strong>Ngày sinh:</strong>
                <input type="date" class="form-control" name="years" value="<?= htmlspecialchars($userInfo->years) ?>">
                <strong>Ảnh đại diện:</strong>
                <input type="file" class="form-control" name="avatar" accept="image/*" onchange="previewAvatar(event)">
                <?php if (!empty($userInfo->avatar)): ?>
                    <img src="<?= "/../uploads/" . htmlspecialchars($userInfo->avatar) ?>" alt="Avatar" class="avatar-preview mt-2" id="avatar-preview">
                <?php else: ?>
                    <img id="avatar-preview" class="avatar-preview mt-2" style="display: none;">
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật thông tin</button>
            <a href="info.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</body>
<script>
    function previewAvatar(event) {
        const avatarPreview = document.getElementById('avatar-preview');
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                avatarPreview.src = e.target.result;
                avatarPreview.style.display = 'block'; 
            };
            reader.readAsDataURL(file);
        } else {
            avatarPreview.src = '';
            avatarPreview.style.display = 'none'; 
        }
    }
</script>
</html>

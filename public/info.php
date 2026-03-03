<?php
session_start();
require_once __DIR__ . '/../src/bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = "Vui lòng đăng nhập.";
    header('Location: login1.php');
    exit();
}

try {
    $currentUserId = $_SESSION['user_id'];

    // Fetch user information
    $stmt = $PDO->prepare("
        SELECT u.id, u.name, i.fullname, i.phone, i.address, i.years, i.avatar
        FROM users u
        LEFT JOIN info i ON u.id = i.user_id
        WHERE u.id = ?
    ");
    $stmt->bindParam(1, $currentUserId, PDO::PARAM_INT);
    $stmt->execute();
    $userInfo = $stmt->fetch(PDO::FETCH_OBJ);

    // Delete contact if requested
    if (isset($_POST['contact_id'])) {
        $contactId = $_POST['contact_id'];
        $stmt = $PDO->prepare("DELETE FROM contacts WHERE id = ? AND user_id = ?");
        $stmt->bindParam(1, $contactId, PDO::PARAM_INT);
        $stmt->bindParam(2, $currentUserId, PDO::PARAM_INT);
        $stmt->execute();
        header('Location: ' . $_SERVER['PHP_SELF'] . '?message=Liên hệ đã được xóa thành công.');
        exit;
    }

    // Fetch user contacts
    $stmt = $PDO->prepare("SELECT * FROM contacts WHERE user_id = ?");
    $stmt->bindParam(1, $currentUserId, PDO::PARAM_INT);
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_OBJ);

    // Delete order if requested
    if (isset($_POST['order_id'])) {
        $orderId = $_POST['order_id'];
        $stmt = $PDO->prepare("DELETE FROM orders WHERE id = ? AND user_id = ?");
        $stmt->bindParam(1, $orderId, PDO::PARAM_INT);
        $stmt->bindParam(2, $currentUserId, PDO::PARAM_INT);
        $stmt->execute();
        header('Location: ' . $_SERVER['PHP_SELF'] . '?message=Đơn hàng đã được xóa thành công.');
        exit;
    }

    // Fetch user orders with order_status
    $stmt = $PDO->prepare("
        SELECT orders.id AS order_id, 
               orders.customer_name, 
               orders.customer_phone, 
               orders.customer_address, 
               orders.created_at, 
               orders.order_status,  -- Include order_status here
               IFNULL(SUM(order_items.price * order_items.quantity), 0) AS total_amount
        FROM orders
        LEFT JOIN order_items ON orders.id = order_items.order_id
        WHERE orders.user_id = ?
        GROUP BY orders.id
        ORDER BY orders.created_at DESC
    ");
    $stmt->bindParam(1, $currentUserId, PDO::PARAM_INT);
    $stmt->execute();
    $userOrders = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<?php include_once __DIR__ . '/../src/partials/header.php'; ?>

<head>
    <link rel="icon" href="img/logo.jpg" type="image/png">
    <title>Thông tin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.css" rel="stylesheet">
    <style>
        .avatar-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ddd;
        }
    </style>
    <link rel="stylesheet" href="css/style-2.css">
</head>

<body>
    <?php include_once __DIR__ . '/../src/partials/navbar.php'; ?>
    <div class="container" style="max-width: 760px; padding-bottom:50px">
        <h2 class="text-center mt-5">Thông tin người dùng</h2>

        <div class="mb-4 text-center">
            <strong>Ảnh đại diện:</strong><br>
                    <?php if (!empty($userInfo->avatar)): ?>
                        <img src="<?= "uploads/" . htmlspecialchars($userInfo->avatar) ?>" alt="Avatar" class="avatar-preview mt-2">
                    <?php else: ?>
                        <img src="<?= "../public/uploads/avatar.jpg" ?>" alt="Avatar" class="avatar-preview mt-2">
                    <?php endif; ?>
        </div>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>Tên người dùng</th>
                    <td><?= htmlspecialchars($userInfo->name) ?></td>
                </tr>
                <tr>
                    <th>Họ tên</th>
                    <td><?= htmlspecialchars($userInfo->fullname ?? '') ?></td>
                </tr>
                <tr>
                    <th>Điện thoại</th>
                    <td><?= htmlspecialchars($userInfo->phone ?? '') ?></td>
                </tr>
                <tr>
                    <th>Địa chỉ</th>
                    <td><?= htmlspecialchars($userInfo->address ?? '') ?></td>
                </tr>
                <tr>
                    <th>Ngày sinh</th>
                    <td>
                        <?php
                        if (!empty($userInfo->years)) {
                            $date = DateTime::createFromFormat('Y-m-d', $userInfo->years);
                            echo htmlspecialchars($date->format('d/m/Y'));
                        } else {
                            echo 'Chưa có ngày sinh.';
                        }
                        ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <a href="updateinfo.php" class="btn btn-primary">Cập nhật thông tin</a>
    </div>
    <h2 class="text-center mt-5">Đơn hàng của bạn</h2>
    <div class="container d-flex justify-content-center">
        <table class="table table-striped table-bordered" style="width: 1300px;">
            <thead style="margin: auto;">
                <tr>
                    <th>Họ tên khách hàng</th>
                    <th>Số điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Tổng tiền</th>
                    <th>Ngày tạo</th>
                    <th>Chi tiết đơn hàng</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($userOrders as $order): ?>
                    <tr>
                        <td><?= htmlspecialchars($order->customer_name) ?></td>
                        <td><?= htmlspecialchars($order->customer_phone) ?></td>
                        <td><?= htmlspecialchars($order->customer_address) ?></td>
                        <td><?= number_format($order->total_amount, 0, ',', '.') ?> đ</td>
                        <td><?= htmlspecialchars($order->created_at) ?></td>
                        <td><a href="order_detail_user.php?order_id=<?= $order->order_id ?>">Xem chi tiết</a></td>
                        <td>
                            <?php
                            // Display order status
                            $status = $order->order_status ?? 'Pending';
                            if ($status === 'Accepted') {
                                echo 'Được chấp nhận';
                            } elseif ($status === 'Rejected') {
                                echo 'Đã bị từ chối';
                            } else {
                                echo 'Đang chờ xác nhận';
                            }
                            ?>
                        </td>
                        <td>
                            <form action="" method="POST" style="display:inline;">
                                <input type="hidden" name="order_id" value="<?= $order->order_id ?>">
                                <button type="submit" class="btn btn-danger btn-sm"
                                    <?php if ($status === 'Accepted'): ?> disabled <?php endif; ?>
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng không?');">
                                    <i class="fas fa-trash"></i> Hủy đơn
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="container">
        <h2 class="text-center mt-5">Danh sách liên hệ của bạn</h2>
        <div class="row">
            <div class="col-md-6 offset-md-3 text-center">
                <p>Các thông tin bạn đã gửi</p>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <a href="feedback.php" class="btn btn-primary mb-3">
                    <i class="fa fa-plus"></i> Thêm phản hồi</a>
                    <table id="contacts" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th scope="col">Họ Tên</th>
            <th scope="col">Email</th>
            <th scope="col">Số điện thoại</th>
            <th scope="col">Chủ đề</th>
            <th scope="col">Nội dung</th>
            <th scope="col">Ngày tạo</th>
            <th scope="col">Trạng thái trả lời</th>
            <th scope="col">Xem chi tiết</th>
            <th scope="col">Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($contacts as $contact): ?>
            <tr>
                <td><?= htmlspecialchars($contact->fullname) ?></td>
                <td><?= htmlspecialchars($contact->email) ?></td>
                <td><?= htmlspecialchars($contact->phone) ?></td>
                <td><?= htmlspecialchars($contact->subject) ?></td>
                <td><?= htmlspecialchars($contact->message) ?></td>
                <td><?= htmlspecialchars($contact->created_at) ?></td>
                <td>
                    <?= empty($contact->answer) ? "Chưa trả lời" : "Đã trả lời" ?>
                </td>
                <td>
                    <a href="contact.php?contact_id=<?= $contact->id ?>" class="btn btn-info btn-sm">Xem chi tiết</a>
                </td>
                <td>
                    <form action="" method="POST" style="display:inline;">
                        <input type="hidden" name="contact_id" value="<?= $contact->id ?>">
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa không?');">
                            <i class="fas fa-trash"></i> Xóa
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

            </div>
        </div>
    </div>

    <script src="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.8/r-3.0.2/sp-2.3.1/datatables.min.js"></script>
    <script>
        new DataTable('#contacts', {
            responsive: true,
            pagingType: 'simple_numbers'
        });
    </script>

    <?php include_once __DIR__ . '/../src/partials/footer.php'; ?>
</body>

</html>
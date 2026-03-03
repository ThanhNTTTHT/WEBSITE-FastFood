<?php
session_start();

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/classes/User.php';

if (isset($_SESSION['user_id'])) {
    // Nếu người dùng đã đăng nhập, kiểm tra quyền và chuyển hướng tương ứng
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php"); // Trang quản trị admin
        exit();
    } else {
        header("Location: indexUser.php"); // Trang người dùng
        exit();
    }
}

if (isset($_POST["submit"])) {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    $email = htmlspecialchars($_POST['email']);
    $repass = htmlspecialchars($_POST['repass']);

    $user = new User($PDO, null, $username, $email, $password);
    $userId = $user->register($repass);

    if (is_numeric($userId)) {
        if ($user->updateInfo()) {
            echo "<script>alert('Đăng ký thành công.');</script>";
        } else {
            echo "<script>alert('Đăng ký thành công nhưng không thể cập nhật thông tin.');</script>";
        }
    } else {
        echo "<script>alert('$userId');</script>";
    }
}

if (isset($_POST["login"])) {
    $name = htmlspecialchars($_POST["name"]);
    $userpass = $_POST["userpassword"];

    // Tạo đối tượng User để kiểm tra đăng nhập
    $user = new User($PDO, null, $name, null, null);
    $login = $user->login($userpass);

    if ($login === true) {
        // Lấy thông tin người dùng từ cơ sở dữ liệu
        $stmt = $PDO->prepare("SELECT * FROM users WHERE name = ?");
        $stmt->bindParam(1, $name);
        $stmt->execute();
        $userRow = $stmt->fetch(PDO::FETCH_ASSOC); // Lấy thông tin người dùng

        if ($userRow) {
            // Kiểm tra mật khẩu đã mã hóa với mật khẩu nhập vào
            if (password_verify($userpass, $userRow['pass'])) {
                // Lưu thông tin vào session
                $_SESSION['user_id'] = $userRow['id'];
                $_SESSION['username'] = $userRow['name'];
                $_SESSION['role'] = $userRow['role']; // Lưu quyền (admin/user) vào session

                // Chuyển hướng đến trang tương ứng
                if ($_SESSION['role'] == 'admin') {
                    header("Location: admin/dashboard.php"); // Trang admin
                } else {
                    header("Location: indexUser.php"); // Trang người dùng
                }
                exit();
            } else {
                echo "<script>alert('Mật khẩu không chính xác.');</script>";
            }
        } else {
            echo "<script>alert('Người dùng không tồn tại.');</script>";
        }
    } else {
        echo "<script>alert('$login');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<?php include_once __DIR__ . '/../src/partials/header.php'; ?>
<head>
    <link rel="icon" href="img/logo.jpg" type="image/png">
<title>Đăng nhập/Đăng ký</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/st.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/style-2.css">
</head>
<body>
    <?php include_once __DIR__ . '/../src/partials/navbar.php'; ?>
    <div id="login-fo d-flex justify-content-center align-items-center vh-100" style="padding-top: 50px; padding-bottom: 50px;">
        <div class="container cont" id="container" style="width: 780px; height: 480px;">
            <!-- Đăng ký -->
            <div class="form-container sign-up">
                <form action="" method="post">
                    <h1>Đăng ký với</h1>
                    <div class="social-icons">
                        <a style="color: red;" href="#" class="icon"><i class="fa fa-google-plus"></i></a>
                        <a style="color: blue;" href="#" class="icon"><i class="fa fa-facebook-f"></i></a>
                        <a style="color: black;" href="#" class="icon"><i class="fa fa-github"></i></a>
                        <a style="color: red;" href="#" class="icon"><i class="fa fa-linkedin"></i></a>
                    </div>
                    <span>Hoặc đăng ký email</span>
                    <input type="text" name="username" placeholder="Tên đăng nhập" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Mật khẩu" required>
                    <input type="password" name="repass" placeholder="Nhập lại mật khẩu" required>
                    <button type="submit" name="submit">Đăng Ký</button>
                </form>
            </div>
            <!-- Đăng nhập -->
            <div class="form-container sign-in">
                <form action="" method="post" autocomplete="off">
                    <h1>Đăng Nhập</h1>
                    <div class="social-icons" style="color: blue;">
                        <a style="color: red;" href="#" class="icon"><i class="fa fa-google-plus"></i></a>
                        <a style="color: blue;" href="#" class="icon"><i class="fa fa-facebook-f"></i></a>
                        <a style="color: black;" href="#" class="icon"><i class="fa fa-github"></i></a>
                        <a style="color: red;" href="#" class="icon"><i class="fa fa-linkedin"></i></a>
                    </div>
<span>Hoặc đăng nhập</span>
                    <input type="text" name="name" placeholder="Tên đăng nhập" required>
                    <input type="password" name="userpassword" placeholder="Mật khẩu" required>
                    <a style="color: blue;" href="#">Quên Mật Khẩu?</a>
                    <button type="submit" name="login">Đăng nhập</button>
                </form>
            </div>
            <div class="toggle-container">
                <div class="toggle">
                    <div class="toggle-panel toggle-left">
                        <h1>Chào mừng đến với 3T store</h1>
                        <p>Nếu có tài khoản đăng nhập tại đây</p>
                        <button class="hidden" id="login">Đăng nhập</button>
                    </div>
                    <div class="toggle-panel toggle-right">
                        <h1>Chào mừng bạn</h1>
                        <p>Hãy đăng ký tài khoản để được mua hàng nếu chưa có tài khoản</p>
                        <button class="hidden" id="register">Đăng ký</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const container = document.getElementById("container");
        const rebtn = document.getElementById("register");
        const logbtn = document.getElementById("login");
        rebtn.addEventListener('click', () => {
            container.classList.add("active");
        });
        logbtn.addEventListener('click', () => {
            container.classList.remove("active");
        });
    </script>
</body>
</html>
<?php include_once __DIR__ . '/../src/partials/footer.php'; ?>
<?php

class User {
    private $id;
    private $name;
    private $email;
    private $password;
    private ?PDO $PDO;

    public function __construct($PDO, $id = null, $name = null, $email = null, $password = null) {
        $this->PDO = $PDO;
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    // Đăng ký 
    public function register($repass) {
        $stmt = $this->PDO->prepare("SELECT * FROM users WHERE name = ? OR email = ?");
        $stmt->bindParam(1, $this->name);
        $stmt->bindParam(2, $this->email);
        $stmt->execute();
        $result = $stmt->fetchAll();

        if (count($result) > 0) {
            return "Tên người dùng hoặc email đã được sử dụng.";
        } else {
            if ($this->password === $repass) {
                $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
                $created_at = date('Y-m-d H:i:s');

                $stmt = $this->PDO->prepare("INSERT INTO users (name, email, pass, created_at) VALUES (?, ?, ?, ?)");
                $stmt->bindParam(1, $this->name);
                $stmt->bindParam(2, $this->email);
                $stmt->bindParam(3, $hashed_password);
                $stmt->bindParam(4, $created_at);
                $stmt->execute();

                $this->id = $this->PDO->lastInsertId();
                return $this->id;
            } else {
                return "Mật khẩu không khớp.";
            }
        }
    }

    public function updateInfo() {
        $stmt = $this->PDO->prepare("INSERT INTO info (user_id) VALUES (?)");
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }

    // Đăng nhập
    public function login($userpass) {
        $stmt = $this->PDO->prepare("SELECT * FROM users WHERE name = ?");
        $stmt->bindParam(1, $this->name);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($row) {
            // Kiểm tra mật khẩu có khớp không
            if (password_verify($userpass, $row["pass"])) {
                // Thiết lập các biến session
                $_SESSION["login"] = true;
                $_SESSION["id"] = $row["id"];
                $_SESSION["username"] = $row["name"];
                $_SESSION['user_id'] = $row["id"];
                $_SESSION['role'] = $row['role'];  // Lưu quyền của người dùng
    
                // Cập nhật thời gian cập nhật tài khoản
                $updated_at = date('Y-m-d H:i:s');
                $stmt = $this->PDO->prepare("UPDATE users SET updated_at = ? WHERE id = ?");
                $stmt->bindParam(1, $updated_at);
                $stmt->bindParam(2, $row["id"]);
                $stmt->execute();
    
                // Chuyển hướng đến trang phù hợp (admin hoặc user)
                if ($_SESSION['role'] == 'admin') {
                    header("Location: admin/dashboard.php");  // Trang admin
                } else {
                    header("Location: index.php");  // Trang người dùng
                }
                exit();  // Dừng script để không tiếp tục mã ở dưới
            } else {
                return "Mật khẩu không đúng.";
            }
        } else {
            return "Tài khoản không tồn tại.";
        }
    }
    
    public function getName() {
        return $this->name;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getId() {
        return $this->id;
    }

    public static function getUserById($PDO, $id) {
        $stmt = $PDO->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bindParam(1, $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return new User($PDO, $row["id"], $row["name"], $row["email"], $row["pass"]);
        }
        return null;
    }

    public static function logout() {
        session_unset();
        session_destroy();
    }
}

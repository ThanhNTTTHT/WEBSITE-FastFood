<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Đặt biểu tượng trang web -->
    <link rel="icon" href="img/logo.jpg" type="image/png">
    <title>Giới thiệu</title>
    <!-- Liên kết tệp CSS cho giao diện trang Giới thiệu -->
    <link rel="stylesheet" href="css/style-2.css">
</head>

<body>
    <!-- Bao gồm phần thanh điều hướng (navbar) của trang -->
    <?php include_once __DIR__ . '/../src/partials/navbar.php' ?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-sm-4">
                <!-- Tiêu đề phần giới thiệu -->
                <h2 style="text-align: center;">Giới thiệu về 3T Store</h2>
                
                <!-- Hiển thị logo của  -->
                <div class="fakeimg" style="text-align: center;">
                    <img src="img/logo.jpg" style="display: block; margin: auto; width: 70%; border-radius: 50%;" alt="">
                </div>
                
                <!-- Mô tả về trang web  -->
                <p>Trang web bán thức ăn của chúng tôi cung cấp đa dạng các món ăn và nước uống.</p>
            </div>
            <div class="col-sm-8">
                <!-- Tiêu đề về chương trình khai trương của -->
                <h1 style="text-align: center;">Khai Trương 3T Store </h1>
                
                <!-- Hiển thị hình ảnh khuyến mãi của cửa hàng -->
                <div class="fakeimg" style="text-align: center;">
                    <img src="img/Sale-3.webp" style="display: block; margin: auto; width: 90%; border-radius: 5px;" alt="khuyenmai">
                </div>
                
                <!-- Mô tả chi tiết chương trình khuyến mãi -->
                <p>Chương Trình</p>
                <p>Nhân dịp khuyến mãi đặc biệt, chúng tôi giảm ngay 55% cho tất cả các sản phẩm trong cửa hàng. Đây là cơ hội tuyệt vời để bạn đi thưởng thức các món ăn và thức uống tại của hàng.
                    Đừng bỏ lỡ! Mua ngay để tiết kiệm và thưởng thức những món ăn chất lượng với giá cực hấp dẫn.</p>

                <!-- Mô tả về các ưu đãi khi mua -->
                <h2 class="mt-5">Hơn thế nữa khi mua thức ăn có thể nhận thêm quà</h2>
                <h5>Từ ngày 01/12 đến hết quà</h5>
                
                <!-- Hiển thị hình ảnh quà tặng khi mua  -->
                <div class="fakeimg" style="text-align: center;">
                    <img src="img/gift.jpg" style="display: block; margin: auto; width: 50%; border-radius: 5px;" alt="quatang">
                </div>
                
                <!-- Mô tả chi tiết các ưu đãi và quà tặng -->
                <p>Ưu Đãi</p>
                <p>Chúng tôi không chỉ mang đến cho bạn những món ăn thức uống với giá ưu đãi, mà còn dành tặng nhiều quà tặng hấp dẫn! Khi mua tại cửa hàng của chúng tôi, bạn sẽ nhận được:
                    <br>
                    + <a href="#">Các món ăn tặng kèm:</a> Các món miễn phí cho đơn hàng của bạn. <br>
                    + <a href="#">Túi có in logo cửa hàng:</a> Được thiết kế độc quyền, giúp bạn đựng đồ dùng một cách dễ dàng. <br>
                    + <a href="#">Mã Giảm Giá:</a> Giảm thêm 10% cho lần mua tiếp theo. <br>
                    Đừng bỏ lỡ cơ hội này! Ăn ngay hôm nay để vừa được những ưu đãi và những phần quà ý nghĩa.
                </p>
            </div>
        </div>
    </div>

    <!-- Bao gồm phần footer của trang -->
    <?php include_once __DIR__ . '/../src/partials/footer.php' ?>

</body>

</html>

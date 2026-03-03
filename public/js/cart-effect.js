function handleAddToCart(event, isLoggedIn) {
  event.preventDefault();

  // Kiểm tra trạng thái đăng nhập
  if (!isLoggedIn) {
    alert("Vui lòng đăng nhập để thực hiện giao dịch này.");
    window.location.href = "login1.php"; // Chuyển hướng đến trang đăng nhập nếu chưa đăng nhập
    return;
  }

  const form = event.target;
  const productId = form.querySelector("input[name='product_id']").value;
  const cartIcon = document.getElementById("cart-icon");
  const cartCount = document.getElementById("cart-count");

  // Hiệu ứng bay lên giỏ hàng (nếu cần)
  const productImg = form.closest(".item").querySelector("img").cloneNode(true);
  productImg.style.position = "fixed";
  productImg.style.width = "50px";
  productImg.style.height = "50px";
  productImg.style.zIndex = "1000";
  productImg.style.transition = "all 1s ease";
  document.body.appendChild(productImg);

  const startRect = form.closest(".item").getBoundingClientRect();
  const endRect = cartIcon.getBoundingClientRect();
  productImg.style.left = `${startRect.left}px`;
  productImg.style.top = `${startRect.top}px`;

  setTimeout(() => {
    productImg.style.left = `${endRect.left}px`;
    productImg.style.top = `${endRect.top}px`;
    productImg.style.width = "20px";
    productImg.style.height = "20px";
  }, 100);

  productImg.addEventListener("transitionend", () => {
    productImg.remove();
  });

  // Gửi yêu cầu AJAX để thêm sản phẩm vào giỏ hàng
  const xhr = new XMLHttpRequest();
  xhr.open("POST", "add_to_cart.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onload = function () {
    if (xhr.status === 200) {
      const response = JSON.parse(xhr.responseText);
      if (response.cartCount !== undefined) {
        cartCount.textContent = response.cartCount;
      } else {
        console.error("Không thể cập nhật giỏ hàng");
      }
    }
  };
  xhr.onerror = function () {
    console.error("Lỗi khi gửi yêu cầu AJAX");
  };
  xhr.send(`product_id=${productId}&action=add`);
}

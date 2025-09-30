<?php

if (isset($_POST['add_to_cart'])) {
    // Kiểm tra nếu người dùng chưa đăng nhập
    if ($user_id == '') {
        header('location:login.php');
        exit;
    }

    // Lấy giá trị và xử lý
    $pid = isset($_POST['pid']) ? htmlspecialchars($_POST['pid'], ENT_QUOTES, 'UTF-8') : '';
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') : '';
    $price = isset($_POST['price']) ? htmlspecialchars($_POST['price'], ENT_QUOTES, 'UTF-8') : '';
    $image = isset($_POST['image']) ? htmlspecialchars($_POST['image'], ENT_QUOTES, 'UTF-8') : '';
    $qty = isset($_POST['qty']) ? max(1, min((int)$_POST['qty'], 99)) : 1; // Đảm bảo số lượng trong khoảng 1-99

    try {
        // Kiểm tra nếu sản phẩm đã có trong giỏ hàng
        $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE pid = ? AND user_id = ?");
        $check_cart_numbers->execute([$pid, $user_id]);

        if ($check_cart_numbers->rowCount() > 0) {
         // Cập nhật số lượng sản phẩm trong giỏ hàng
         $update_cart = $conn->prepare("UPDATE `cart` SET quantity = quantity + ? WHERE pid = ? AND user_id = ?");
         $update_cart->execute([$qty, $pid, $user_id]);
         $message[] = 'Số lượng sản phẩm đã được cập nhật!';
      } else {
            // Thêm sản phẩm mới vào giỏ hàng
            $insert_cart = $conn->prepare("INSERT INTO `cart` (user_id, pid, name, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_cart->execute([$user_id, $pid, $name, $price, $qty, $image]);
            $message[] = 'Sản phẩm đã được thêm vào giỏ hàng!';
      }     
    } catch (PDOException $e) {
        // Xử lý lỗi cơ sở dữ liệu
        error_log("Lỗi cơ sở dữ liệu: " . $e->getMessage());
        $message[] = 'Đã xảy ra lỗi khi thêm sản phẩm vào giỏ hàng!';
    }
}

// Truyền thông báo ra ngoài giao diện
if (!empty($message)) {
    foreach ($message as $msg) {
        echo "<script>alert('" . addslashes($msg) . "');</script>";
    }
}
?>

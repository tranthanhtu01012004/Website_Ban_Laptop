<?php

include 'components/connect.php';

session_start();

if (isset($_SESSION['user_id'])) {
   $user_id = $_SESSION['user_id'];
} else {
   $user_id = '';
   header('location:home.php');
};

if (isset($_POST['submit'])) {

   // Làm sạch dữ liệu đầu vào bằng cách sử dụng htmlspecialchars
   $name = $_POST['name'];
   $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
   $number = $_POST['number'];
   $number = htmlspecialchars($number, ENT_QUOTES, 'UTF-8');
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_EMAIL);  // Dùng FILTER_SANITIZE_EMAIL cho email
   $method = $_POST['method'];
   $method = htmlspecialchars($method, ENT_QUOTES, 'UTF-8');
   $address = $_POST['address'];
   $address = htmlspecialchars($address, ENT_QUOTES, 'UTF-8');
   $total_products = $_POST['total_products'];
   $total_price = $_POST['total_price'];

   // Kiểm tra giỏ hàng của người dùng
   $check_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
   $check_cart->execute([$user_id]);

   if ($check_cart->rowCount() > 0) {

      if ($address == '') {
         $message[] = 'Vui lòng thêm địa chỉ của bạn!';
      } else {
   
         // Thêm đơn hàng vào cơ sở dữ liệu
         $insert_order = $conn->prepare("INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price) VALUES(?,?,?,?,?,?,?,?)");
         $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $total_products, $total_price]);
   
         // Xóa giỏ hàng sau khi đặt hàng
         $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
         $delete_cart->execute([$user_id]);
   
         // Gán thông báo đặt hàng thành công
         echo "<script>
                  window.onload = function() {
                     Swal.fire({
                        icon: 'success',
                        title: 'Đặt hàng thành công!',
                        text: 'Đơn hàng của bạn đã được ghi nhận!',
                        confirmButtonText: 'OK',
                        allowOutsideClick: false
                     }).then((result) => {
                        if (result.isConfirmed) {
                           window.location.href = 'home.php';
                        }
                     });
                  };
               </script>";
      }
   } else {
      $message[] = 'Giỏ hàng của bạn không có gì!';
   }
   
}
include './convert_currency.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Thanh toán</title>
   <link rel="shortcut icon" href="./imgs/icon.png" type="image/x-icon">
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</head>

<body>

   <!-- header section starts  -->
   <?php include 'components/user_header.php'; ?>
   <!-- header section ends -->

   <div class="heading">
      <h3>Thủ tục thanh toán</h3>
      <p><a href="home.php">Trang chủ</a> <span> / Thanh toán</span></p>
   </div>

   <section class="checkout">

      <h1 class="title">Tổng đơn hàng</h1>

      <form action="" method="post">

         <div class="cart-items">
            <h3>Các mặt hàng trong giỏ hàng</h3>
            <?php
            $grand_total = 0;
            $cart_items[] = '';
            $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $select_cart->execute([$user_id]);
            if ($select_cart->rowCount() > 0) {
               while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                  $cart_items[] = $fetch_cart['name'] . ' (' . currency_format($fetch_cart['price']) . ' x ' . $fetch_cart['quantity'] . ')';
                  $total_products = implode($cart_items);
                  $grand_total += ($fetch_cart['price'] * $fetch_cart['quantity']);
            ?>
                  <p><span class="name"><?= $fetch_cart['name']; ?></span><span class="price"><?php echo currency_format($fetch_cart['price']); ?> x <?= $fetch_cart['quantity']; ?></span></p>

            <?php
               }
            } else {
               echo '<p class="empty">Giỏ hàng của bạn không có gì!</p>';
            }
            ?>
            <p class="grand-total"><span class="name">Tổng cộng :</span><span class="price"><?php echo currency_format($grand_total); ?></span></p>
            <a href="cart.php" class="btn">Xem giỏ hàng</a>
         </div>

         <input type="hidden" name="total_products" value="<?= $total_products; ?>">
         <input type="hidden" name="total_price" value="<?= $grand_total; ?>" value="">

         <!-- Thông tin người dùng từ cơ sở dữ liệu -->
         <input type="hidden" name="name" value="<?= $fetch_profile['name'] ?>">
         <input type="hidden" name="number" value="<?= $fetch_profile['number'] ?>">
         <input type="hidden" name="email" value="<?= $fetch_profile['email'] ?>">
         <input type="hidden" name="address" value="<?= $fetch_profile['address'] ?>">

         <div class="user-info">
            <h3>Thông tin của bạn</h3>
            <p><i class="fas fa-user"></i><span><?= $fetch_profile['name'] ?></span></p>
            <p><i class="fas fa-phone"></i><span><?= $fetch_profile['number'] ?></span></p>
            <p><i class="fas fa-envelope"></i><span><?= $fetch_profile['email'] ?></span></p>
            <a href="update_profile.php" class="btn">Cập nhật thông tin</a>
            <h3>Địa chỉ giao hàng</h3>
            <p><i class="fas fa-map-marker-alt"></i><span><?php if ($fetch_profile['address'] == '') {
                                                               echo 'Vui lòng nhập địa chỉ của bạn!';
                                                            } else {
                                                               echo $fetch_profile['address'];
                                                            } ?></span></p>
            <a href="update_address.php" class="btn">Cập nhật địa chỉ</a>
            <select name="method" class="box" required>
               <option value="" disabled selected>Chọn phương thức thanh toán --</option>
               <option value="MoMo">MoMo</option>
               <option value="ZaloPay">ZaloPay</option>
               <option value="Visa">Visa</option>
               <option value="PayPal">PayPal</option>
            </select>
            <input type="submit" value="Đặt Hàng" class="btn <?php if ($fetch_profile['address'] == '') {
                                                                  echo 'disabled';
                                                               } ?>" style="width:100%; background:var(--red); color:var(--white);" name="submit">
         </div>

      </form>

   </section>

   <!-- footer section starts  -->
   <?php include 'components/footer.php'; ?>
   <!-- footer section ends -->

   <!-- custom js file link  -->
   <script src="js/script.js"></script>

</body>

</html>

<?php

include 'components/connect.php';

session_start();

if (isset($_SESSION['user_id'])) {
   $user_id = $_SESSION['user_id'];
} else {
   $user_id = '';
};

if (isset($_POST['submit'])) {

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_EMAIL);  // Lọc email để tránh lỗi SQL injection

   $pass = $_POST['pass'];
   $pass = htmlspecialchars($pass);  // Sử dụng htmlspecialchars để bảo vệ khỏi XSS

   // Kiểm tra xem email có tồn tại trong cơ sở dữ liệu không
   $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
   $select_user->execute([$email]);
   $row = $select_user->fetch(PDO::FETCH_ASSOC);

   if ($select_user->rowCount() > 0) {
      // Kiểm tra mật khẩu đã mã hóa với mật khẩu nhập vào
      if (password_verify($pass, $row['password'])) {
         $_SESSION['user_id'] = $row['id'];
         $username = html_entity_decode($row['name'], ENT_QUOTES, 'UTF-8'); // Giải mã HTML thành ký tự gốc
         echo "<script>
                 alert('Chào mừng bạn quay trở lại, " . $username . "!');
                 window.location.href = 'home.php';
               </script>";
         exit;
      }else {
          $message[] = 'Sai mật khẩu!';
      }
  } else {
      $message[] = 'Sai tài khoản hoặc mật khẩu!';
  }
  
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Đăng nhập</title>
   <link rel="shortcut icon" href="./imgs/icon.png" type="image/x-icon">
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>

<body>

   <!-- header section starts  -->
   <?php include 'components/user_header.php'; ?>
   <!-- header section ends -->

   <section class="form-container">

      <form action="" method="post">
         <h3>Đăng nhập</h3>
         <input type="email" name="email" required placeholder="Nhập email của bạn" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="password" name="pass" required placeholder="Nhập mật khẩu của bạn" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="submit" value="Đăng nhập" name="submit" class="btn">
         <p>Bạn chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
         <p>Bạn là quản trị viên? <a href="admin/admin_login.php">Admin</a></p>
      </form>

   </section>

   <?php
   if (isset($message)) {
      foreach ($message as $msg) {
         echo '<p class="message">'.$msg.'</p>';
      }
   }
   ?>

   <?php include 'components/footer.php'; ?>

   <!-- custom js file link  -->
   <script src="js/script.js"></script>

</body>

</html>

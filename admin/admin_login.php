<?php

include '../components/connect.php';

session_start();

if (isset($_POST['submit'])) {

   $name = $_POST['name'];
   $pass = $_POST['pass']; 

   // Truy vấn cơ sở dữ liệu để lấy mật khẩu đã mã hóa
   $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE name = ?");
   $select_admin->execute([$name]);
   
   if ($select_admin->rowCount() > 0) {
      $fetch_admin = $select_admin->fetch(PDO::FETCH_ASSOC);
      
      // Kiểm tra mật khẩu bằng password_verify
      if (password_verify($pass, $fetch_admin['password'])) {
         $_SESSION['admin_id'] = $fetch_admin['id'];
         header('location:../admin/dashboard.php');
      } else {
         $message[] = 'Tên đăng nhập hoặc mật khẩu không chính xác!';
      }
   } else {
      $message[] = 'Tên đăng nhập hoặc mật khẩu không chính xác!';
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
   <link rel="shortcut icon" href="../imgs/icon.png" type="image/x-icon">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/admin_style.css">
</head>

<body>

   <?php
   if (isset($message)) {
      foreach ($message as $message) {
         echo '
      <div class="message">
         <span>' . $message . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
      }
   }
   ?>

   <section class="form-container">

      <form action="" method="POST">
         <h3>Đăng nhập</h3>
         <input type="text" name="name" maxlength="20" required placeholder="Nhập tên người dùng của bạn" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="password" name="pass" maxlength="20" required placeholder="Nhập mật khẩu của bạn" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="submit" value="Đăng nhập" name="submit" class="btn">
      </form>

   </section>

</body>

</html>

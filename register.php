<?php

include 'components/connect.php';

session_start();

if (isset($_SESSION['user_id'])) {
   $user_id = $_SESSION['user_id'];
} else {
   $user_id = '';
};

if (isset($_POST['submit'])) {

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_FULL_SPECIAL_CHARS);  

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_EMAIL);  

   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_NUMBER_INT);  

   $pass = $_POST['pass'];
   $pass = password_hash($pass, PASSWORD_DEFAULT); 

   $cpass = $_POST['cpass'];
   $cpass = password_hash($cpass, PASSWORD_DEFAULT); 

   // Kiểm tra xem email hoặc số điện thoại đã tồn tại chưa
   $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? OR number = ?");
   $select_user->execute([$email, $number]);
   $row = $select_user->fetch(PDO::FETCH_ASSOC);

   if ($_POST['pass'] != $_POST['cpass']) {
      $message[] = 'Mật khẩu không khớp!';
  } else {
      $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
      $cpass = password_hash($_POST['cpass'], PASSWORD_DEFAULT);
  
      $address = isset($_POST['address']) ? $_POST['address'] : 'Chưa có địa chỉ';
      $address = filter_var($address, FILTER_SANITIZE_STRING);
  
      $insert_user = $conn->prepare("INSERT INTO `users`(name, email, number, password, address) VALUES(?,?,?,?,?)");
      $insert_user->execute([$name, $email, $number, $pass, $address]);
  
      // Kiểm tra và tạo session người dùng
      $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
      $select_user->execute([$email]);
      $row = $select_user->fetch(PDO::FETCH_ASSOC);
  
      if ($select_user->rowCount() > 0) {
          $_SESSION['user_id'] = $row['id'];
  
          // Thông báo đăng ký thành công và chuyển hướng
          echo "<script>
                  alert('Đăng ký thành công!');
                  window.location.href = 'home.php';
                </script>";
          exit;
      }
  }
  
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Đăng ký</title>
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
         <h3>Đăng ký</h3>
         <input type="text" name="name" required placeholder="Nhập họ và tên của bạn" class="box" maxlength="50">
         <input type="email" name="email" required placeholder="Nhập email của bạn" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="number" name="number" required placeholder="Nhập số điện thoại" class="box" min="0" max="9999999999" maxlength="10">
         <input type="password" name="pass" required placeholder="Nhập mật khẩu của bạn" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="password" name="cpass" required placeholder="Xác nhận lại mật khẩu" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
         <input type="submit" value="Đăng ký" name="submit" class="btn">
         <p>Bạn đã có tài khoản? <a href="login.php">Đăng nhập ngay</a></p>
      </form>

   </section>

   <?php include 'components/footer.php'; ?>

   <!-- custom js file link  -->
   <script src="js/script.js"></script>

</body>

</html>

<?php
include 'components/connect.php';
session_start();
if(isset($_SESSION['user_id'])){
    $user_id =$_SESSION['user_id'];
}else{
    $user_id ='';
};

if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_STRING);
    $pass = sha1($_POST['pass']);
    $pass = filter_var($pass,FILTER_SANITIZE_STRING);

    $select_user = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $select_user->execute([$email, $pass]);
    $row = $select_user->fetch(PDO::FETCH_ASSOC);

    if($select_user->rowCount()>0){
        $_SESSION['user_id'] = $row['id'];
        header('location:home.php');
    }else{
        $message[] = 'Sorry Incorrect username or Password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

 <link rel="stylesheet" href ="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/> 
  
 <!--custom css file link-->
        <link rel="stylesheet" href="css/style.css"/> 

</head>
<body>
<?php include 'components/user_header.php'; ?> 

<section class = "form-cointainer">
    <form action="" method="post">
        <h3>Login Here Now!!</h3>
      <input types="email" name="email" required placeholder="Enter Your Email ID" maxlength="50"
      class="box" oninput="this.value = this.value.replace(/\s/g,'')">

      <input types="password" name="pass" required placeholder="Enter Your Password" maxlength="20"
      class="box" oninput="this.value = this.value.replace(/\s/g,'')">

      <input type="submit" value = "Login Now" class="btn" name = "submit">

        <p>Don't have an Account??</p>
        <a href="user_register.php" class="option-btn">Register Now</a> 
 </form>
</section>
<?php include 'components/footer.php'; ?>
<script src="js/script.js"></script> 

   
</body>
</html>


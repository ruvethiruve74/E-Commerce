<?php
include('components/connect.php');
session_start();

$user_id = '';
if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];
}

if(isset($_POST['submit'])){
    $name =$_POST['name'];
    $name =filter_var($name, FILTER_SANITIZE_STRING);
    $email =$_POST['email'];
    $email =filter_var($email, FILTER_SANITIZE_STRING);
    $pass =$_POST['pass'];
    $pass =filter_var($pass, FILTER_SANITIZE_STRING);
    $cpass =$_POST['cpass'];
    $cpass =filter_var($cpass, FILTER_SANITIZE_STRING);

$select_user = $conn->prepare("SELECT * FROM users WHERE email = ?");
$select_user->execute([$email,]);
$row = $select_user->fetch(PDO::FETCH_ASSOC);
if($select_user->rowCount()>0){
    $message[] = 'Email Already Exists!! Try with another Email';

}else{
    $insert_user = $conn->prepare("INSERT INTO users (name, email, password) VALUES(?,?,?)");
    $insert_user->execute([$name,$email,$cpass]);
    $message[] = "Registration Successfull, Login Now please!!";
}

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=|, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href ="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/> 
  
 <!--custom css file link-->
        <link rel="stylesheet" href="css/style.css"/> 
</head>
<body>
    <?php include 'components/user_header.php'; ?> 
       
       <section class= "form-container">
        <form action="" method="post">
             <h3>Register Here Now</h3>
             <input type="name" name="name" required placeholder="Enter Your Username" maxlength="20"
             class="box">

             <input type="email" name="email" required placeholder="Enter Your Email ID" maxlength="50"
             class="box" oninput="this.value = this.value.replace(/\s/g,'')">

             <input type="password" name="pass" required placeholder="Enter Your Password" maxlength="20"
             class="box" oninput="this.value = this.value.replace(/\s/g,'')">

             <input type="password" name="cpass" required placeholder="Confirm Your Password" maxlength="20"
             class="box" oninput="this.value = this.value.replace(/\s/g,'')">

             <input type="submit" value ="Register Now" class="btn" name = "submit">

            <p>Don't have an Account??</p>

            <a href="user_login.php" class="option-btn">Login Now</a>
        </form>
       </section>

        
 


    <?php include 'components/footer.php'; ?>
    <script src="js/script.js"></script> 
</body>
</html>


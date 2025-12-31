<?php
include 'components/connect.php';
session_start();
if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];
}else{
$user_id = '';

};

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_STRING);

    $update_profile = $conn->prepare("UPDATE userS SET name = ?, email = ?   Where id = ?");
    $update_profile->execute([$name, $email, $user_id]);

    $empty_pass = ''; // This password should be changed
    $prev_pass = $_POST['prev_pass'];
    $old_pass = sha1($_POST['old_pass']);
    $old_pass = filter_var($old_pass, FILTER_SANITIZE_STRING);

    $new_pass = sha1($_POST['new_pass']);
    $new_pass = filter_var($new_pass, FILTER_SANITIZE_STRING);
    $cpass = sha1($_POST['cpass']);
    $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

    if($old_pass == $empty_pass){
        $message[] = "Please Enter Old Password";
    }elseif($old_pass != $prev_pass){
        $message[] = "Old Password Not Matched";
    }elseif($new_pass != $cpass){
        $message[] = "Confirm Password Not Matched";
    }else{
        if($new_pass != $empty_pass){
            $update_admin_pass = $conn-> prepare("UPDATE users SET password = ? WHERE id = ?");
            $update_admin_pass->execute([$cpass, $user_id]);
            $message[] = "Password Updated Successfully";
        }else{
            $message[] = "Please Enter new Password ";
        }
    }   
 } 
 ?>
 
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href ="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/> 
  
 <!--custom css file link-->
        <link rel="stylesheet" href="css/style.css"/> 
 </head>
 <body>
     <?php include 'components/user_header.php'; ?> 

     <section class="form-container">
        <form action= "" method="POST">
            <h3>Update Now</h3>
            <input type="hidden" name = "prev_pass" value="<?=$fetch_profile["password"];?>">
            <input type="text" name = "name" required placeholder="Enter Username" maxlength="20" class="box" value = "<?=$fetch_profile["name"];?>">

            <input type="email" name ="email" required placeholder="Enter your email" maxlength="50"
            class="box" oninput="this.value=this.value.replace(/\s/g,'')"value = "<?=$fetch_profile["email"];?>">

            <input type="password" name ="old_pass" placeholder="Enter Your Old Password"
            maxlength="20" class="box" oninput="this.value=this.value.replace(/\s/g,'')" >

            <input type="password" name ="new_pass" placeholder="Enter Your New Password"
            maxlength="20" class="box" oninput="this.value=this.value.replace(/\s/g,'')" >

            <input type="password" name ="cpass" placeholder="Confirm Your New Password"
            maxlength="20" class="box" oninput="this.value=this.value.replace(/\s/g,'')" >

            <input type = "submit" value = "Update Now" class="btn" name = "submit">

                </form>
     </section>



     <?php include 'components/footer.php'; ?>
    <script src="js/script.js"></script> 
 </body>
 </html>
    




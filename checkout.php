<?php
include 'components/connect.php';
session_start();
if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];
}else{
$user_id = '';
header('location:user_login.php');
};

if(isset($_POST['order'])){
    $name = $_POST['name'];
    $name=filter_var($name, FILTER_SANITIZE_STRING);

    $number = $_POST['number'];
    $number=filter_var($number, FILTER_SANITIZE_STRING);

    $email = $_POST['email'];
    $email=filter_var($email, FILTER_SANITIZE_STRING);

    $method = $_POST['method'];
    $method=filter_var($method, FILTER_SANITIZE_STRING);

    $flat = isset($_POST['flat']) ? $_POST['flat'] : '';
$street = isset($_POST['street']) ? $_POST['street'] : '';
$city = isset($_POST['city']) ? $_POST['city'] : '';
$state = isset($_POST['state']) ? $_POST['state'] : '';
$country = isset($_POST['country']) ? $_POST['country'] : '';
$pin_code = isset($_POST['pin_code']) ? $_POST['pin_code'] : '';

$address = 'flat no. '. $flat .', '. $street .', '. $city .', '. $state .', '. $country .' - '. $pin_code;
$address = filter_var($address, FILTER_SANITIZE_STRING);


   $total_products = $_POST['total_products'];
   $total_price = $_POST['total_price'];

   $check_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
   $check_cart->execute([$user_id]);

   if($check_cart->rowCount() > 0){
    $insert_order = $conn->prepare("INSERT INTO orders (user_id, name, number, email, method, address, total_products, total_price) VALUES(?,?,?,?,?,?,?,?)");

    $insert_order->execute([$user_id,$name, $number, $email, $method, $address,
    $total_products, $total_price]);
    $delete_cart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $delete_cart->execute([$user_id]);
    $message[] = 'Order Placed Successfully!';
header('Location: orders.php');
exit;
   }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href ="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/> 
  
 <!--custom css file link-->
        <link rel="stylesheet" href="css/style.css"/>

</head>
<body>
    
    <?php include 'components/user_header.php'; ?> 
    <section class="checkout-orders">
        <form action="" method = "POST">
            <h3>Your Orders</h3>
            <div class="display_orders">
                <?php
                 $grand_total = 0;
                 $cart_items=[];
                 $select_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
                 $select_cart->execute([$user_id]);
                 if($select_cart->rowCount() > 0){
                    while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
                        $cart_items[] = $fetch_cart['name'].' ('. $fetch_cart['price'].'
                        x '. $fetch_cart['quantity'].') - ';

                        $total_products = implode($cart_items);
                        $grand_total += ($fetch_cart['price'] * $fetch_cart
                        ['quantity']);

                        ?>
                        <p><?=$fetch_cart['name']; ?><span>(<?='Rs.'.$fetch_cart['price'].'/-
                         x '. $fetch_cart['quantity'];?>) </span></p>

                         <?php
                         }
                        }else{
                            echo '<p class="empty">Your Cart is Empty!!</p>';
                        } 
                        ?>
                        
                        <input type="hidden" name="total_products" value="<?=$total_products; ?>">
                        <input type="hidden" name="total_price" value= "<?=$grand_total; ?>" >
                        <div class="grand-total">Grand Total : <span>Rs. <?=$grand_total; ?>/-
                    </span></div>
                </div>
                <h3>Place Your Orders</h3>
                <div class="flex">
                    <div class="inputBox">
                        <span>Your Name :</span>
                        <input type="text" name ="name" placeholder="Enter Your Name"
                        class="box" maxlength="20" required>
                </div>
                <div class="inputBox">
                    <span>Your Number :</span>
                    <input type="text" name ="number" placeholder="Enter Your Number"
                    class="box"min="0" max="99999999" onkeypress="if(this.value.length == 10) return false;" required>              
                  </div>
                  <div class="inputBox">
                   <span>Your Email :</span>
                    <input type="email" name ="email" placeholder="Enter Your Emailr"
                    class="box" maxlength="50" required>  
                  </div>

                  <div class="inputBox">
                    <span>Payment Method : </span>
                    <select name="method" class="box" required>
                        <option value="cash on delivery">Cash on Delivery</option>
                        <option value="credit card">Credit Cart</option>
                        <option value="paytm">Paytm</option>
                        <option value="paypal">Paypal</option>
                    </select>
                  </div>

                  <div class="inputBox">
                    <span>Address Line 01 :</span>
                    <input type="text" name ="flat" placeholder="Eg. Flat Number"
                    class="box" maxlength="50" required>
                 </div>

                  <div class="inputBox">
                    <span>Address Line 02 :</span>
                    <input type="text" name ="street" placeholder="Eg. Street Name"
                    class="box" maxlength="50" required>
                </div>

                  <div class="inputBox">
                    <span>City :</span>
                    <input type="text" name ="city" placeholder="Eg. Trincomalee"
                    class="box" maxlength="50" required>
                </div>  
                
                <div class="inputBox">
                    <span>State :</span>
                    <input type="text" name ="state" placeholder="Eg. Eastern"
                    class="box" maxlength="50" required>
                </div>

                  <div class="inputBox">
                    <span>Country :</span>
                    <input type="text" name ="country" placeholder="Eg. Srilanka"
                    class="box" maxlength="50" required>
                </div>

                  <div class="inputBox">
                    <span>Pin Code :</span>
                    <input type="text" name ="pin_code" placeholder="Eg. 31000"
                    class="box" min="0" maxlength="99999999" onkeypress="if(this.value.length== 6) return false;" required>
                </div>
            </div>

            <input type="submit" name= "order" class="btn <?=($grand_total > 1)?'' :
            'disabled'; ?>" value = "Place Order">

        </form>
    </section>

    
    <?php include 'components/footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>

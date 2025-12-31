<?php
if(isset($_POST['add_to_wishlist'])){

    if($user_id == ''){
        header('location:user_login.php');    
        exit;
    } else {
        $pid = filter_var($_POST['pid'], FILTER_SANITIZE_STRING);
        $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
        $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
        $image = filter_var($_POST['image'], FILTER_SANITIZE_STRING);

        // Check if item already in wishlist
        $check_wishlist_numbers = $conn->prepare("SELECT * FROM wishlist WHERE name = ? AND user_id = ?");
        $check_wishlist_numbers->execute([$name, $user_id]);

        // Check if item already in cart
        $check_cart_numbers = $conn->prepare("SELECT * FROM cart WHERE name = ? AND user_id = ?");
        $check_cart_numbers->execute([$name, $user_id]);

        if($check_wishlist_numbers->rowCount() > 0){
            $message[] = 'Already added to wishlist';
        } elseif($check_cart_numbers->rowCount() > 0){
            $message[] = 'Already added to cart';
        } else {    
            $insert_wishlist = $conn->prepare("INSERT INTO wishlist (user_id, pid, name, price, image) VALUES (?, ?, ?, ?, ?)");
            $insert_wishlist->execute([$user_id, $pid, $name, $price, $image]);
            $message[] = 'Added to wishlist';
        }
    } 
}

if(isset($_POST['add_to_cart'])){
    if($user_id == ''){
        header('location:user_login.php');
        exit;
    } else {
        $pid = filter_var($_POST['pid'], FILTER_SANITIZE_STRING);
        $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
        $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
        $image = filter_var($_POST['image'], FILTER_SANITIZE_STRING);
        $qty = filter_var($_POST['qty'], FILTER_SANITIZE_STRING);

        // Check if item already in cart
        $check_cart_numbers = $conn->prepare("SELECT * FROM cart WHERE name = ? AND user_id = ?");
        $check_cart_numbers->execute([$name, $user_id]);

        if($check_cart_numbers->rowCount() > 0){
            $message[] = 'Already added to cart';
        } else {
            // Remove from wishlist if exists
            $check_wishlist_numbers = $conn->prepare("SELECT * FROM wishlist WHERE name = ? AND user_id = ?");
            $check_wishlist_numbers->execute([$name, $user_id]);
            if($check_wishlist_numbers->rowCount() > 0){
                $delete_wishlist = $conn->prepare("DELETE FROM wishlist WHERE name = ? AND user_id = ?");
                $delete_wishlist->execute([$name, $user_id]);
            }

            // Insert into cart
            $insert_cart = $conn->prepare("INSERT INTO cart (user_id, pid, name, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_cart->execute([$user_id, $pid, $name, $price, $qty, $image]);
            $message[] = 'Added to cart';
        }
    }
}
?>


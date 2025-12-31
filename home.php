<?php
include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
  $user_id = $_SESSION['user_id'];
}else{
  $user_id = '';
}

if (isset($_POST['add_to_cart'])) {

    if ($user_id == '') {
        header('location:user_login.php');
    } else {
        $pid = $_POST['pid'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $image = $_POST['image'];
        $qty = $_POST['qty'];

        // Check if item already exists in the cart
        $check_cart = $conn->prepare("SELECT * FROM cart WHERE name = ? AND user_id = ?");
        $check_cart->execute([$name, $user_id]);

        if ($check_cart->rowCount() > 0) {
            $message[] = 'This product is already in your cart!';
        } else {
            $insert_cart = $conn->prepare("INSERT INTO cart (user_id, pid, name, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_cart->execute([$user_id, $pid, $name, $price, $qty, $image]);
            $message[] = 'Product added to cart successfully!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>

    <link rel="stylesheet" href="css/style.css"/> 
    <title>Clothing</title>
</head>
<body>
  
<?php include 'components/user_header.php';?>

<div class="home-bg">
  <section class="home">
    <div class="swiper home-slider">
      <div class="swiper-wrapper">

        <div class="swiper-slide slide">
          <div class="image">
            <img src="images/img2.png" alt="">
          </div>
          <div class="content">
            <span>Upto 50% off</span>
            <h3>Latest Women</h3>
            <a href="clothing.php" class="btn">Shop Now</a>
          </div>
        </div>

        <div class="swiper-slide slide">
          <div class="image">
            <img src="images/img3.webp" alt="">
          </div>
          <div class="content">
            <span>Upto 50% off</span>
            <h3>Latest Men</h3>
            <a href="clothing.php" class="btn">Shop Now</a>
          </div>
        </div>

        <div class="swiper-slide slide">
          <div class="image">
            <img src="images/img5.png" alt="">
          </div>
          <div class="content">
            <span>Upto 50% off</span>
            <h3>Latest Kids</h3>
            <a href="shop.php" class="btn">Shop Now</a>
          </div>
        </div>

      </div>
      <div class="swiper-pagination"></div>
    </div>   
  </section>
</div>  


<section class="category">
  <h1 class="heading">Shop by Category</h1>
  <div class="swiper category-slider">
    <div class="swiper-wrapper">

      <a href="category.php?category=Dresses" class="swiper-slide slide">
        <img src="images/home-icon5.webp" alt="">
        <h3>Dresses</h3>
      </a>

      <a href="category.php?category=Shirts" class="swiper-slide slide">
        <img src="images/home-icon1.png" alt="">
        <h3>Shirts</h3>
      </a>

      <a href="category.php?category=T-Shirt" class="swiper-slide slide">
        <img src="images/home-icon6.webp" alt="">
        <h3>T-Shirts</h3>
      </a>

      <a href="category.php?category=Jeans" class="swiper-slide slide">
        <img src="images/home-icon3.webp" alt="">
        <h3>Jeans</h3>
      </a>

      <a href="category.php?category=kidswear" class="swiper-slide slide">
        <img src="images/home-icon2.webp" alt="">
        <h3>Kidswear</h3>
      </a>

    </div>
   
    <div class="swiper-pagination"></div>
  </div>
</section>


<section class="home-products">
  <h1 class="heading">Latest Products</h1>
  <div class="swiper products-slider">
    <div class="swiper-wrapper">
      <?php
        $select_products = $conn->prepare("SELECT * FROM products LIMIT 6");
        $select_products->execute();
        if($select_products->rowCount()>0){
          while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){   
      ?>
      <form action="" method="POST" class="swiper-slide slide">
    <input type="hidden" name="pid" value="<?=$fetch_product['id'];?>">
    <input type="hidden" name="name" value="<?=$fetch_product['name'];?>">
    <input type="hidden" name="price" value="<?=$fetch_product['price'];?>">
    <input type="hidden" name="image" value="<?=$fetch_product['image_01'];?>">

    <!-- Wishlist and Quick View icons -->
    <button class="fas fa-heart" type="submit" name="add_to_wishlist"></button>
    <a href="quick_view.php?pid=<?=$fetch_product['id'];?>" class="fas fa-eye"></a>

    <!-- Product Image -->
    <img src="uploaded_img/<?=$fetch_product['image_01'];?>" alt="" style="width:250px; height:180px; object-fit:cover; border-radius:10px;">

    <!-- Product Name -->
    <div class="name"><?=$fetch_product['name'];?></div>

    <!-- Price + Quantity -->
    <div class="flex">
        <div class="price">
            <span>Rs. </span><?=$fetch_product['price'];?><span>/-</span>
        </div>
        <input type="number" name="qty" class="qty" min="1" max="99" 
               onkeypress="if(this.value.length == 2) return false;" value="1">
    </div>

    <!-- Add to Cart Button -->
    <input type="submit" value="Add to cart" class="btn" name="add_to_cart">
</form>

      <?php
          }
        }else{
          echo '<p class="Empty">No Products were Added yet!!</p>';
        }
      ?>
    </div>
    <div class="swiper-pagination"></div>
  </div>
</section>

<?php include 'components/footer.php';?>


<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>

<script>
  var swiper = new Swiper(".home-slider",{
    loop:true,
    spaceBetween:20,
    pagination:{
      el:".swiper-pagination",
      clickable:true,
    }
  });

  var swiper = new Swiper(".category-slider",{
    loop:true,
    spaceBetween:20,
    pagination:{
      el:".swiper-pagination",
      clickable:true,
    },
    breakpoints:{
      0:{ slidesPerView:2 },
      650:{ slidesPerView:3 },
      768:{ slidesPerView:4 },
      1024:{ slidesPerView:5 },
    }
  });

  var swiper = new Swiper(".products-slider",{
    loop:true,
    spaceBetween:20,
    pagination:{
      el:".swiper-pagination",
      clickable:true,
    },
    breakpoints:{
      550:{ slidesPerView:2 },
      768:{ slidesPerView:3 },
      1024:{ slidesPerView:4 },
    }
  });
</script>

</body>
</html>

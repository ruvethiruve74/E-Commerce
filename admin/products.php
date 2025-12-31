<?php
include '../components/connect.php';
session_start();

if(isset($_SESSION['admin_id'])){
   $admin_id = $_SESSION['admin_id'];
}else{
   header('location:admin_login.php');
};

if(isset($_POST['add_product'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $details = $_POST['details'];
   $details = filter_var($details, FILTER_SANITIZE_STRING);

   $image_01 = $_FILES['image_01']['name'];
   $image_01 = filter_var($image_01, FILTER_SANITIZE_STRING);
   $image_01_tmp_name = $_FILES['image_01']['tmp_name'];
   $image_01_folder = '../uploaded_img/'.$image_01;

   $insert_product = $conn->prepare("INSERT INTO `products`(name, details, price, image_01) VALUES(?,?,?,?)");
   $insert_product->execute([$name, $details, $price, $image_01]);

   move_uploaded_file($image_01_tmp_name, $image_01_folder);

   $message[] = 'new product added!';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Products</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/admin_products.css">
</head>
<style>
/* General Page Style */
body {
  background-color: #ffffff;
  color: #222;
  font-family: "Poppins", sans-serif;
  margin: 0;
  padding: 0;
}

/* Add Product Section */
.add-products {
  max-width: 900px;
  margin: 40px auto;
  background: #f8f9fa;
  padding: 25px 40px;
  border-radius: 12px;
  box-shadow: 0 0 10px rgba(0,0,0,0.08);
}

.add-products h1 {
  color: #0077b6;
  text-align: center;
  margin-bottom: 20px;
}

.add-products form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.add-products .form-group {
  display: flex;
  flex-direction: column;
}

.add-products label {
  font-weight: 600;
  margin-bottom: 6px;
  color: #333;
}

.add-products input[type="text"],
.add-products input[type="number"],
.add-products input[type="file"],
.add-products textarea {
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
  width: 100%;
  transition: border 0.2s;
}

.add-products input:focus,
.add-products textarea:focus {
  border-color: #0077b6;
  outline: none;
}

.add-products textarea {
  resize: vertical;
  min-height: 100px;
}

/* Submit Button */
.btn {
  background: #00a86b;
  color: #fff;
  border: none;
  padding: 10px 18px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.3s;
  width: fit-content;
  font-size: 15px;
}

.btn:hover {
  background: #00875a;
}

/* Products Display Section */
.show-products {
  max-width: 1100px;
  margin: 60px auto;
  padding: 20px;
}

.show-products h2 {
  text-align: center;
  color: #0077b6;
  margin-bottom: 25px;
}

.product-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
  justify-content: center;
}

.product-card {
  background: #f8f9fa;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  padding: 15px;
  text-align: center;
  transition: 0.3s;
}

.product-card:hover {
  transform: translateY(-5px);
}

.product-card img {
  width: 100%;
  height: 200px;
  object-fit: contain;
  border-radius: 8px;
  margin-bottom: 10px;
}

.product-card h3 {
  color: #333;
  margin-bottom: 8px;
  font-size: 18px;
}

.product-card p {
  color: #555;
  font-size: 14px;
  margin-bottom: 6px;
}

.empty {
  text-align: center;
  font-style: italic;
  color: #888;
}
</style>
<body>

<?php include '../components/admin_header.php'; ?>

<section class="add-products">
   <h1>Add Product</h1>
   <form action="" method="POST" enctype="multipart/form-data">
      <div class="form-group">
         <label>Product name:</label>
         <input type="text" name="name" required placeholder="Enter product name">
      </div>
      <div class="form-group">
         <label>Product price:</label>
         <input type="number" name="price" required placeholder="Enter product price">
      </div>
      <div class="form-group">
         <label>Image 01:</label>
         <input type="file" name="image_01" required accept="image/*">
      </div>
      <div class="form-group">
         <label>Product details:</label>
         <textarea name="details" required placeholder="Enter product details"></textarea>
      </div>
      <input type="submit" value="Add Product" class="btn" name="add_product">
   </form>
</section>

<section class="show-products">
   <h2>Products Added</h2>
   <div class="product-container">
      <?php
         $select_products = $conn->prepare("SELECT * FROM `products`");
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){ 
      ?>
      <div class="product-card">
         <img src="../uploaded_img/<?= $fetch_products['image_01']; ?>" alt="">
         <h3><?= $fetch_products['name']; ?></h3>
         <p>LKR <?= $fetch_products['price']; ?></p>
         <p><?= $fetch_products['details']; ?></p>
      </div>
      <?php
         }
      } else {
         echo '<p class="empty">No products added yet!</p>';
      }
      ?>
   </div>
</section>

</body>
</html>




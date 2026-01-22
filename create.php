<?php 
include "./includes/header.php";

?>

<form action="" method="post">
  <div class="card">
    <input type="text" class="form-control" placeholder="Name" name="name">
    <input type="text" class="form-control" placeholder="Price" name="price">
    <button type="submit" class="btn btn-success w-100">Add</button>
  </div>
</form>

  <?php 
  if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=$_POST['name'];
    $price=$_POST['price'];
    $quary="INSERT INTO `products` ( `name`, `price`) VALUES ('$name', '$price');";
    mysqli_query($conn , $quary);
    header('location:index.php'); 
  }
  ?>



<?php 
include "./includes/footer.php";
?>
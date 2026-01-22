<?php
include "./includes/header.php";
  $id = $_GET['id'];
$quary = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $quary);
$acco = mysqli_fetch_assoc($result);
?>

<form action="" method="post">
  <div class="card">
    <input type="text" class="form-control" value="<?= $acco['name'];  ?>" placeholder="Name" name="name">
    <input type="text" class="form-control" value="<?= $acco['price'] ?>" placeholder="Price" name="price">
    <button type="submit" class="btn btn-warning w-100">Update</button>
  </div>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $quary = "UPDATE `products` SET `name`='$name',`price`='$price' WHERE id=$id";
  $result = mysqli_query($conn, $quary);
  header('location:index.php');
}
?>



<?php
include "./includes/footer.php";
?>
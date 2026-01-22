<?php
include "./includes/header.php";
$id=$_GET['id'];
$quary = "SELECT * FROM products WHERE id=$id";
$result = mysqli_query($conn, $quary);
$acco = mysqli_fetch_assoc($result);
?>





<table class="table table-dark text-center table-striped">
  <thead>
    <tr>
      <th>id</th>
      <th>name</th>
      <th>price</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><?= $acco['id']?></td>
      <td><?= $acco['name']?></td>
      <td><?= $acco['price']?></td>
    </tr>
  </tbody>
</table>




  <?php
  include "./includes/footer.php";
  ?>
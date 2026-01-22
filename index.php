<?php
include "./includes/header.php";

$quary = "SELECT * FROM products ";
$result = mysqli_query($conn, $quary);
?>

<!-- <a href="create.php" class="btn btn-dark">Add New Row</a> -->
<?php
if ($result) { ?>

  <table class="table table-success text-center table-striped">
    <thead>
      <tr>
        <th>id</th>
        <th>name</th>
        <th>price</th>
        <th>Actions</th>
      </tr>
    </thead>
    <?php
    foreach ($result as $row):
    ?>
      <tbody>
        <tr>
          <td><?= $row['id']; ?></td>
          <td><?= $row['name']; ?></td>
          <td><?= $row['price']; ?></td>
          <td>
            <a href="show.php?id=<?= $row['id']?>" class="btn btn-warning">Show</a>
            <a href="update.php?id=<?= $row['id']?>" class="btn btn-primary">Update</a>
            <a href="delete.php?id=<?= $row['id']?>" class="btn btn-danger">Delete</a>
          </td>
        </tr>
      </tbody>
    <?php endforeach ?>
  </table>
<?php } ?>




<?php
include "create.php";
"./includes/footer.php";

?>
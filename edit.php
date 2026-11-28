<?php include 'config.php';
$id=$_GET['id'];
$row=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM contacts WHERE id=$id"));
if($_POST){
  mysqli_query($con,"UPDATE contacts SET nom='{$_POST['nom']}', telephone='{$_POST['telephone']}', email='{$_POST['email']}', adresse='{$_POST['adresse']}' WHERE id=$id");
  header("Location: index.php");
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4"><h2>Modifier le contact</h2><br>
<form method="POST">
<input name="nom" value="<?php echo $row['nom']; ?>" class="form-control mb-2">
<input name="telephone" value="<?php echo $row['telephone']; ?>" class="form-control mb-2">
<input name="email" value="<?php echo $row['email']; ?>" class="form-control mb-2">
<input name="adresse" value="<?php echo $row['adresse']; ?>" class="form-control mb-2">
<button class="btn btn-primary">Mettre a jour</button>
<a href="index.php" class="btn btn-secondary">Retour</a>
</form></div>
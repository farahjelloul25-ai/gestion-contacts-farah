<?php include 'config.php';
if($_POST){
  $nom=$_POST['nom']; $tel=$_POST['telephone']; $email=$_POST['email']; $adr=$_POST['adresse'];
  mysqli_query($con, "INSERT INTO contacts VALUES (NULL,'$nom','$tel','$email','$adr')");
  header("Location: index.php");
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4"><h2>Ajouter un contact</h2><br>
<form method="POST">
<input name="nom" class="form-control mb-2" placeholder="Nom" required>
<input name="telephone" class="form-control mb-2" placeholder="Telephone">
<input name="email" class="form-control mb-2" placeholder="Email">
<input name="adresse" class="form-control mb-2" placeholder="Adresse">
<button class="btn btn-primary">Enregistrer</button>
<a href="index.php" class="btn btn-secondary">Retour</a>
</form></div>
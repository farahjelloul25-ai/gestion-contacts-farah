<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Contacts</title>
</head>
<body class="container mt-4">
<h2>Liste des Contacts</h2>
<br>
<a href="add.php" class="btn btn-success">+ Ajouter un contact</a>
<br><br>
<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Nom</th>
<th>Telephone</th>
<th>Email</th>
<th>Adresse</th>
<th>Actions</th>
</tr>
<?php
$res = mysqli_query($con, "SELECT * FROM contacts");
while($row = mysqli_fetch_assoc($res)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['nom']; ?></td>
<td><?php echo $row['telephone']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['adresse']; ?></td>
<td>
<a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Modifier</a>
<a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Supprimer</a>
</td>
</tr>
<?php } ?>
</table>
</body>
</html>
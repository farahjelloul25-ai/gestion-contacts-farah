<?php include 'config.php';
mysqli_query($con,"DELETE FROM contacts WHERE id=$_GET[id]");
header("Location: index.php");
?>
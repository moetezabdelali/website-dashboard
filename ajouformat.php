<?php
$formid=$_POST["formid"];
$np=$_POST["np"];
$cin=$_POST["cin"];
$spec=$_POST["spec"];
$direc=$_POST["direc"];


mysql_connect("localhost","root","") or die (mysql_error());
mysql_select_db("bdnasime") or die (mysql_error());
$req="INSERT INTO formateurs VALUES ('$formid', '$np', '$cin', '$spec', '$direc')";
$res=mysql_query($req) or die (mysql_error());
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin List</title>
    <link href="style.css" rel="stylesheet" type="text/css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300&display=swap" rel="stylesheet">
</head>
<body id="l">
    <?php if (mysql_affected_rows()>0) { ?>
        <!doctype html>
		<html>
		<head>
		<meta charset="utf-8">
		<title>Error</title>
		<link href="style.css" rel="stylesheet" type="text/css">
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300&display=swap" rel="stylesheet">
		</head>
		<body>
			<div>
				<center><h1 class="ad">Formateur Ajoute avec success</h1></center>
			</div>
		</body>
		</html>

<?php } ?>         
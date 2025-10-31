<?php
$cyid=$_POST["cyid"];
$nbract=$_POST["nbract"];
$nbrsal=$_POST["nbrsal"];
$t=$_POST["t"];
$m=$_POST["m"];
$lieu=$_POST["lieu"];
$gouv=$_POST["gouv"];
$pede=$_POST["pede"];
$pea=$_POST["pea"];
$horai=$_POST["horai"];
$formid=$_POST["formid"];
$entr=$_POST["entr"];


mysql_connect("localhost","root","") or die (mysql_error());
mysql_select_db("bdnasime") or die (mysql_error());
$req="INSERT INTO cycles VALUES ('$cyid', '$nbract', '$nbrsal', '$t', '$m','$lieu', '$gouv', '$pede', '$pea', '$horai', '$formid','$entr')";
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
				<center><h1 class="ad">Cycle Affecte avec success</h1></center>
			</div>
		</body>
		</html>

<?php } ?>         
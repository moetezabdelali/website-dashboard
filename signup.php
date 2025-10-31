<?php
$np=$_POST["np"];
$mdp=$_POST["mdp"];
$cin=$_POST["cin"];
$email=$_POST["email"];
$dir=$_POST["dir"];
$entr=$_POST["entr"];


mysql_connect("localhost","root","") or die (mysql_error());
mysql_select_db("bdnasime") or die (mysql_error());
$req="SELECT id_cycle FROM cycles WHERE theme_f = '$dir'";
$res=mysql_query($req);
$t=mysql_fetch_array($res);
$cyid=$t[0];
$req2="INSERT INTO participants VALUES ('', '$np','$mdp', '$cin', '$email', '$dir','$cyid','$entr')";
$res2=mysql_query($req2) or die (mysql_error());
if (mysql_affected_rows()>0){
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Bravo</title>
<link href="style.css" rel="stylesheet" type="text/css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300&display=swap" rel="stylesheet">
</head>
<body>
	<div>
		<h1 class="ad"><?php echo "Bravo! L'inscri est faite avec success";?></h1>
	</div>
</body>
</html>
<?php } ?>
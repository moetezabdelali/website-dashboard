<?php
$e=$_POST["e"];
$mdp=$_POST["mdp"];
mysql_connect("localhost","root","") or die (mysql_error());
mysql_select_db("bdnasime") or die (mysql_error());
$req="select pseudo from admin where pseudo='$e' and mdp='$mdp'";
$res=mysql_query($req) or die (mysql_error());
if (mysql_num_rows($res)==0){
?>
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
		<h1 class="ad">Desole l'admin est Introvable</h1>
	</div>
</body>
</html>
<?php
;}
else{
?>	
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Page</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300&display=swap" rel="stylesheet">
<link href="style.css" rel="stylesheet" type="text/css">
</head>

<body class="ad">
	<nav>
		<span class="logo">ADMIN</span>
		<ul>
			<li><a href="statistique.php" target="P">Statistiques</a></li>
			<li><a href="participeliste.php" target="P">Afficher Participants</a></li>
			<li><a href="ajoutcyclepage.php" target="P">Publier Cycle</a></li>
			<li><a href="ajouformat.html" target="P">Ajouter Formateur</a></li>
			<li><a href="formateurs.php" target="P">Afficher Formateurs</a></li>
			<li><a href="login.html" id="logout">Déconnexion</a></li>
		</ul>
	</nav>
	<aside>
        <iframe src="statistique.php" name="P"></iframe>
    </aside>
</body>
</html>

<?php
;}
?>


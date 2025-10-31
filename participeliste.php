<?php
$mysqli = new mysqli("localhost", "root", "", "bdnasime");

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$req = "SELECT * FROM participants";
$res = $mysqli->query($req);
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
    <?php if ($res->num_rows == 0) { ?>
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
				<center><h1 class="ad">Aucun Participants</h1></center>
			</div>
		</body>
		</html>
    <?php } else { ?>
	<h1 class="ad">Liste Des Formateurs</h1>
   <center><table width="700" class="liste">
  <tbody>
    <tr>
      <td>Participants Id</td>
      <td>Nom Et Prenom</td>
	  <td>Mot De Passe</td>
      <td>Cin</td>
	  <td>Email</td>
      <td>Direction</td>
      <td>Cycle Id</td>
      <td>Entreprise</td>
    </tr>
    <?php while ($t = $res->fetch_assoc()) { ?>
		<tr>
		  <td><?php echo $t['id_int']; ?></td>
		  <td><?php echo $t['nom_prenom']; ?></td>
		  <td><?php echo $t['mdp']; ?></td>
		  <td><?php echo $t['cin']; ?></td>
		  <td><?php echo $t['email']; ?></td>
		  <td><?php echo $t['direction']; ?></td>
		  <td><?php echo $t['cycle_id']; ?></td>
		  <td><?php echo $t['entreprise']; ?></td>
		</tr>
                    <?php } ?>
                </tbody>
            </table>
    </center>
    <?php } ?>
</body>
</html>

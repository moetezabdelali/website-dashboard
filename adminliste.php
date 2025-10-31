<?php
$mysqli = new mysqli("localhost", "root", "", "bdnasime");

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$req = "SELECT * FROM admin";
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
				<h1 class="ad">La Liste Des Admins Est Vide</h1>
			</div>
		</body>
		</html>
    <?php } else { ?>
            <center>
                <span>Liste Des Admins</span>
            </center>
            <center>
                <table width="700" class="liste">
                    <tbody>
                        <tr>
                            <td>Admin Id</td>
                            <td>Pseudo</td>
                            <td>Mot De Passe</td>
                        </tr>
                        <?php while ($t = $res->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $t['id_admin']; ?></td>
                                <td><?php echo $t['pseudo']; ?></td>
                                <td><?php echo $t['mdp']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </center>
    <?php } ?>
</body>
</html>

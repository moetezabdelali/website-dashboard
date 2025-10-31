<?php
$mysqli = new mysqli("localhost", "root", "", "bdnasime");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$query = "SELECT
    (SELECT COUNT(*) FROM participants) AS count1,
    (SELECT COUNT(*) FROM cycles) AS count2,
    (SELECT COUNT(*) FROM formateurs) AS count3;";

$result = $mysqli->query($query);

if (!$result) {
    die("Query failed: " . $mysqli->error);
}

$row = $result->fetch_assoc();

$count1 = $row['count1'];
$count2 = $row['count2'];
$count3 = $row['count3'];

$mysqli->close();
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
<?php if ($count1 == 0 and $count2 == 0 and $count3 == 0) { ?>
    <div>
        <center><h1 class="ad">Pas De Stastiques</h1></center>
    </div>
<?php } else { ?>
    <span><center>Statistiques</center></span>
    <center>
        <table width="700" class="liste">
            <tbody>
                <tr>
                    <td>Participents</td>
                </tr>
                <tr>
                    <td><?php echo $count1?></td>
                </tr>
                <tr>
                    <td>Cycles</td>
                </tr>
                <tr>
                    <td><?php echo $count2?></td>
                </tr>
                <tr>
                    <td>Formateurs</td>
                </tr>
                <tr>
                    <td><?php echo $count3?></td>
                </tr>
            </tbody>
        </table>
    </center>
<?php } ?>
</body>
</html>

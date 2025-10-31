<?php
mysql_connect("localhost","root","") or die (mysql_error());
mysql_select_db("bdnasime") or die (mysql_error());
$req="select id_formateur from formateurs";
$res=mysql_query($req) or die (mysql_error());
if (mysql_num_rows($res)>0){
?>





<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Publier Cycle</title>
<script language="javascript" src="cyclecheck.js"></script>
<link href="style.css" rel="stylesheet" type="text/css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300&display=swap" rel="stylesheet">
</head>

<body>
	<span><center>Publier Cycle</center></span>
	<form method="POST" action="ajoutcycle.php" onsubmit="return verif()">
	<table width="700" class="tab">
  <tbody>
    <tr>
      <td><label class="label">Cycle ID</label></td>
      <td><input type="text" name="cyid" id="cyid"></td>
    </tr>
    <tr>
      <td><label class="label">Nombre De Action</label></td>
      <td><input type="text" name="nbract" id="nbract"></td>
    </tr>
    <tr>
      <td><label class="label">Nombre De Salle</label></td>
      <td><input type="text" name="nbrsal" id="nbrsal"></td>
    </tr>
    <tr>
      <td><label class="label">Theme</label></td>
      <td>
		  <select name="t" id="t">
        <option value="0">Theme</option>
			  <option value="PHP">PHP</option>
			  <option value="FRAMEWORK">FRAMEWORK</option>
			  <option value="Bootstrap">BOORSTRAP</option>
			  <option value="MySQL">MYSQL</option>
		  </select>
		</td>
    </tr>
    <tr>
      <td><label class="label">Mode</label></td>
      <td>
		  <select name="m" id="m">
        <option value="0" >Mode</option>
			  <option value="Info" >Info</option>
			  <option value="Tech">Tech</option>
		  </select>
		</td>
    </tr>
    <tr>
      <td><label class="label">Lieu</label></td>
      <td><input type="text" name="lieu" id="lieu"></td>
    </tr>
    <tr>
      <td><label class="label">Gouvernorat</label></td>
      <td><input type="text" name="gouv" id="gouv"></td>
    </tr>
    <tr>
      <td><label class="label">Periode De</label></td>
      <td><input type="date" name="pede" id="pede"></td>
    </tr>
    <tr>
      <td><label class="label">Periode A</label></td>
      <td><input type="date" name="pea" id="pea"></td>
    </tr>
    <tr>
      <td><label class="label">Horaire</label></td>
      <td><input type="text" name="horai" id="horai"></td>
    </tr>
    <tr>
      <td><label class="label">Formateur ID</label></td>
      <td>
        <select name="formid" id="formid">
        <?php while ($t=mysql_fetch_array($res)){?>
            <option value="<?php echo $t[0]; ?>"><?php echo $t[0]; ?></option>
        <?php }?>
		</select>
    </td>
    </tr>
	<tr>
      <td><label class="label">Entreprise</label></td>
      <td><input type="text" name="entr" id="entr"></td>
    </tr>
	<tr>
      <td><input type="submit" class="button" value="Ajouter"></td>
      <td><input type="reset" class="button" value="Effacer"></td>
    </tr>
  </tbody>
</table>
</form>
</body>
</html>
<?php } ?>
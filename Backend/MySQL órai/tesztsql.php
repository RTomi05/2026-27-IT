<!DOCTYPE html>
<html lang="hu">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Teszt SQL</title>
</head>
<body>
	<form action="tesztsql.php" method="post">
		<label for="adat">Írj be valamit</label>
		<input type="text" name="adat" id="adat">
		<input type="submit" name="kuldes" id="kuldes">
		<input type="submit" name="cancel" id="cancel" value="Mégse">
	</form>
<?php
	$elsoAdat="";
	$elsoId="";
	$conn = new mysqli("localhost", "root", "", "proba2026");
if(isset($_POST["adat"]))
	{
		//eltárolás
		$sql = "INSERT INTO probaadat (szoveg) VALUES ('".$conn -> escape_string($_POST["adat"])."')";
		$conn -> query($sql) or die($conn -> error);

		/*if($stmt = $conn -> prepare($sql))
			{
				$stmt -> bind_param("s", $elmentendoSzoveg);
				$elmentendoSzoveg = $_POST["adat"];
				$stmt -> execute();
			}
		
		$stmt -> close();
		*/
	}

	$message = "";

	//törlés, ha kell
	if(isset($_POST["delete"]))
		{
			$sql = "DELETE FROM probaadat WHERE id=" . $_POST["delete"];
			$result = $conn -> query($sql);
			$message = "Sikeresen törölve";
		}
	elseif(isset($_POST["edit"]))
		{
			$sql = "SELECT * FROM probaadat WHERE id=" . $conn -> escape_string($_POST["edit"]);
			$result = $conn -> query($sql);
			$row = $result -> fetch_row();
			var_dump($row);
			$elsoAdat = $row[1];
			$elsoId = $row[0];
		}

	//adatok kigyűjtése
	$adatok = [];

	//itt lesz az SQL

	$sql = "SELECT * FROM probaadat";
	$result = $conn -> query($sql);
	while($row = $result -> fetch_row())
		{
			$adatok[] = $row;
		}
	$tabla = "<table>";

	foreach($adatok as $adat)
		{
			$tabla.="<tr>";
			foreach($adat as $adatElem)
				{
					$tabla.="<td>$adatElem</td>";
				}
			$tabla.="<td></td>";
			$tabla.="<td><button type=\"submit\" name=\"delete\" value=\"$adat[0]\">Törlés</button></td>";
			$tabla.="<td><button type=\"submit\" name=\"edit\" value=\"$adat[0]\">Módosítás</button></td>";
			$tabla.="</tr>";
		}

	$tabla .= "</table>";
	$conn -> close();

?>
	<form action="tesztsql.php" method="post">
	<?=$tabla;?>
</form>
</body>
</html>

<?php

?>
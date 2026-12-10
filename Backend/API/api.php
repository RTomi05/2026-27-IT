<?php
// http://localhost/api/
// http://localhost/api/users
// http://localhost/api/users/12
// http://localhost/api/users/12?filter=name

include_once('config.php');
include_once($config['include'] . 'db.php');
// metódusok: GET, POST, PATCH, DELETE, PUT

include_once("urlParts.php");
$parts = urlParts();
var_dump($parts);

$conn = csatlakozasDb();

switch($_SERVER['REQUEST_METHOD'])
{
	default:
	case "GET":
		echo "get";
		switch($parts[0] ?? 0)
		{
			case "users":
				$sql = 'SELECT * FROM users';
				$eredmeny = $conn -> query($sql);
				while($sor = $eredmeny->fetch_assoc())
					{
						var_dump($sor);
					}
				break;
			case "cars":
				echo " cars";
				break;
			default:
				echo " illegal";
				break;
		}
		break;
	case "POST":
		echo "post";
		switch($parts[0] ?? 0)
		{
			case "users":
				echo " users";
				break;
			case "cars":
				echo " cars";
				break;
			default:
				echo " illegal";
				break;
		}
		break;
	case "PUT":
		echo "put";
		break;
}
//phpinfo(32);
?>
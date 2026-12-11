<?php
// http://localhost/api/
// http://localhost/api/users
// http://localhost/api/users/12
// http://localhost/api/users/12?filter=name

include_once('config.php');
include_once($config['include'] . 'db.php');
// metódusok: GET, POST, PUT

include_once("urlParts.php");
$parts = urlParts();
var_dump($parts);

$conn = csatlakozasDb();

switch($_SERVER['REQUEST_METHOD'])
{
	default:
	case "GET":
		switch($parts[0] ?? 0)
		{
			case "users":
				if(!isset($parts[1]))
				{
					$sql = 'SELECT id,username,name FROM users';
					$eredmeny = $conn -> query($sql);
					$sorok = [];
					while($sor = $eredmeny->fetch_assoc())
					{
						$sorok[] = $sor;
					}
					$json['data'] = $sorok;
					if($conn -> error === "")
					{
						$json['status']['error'] = 'success';
						$json['status']['code'] = '200';
						http_response_code(200);
					}
					else
					{
						$json['status']['error'] = $conn -> error;
						$json['status']['code'] = '400';
						http_response_code(400);
					}
					$jsonText = json_encode($json,JSON_PRETTY_PRINT);
					//var_dump($jsonText);
					//var_dump($json);

					header('Content-type: application/json; charset=utf-8');
					echo $jsonText;
					break;
				}
				else
				{
					$sql = "SELECT id,username,name FROM users WHERE id = $parts[1]";
					$eredmeny = $conn -> query($sql);

					$sorok = [];
					while($sor = $eredmeny->fetch_assoc())
					{
						$sorok[] = $sor;
					}
					$json['data'] = $sorok;
					if($conn -> error === "")
					{
						$json['status']['error'] = 'success';
						$json['status']['code'] = '200';
						http_response_code(200);
					}
					else
					{
						$json['status']['error'] = $conn -> error;
						$json['status']['code'] = '400';
						http_response_code(400);
					}
					$jsonText = json_encode($json,JSON_PRETTY_PRINT);
					//var_dump($jsonText);
					//var_dump($json);

					header('Content-type: application/json; charset=utf-8');
					echo $jsonText;
					break;
				}
				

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
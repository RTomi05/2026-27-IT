<?php

$config["host"]="localhost";
$config["user"]="root";
$config["password"]="";
$config["database"]="tdf";

echo router();

function layout($cim, $leiras, $megoldas)
{
	$content = '<!DOCTYPE html>
<html lang="hu">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>TDF</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>

<body>
	<div class="container-fluid">
		<header>
			<h2>Tour de France</h2>
		</header>
		<div class="row">
			<nav class="navbar navbar-expand-lg bg-body-tertiary">
				<div class="container-fluid">
					<button class="navbar-toggler" type="button" data-bs-toggle="collapse"
						data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
						aria-label="Toggle navigation">
						<span class="navbar-toggler-icon"></span>
					</button>
					<div class="collapse navbar-collapse" id="navbarNavAltMarkup">
						<div class="navbar-nav">
							<a class="nav-link" href="?menu=2">2start</a>
							<a class="nav-link" href="?menu=3">3feladok</a>
							<a class="nav-link" href="?menu=4">4utolso</a>
							<a class="nav-link" href="?menu=5">5tobbszor</a>
						</div>
					</div>
				</div>
			</nav>
			<main class="row">
				<h2>'.$cim.'</h2>
				<pre>'.$leiras.'</pre>
				<article>'.$megoldas.'</article>
			</main>
		</div>
		<footer class="bg-dark text-white p-2">
			<h5>&copy; Tomi - 2026. 12. 04.</h5>
		</footer>
	</div>
</body>
</html>';
return $content;
}


function router()
{
	switch($_GET["menu"] ?? 0)
	{
		case 2:
		default:
			$cim = '2start';
			$leiras = 'Az 1950-es évektől a Tourok nem mindig Franciaországban kezdődtek. Lekérdezés segítségével listázza ki azokat az éveket, amikor a verseny kezdőpontja nem Franciaországban volt! A lekérdezésben a Tour évét, a start helyét és a kezdőpont országának kódját jelenítse meg! ';
			$megoldas = feladat2();
			break;

		case 3:
			$cim = '3feladok';
			$leiras = 'A Tour de Franc teljesítése fizikailag rendkívül megterhelő. Minden évben többen kényszerülnek feladni a versenyt. Határozza meg lekérdezés segítségével, hogy az indulók mekkora hányada adta fel a versenyt! A lekérdezésben az évet, a verseny távját és a feladók indulókhoz képesti arányát jelenítse meg, ez utóbbi szerint csökkenő sorrendben! ';
			$megoldas = feladat3();
			break;

		case 4:
			$cim = '4utolso';
			$leiras = 'A franciáknak igen nagy büszkeség, ha francia kerékpáros nyeri meg a versenyt. Adja meg lekérdezéssel, melyik volt az utolsó év, amikor francia (FRA) győztest ünnepelhetett a közönség! (Feltételezheti, hogy nem volt holtverseny.) A lekérdezésben az év, a versenyző neve és csapata jelenjen meg!';
			$megoldas = feladat4();
			break;

		case 5:
			$cim = '5tobbszor';
			$leiras = 'A franciáknak igen nagy büszkeség, ha francia kerékpáros nyeri meg a versenyt. Adja meg lekérdezéssel, melyik volt az utolsó év, amikor francia (FRA) győztest ünnepelhetett a közönség! (Feltételezheti, hogy nem volt holtverseny.) A lekérdezésben az év, a versenyző neve és csapata jelenjen meg!';
			$megoldas = feladat5();
			break;
	}
	return layout($cim, $leiras, $megoldas);
}

function lekerdezes($sql)
{
	global $config;
	$conn = new mysqli($config["host"],$config["user"],$config["password"],$config["database"]);
	
	$result = $conn -> query($sql) or die($conn -> error);
	return $result;
}

function nemTablazat($result)
{
	$content = '<div class="container-fluid">';
	$content .= '<div class="row">';
	//kártya
	$mezok = $result -> fetch_fields();
	while($row = $result->fetch_row())
	{
		$content .= '<div class="col-2 m-5"><div class="row">';
		foreach($row as $key => $data)
			{
				$content .= "<div class='col-4'>".$mezok[$key]->name."</div><div class='col-8'>$data</div>";
			}
		$content .= '</div>';
		$content .= '</div>';
	}
	$content .= '</div>';
	$content .= '</div>';
	return $content;
}

function tablazat($result)
{
	$tabla = '<table class="table table-striped">';
	while($row = $result->fetch_row())
	{
		$tabla .= '<tr>';
		foreach($row as $data)
			{
				$tabla .= "<td>$data</td>";
			}
		$tabla .= '</tr>';
	}
	$tabla .= '</table>';
	return $tabla;
}

function feladat2()
{
	$sql = 'SELECT ev,start,orszag FROM tour WHERE orszag <> "";';
	return nemTablazat(lekerdezes($sql));
}

function feladat3()
{
	$sql = 'SELECT ev,tav,(feladok/indulok) as "arány" FROM tour ORDER BY 3 DESC;';
	return nemTablazat(lekerdezes($sql));
}

function feladat4()
{
	$sql = 'SELECT ev, vnev, csapat FROM tour INNER JOIN gyoztesek ON tour.gyoztesid = gyoztesek.vazon WHERE orszag = "" ORDER BY ev DESC LIMIT 1;';
	return tablazat(lekerdezes($sql));
}

function feladat5()
{
	$sql = 'SELECT vnev, COUNT(*) as osszesen FROM tour INNER JOIN gyoztesek ON tour.gyoztesid = gyoztesek.vazon GROUP BY vnev HAVING osszesen > 1 ORDER BY osszesen DESC;';
	return tablazat(lekerdezes($sql));
}
?>
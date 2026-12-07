<?php

$config["host"] = "localhost";
$config["user"] = "root";
$config["password"] = "";
$config["database"] = "euroskills";

echo router();

function layout($cim, $leiras, $megoldas)
{
	$content = '<!DOCTYPE html>
<html lang="hu">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
		crossorigin="anonymous"></script>
	<title>EuroSkills</title>
</head>
<body>
	<div class="container-fluid">
		<div class="row">
			<header class="text-center p-4 bg-secondary text-white">
				<h2>EuroSkills 2018</h2>
			</header>
		</div>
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
							<a class="nav-link" href="?menu=3"><h3>3. feladat</h3></a>
							<a class="nav-link" href="?menu=4"><h3>4. feladat</h3></a>
							<a class="nav-link" href="?menu=5"><h3>5. feladat</h3></a>
							<a class="nav-link" href="?menu=6"><h3>6. feladat</h3></a>
						</div>
					</div>
				</div>
			</nav>
			<div class="row">
				<main class="p-4">
					<h2>'.$cim.'</h2>
					<p>'.$leiras.'</p>
					<article>'.$megoldas.'</article>
				</main>
			</div>
		</div>
		<div class="row">
			<footer class="text-center bg-dark text-white"><h2>Rengel &copy; Tomi</h2></footer>
		</div>
	</div>
</body>
</html>';
return $content;
}

function router()
{
	switch($_GET["menu"] ?? 0)
	{
		case 3:
		default:
			$cim = '3. feladat';
			$leiras = 'Az ünnepélyes eredményhirdetésen számos arany-, ezüst- és bronzérmet osztottak ki. Azoknak, akik lemaradtak a dobogóról, de legalább 700 pontot kaptak, „kiválósági érem” lett a jutalma! (Tudjuk, hogy egyik dobogós sem kapott 700 pontnál kevesebbet.) Lekérdezéssel határozza meg, hogy hány érmet osztottak ki! A számított mező címkéjét a minta szerint állítsa be!';
			$megoldas = feladat3();
			break;

		case 4:
			$cim = '4. feladat';
			$leiras = 'Az orszag táblában szereplő nemzetek közül nem mindegyik vett részt a budapesti versenyen. Lekérdezéssel jelenítse meg ismétlődések nélkül azoknak az országoknak a nevét ábécé rendben, melyek indítottak versenyzőt a 2018-as EuroSkillsen!';
			$megoldas = feladat4();
			break;

		case 5:
			$cim = '5. feladat';
			$leiras = 'Hány versenyző vett részt a megmérettetésen az egyes szakmákban? Lekérdezéssel jelenítse meg a szakmák megnevezését és a részt vevő versenyzők számát úgy, hogy a legnépesebb szakmával kezdődjön a lista! A számított mező címkéjét a minta szerint állítsa be!';
			$megoldas = feladat5();
			break;

		case 6:
			$cim = '6. feladat';
			$leiras = 'Lekérdezéssel készítse el a versenyzők összesített eredménylistáját! A lekérdezés a versenyzők nevét, országának nevét, szakmájának nevét és az elért pontszámot tartalmazza! Az eredményt rendezze a minta alapján pontszám szerint csökkenően! Azonos pontszám esetén ábécé rendben jelenjenek meg a versenyzők nevei! A lekérdezés által megjelenített sorokat korlátozza a legjobb 25 eredményre!';
			$megoldas = feladat6();
			break;
	}
	return layout($cim, $leiras, $megoldas);
}

function lekerdezes($sql)
{
	global $config;
	$conn = new mysqli($config["host"],$config["user"],$config["password"],$config["database"]);
	$result = $conn -> query($sql) or die ($conn -> error);

	return $result;
}

function tablazat($result)
{
	$tabla = '<table class="table table striped">';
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

function nemTablazat($result)
{
	$content = '<div class="row">';

	$mezok = $result->fetch_fields();

	if($result -> num_rows > 0)
		{
			while($rows = $result -> fetch_row())
				{
					$content .= "<div>ide az adat</div>";
				}
		}
	$content .= '</div>';
	return $content;
	//majdnem :D
}

function feladat3()
{
	$sql = 'SELECT COUNT(*) as ermek FROM versenyzo WHERE pont >= 700;';
	return tablazat(lekerdezes($sql));
}

function feladat4()
{
	$sql = 'SELECT DISTINCT orszagNev FROM orszag INNER JOIN versenyzo ON versenyzo.orszagId = orszag.id WHERE pont >= 0 ORDER BY orszagNev;';
	return tablazat(lekerdezes($sql));
}

function feladat5()
{
	$sql = 'SELECT szakmaNev, COUNT(*) as "versenyzok szama" FROM szakma INNER JOIN versenyzo ON szakma.id = versenyzo.szakmaId GROUP BY szakmaNev ORDER BY 2 DESC;';
	return tablazat(lekerdezes($sql));
}

function feladat6()
{
	$sql = 'SELECT versenyzo.nev, orszag.orszagNev, szakma.szakmaNev, SUM(pont) FROM versenyzo INNER JOIN orszag ON versenyzo.orszagId = orszag.id INNER JOIN szakma ON versenyzo.szakmaId = szakma.id GROUP BY versenyzo.nev ORDER BY pont DESC, versenyzo.nev LIMIT 25;';
	return tablazat(lekerdezes($sql));
}
?>
<?php

echo router();

function layout($cim,$leiras,$feladatMegoldas)
{
    $content = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cím</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</head>
<body>
    <div class="container-fluid">
        <header class="row bg-dark text-white">
            <h1>Légitársaság</h1>
        </header>
<div class="row">
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
	  <li class="nav-item">
          <a class="nav-link" href="?menu=1">Adatbázis betöltése</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=2">2. feladat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=3">3. feladat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=4">4. feladat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=5">5. feladat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=6">6. feladat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=7">7. feladat</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
        <main class="row">
            <h2 class="col-12 mb-2">'.$cim.'</h2>
            <pre class="col-12">'.$leiras.'</pre>
            <article class="col-12">'.$feladatMegoldas.'</article>
        </main>
        <footer class="row bg-dark text-white">
           Tomi &copy; 2026. 11. 30.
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
		case 1:
        default:
            $cim = "Adatbázis betöltése";
            $leiras = "";
            $feladatMegoldas = betoltes();
            break;
        case 2:
            $cim = "2. feladat";
            $leiras = "";
            $feladatMegoldas = feladat2();
            break;
        case 3:
            $cim = "3. feladat";
            $leiras = "";
            $feladatMegoldas = feladat3();
            break;
        case 4:
            $cim = "4. feladat";
            $leiras = "";
            $feladatMegoldas = feladat4();
            break;
        case 5:
            $cim = "5. feladat";
            $leiras = "";
            $feladatMegoldas = feladat5();
            break;
        case 6:
            $cim = "6. feladat";
            $leiras = "";
            $feladatMegoldas = feladat6();
            break;
        case 7:
            $cim = "7. feladat";
            $leiras = "";
            $feladatMegoldas = feladat7();
            break;
        case 8:
            $cim = "8. feladat";
            $leiras = "";
            $feladatMegoldas = feladat8();
            break;
            

    }

    return layout($cim,$leiras,$feladatMegoldas);
}

function betoltes()
{
	return "oké";
}

function feladat2()
{

}

function feladat3()
{

}


function feladat4()
{

}

function feladat5()
{

}

function feladat6()
{

}

function feladat7()
{

}

function feladat8()
{

}
?>
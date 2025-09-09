<?php

    require_once __DIR__ . "/helpers/filter.php";
    use function helpers\filter_data_sepeda;
    require_once __DIR__ . "/storage/data_sepeda_by_kategori.php";


$tipe = "";
if (isset($_GET['tipe'])) {
    $tipe = $_GET['tipe'];
}


$data = $data_sepeda_by_kategori;
$newdata = filter_data_sepeda($data, $tipe);



?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" 
    rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" 
    crossorigin="anonymous">
</head>

<body>
    <?php

    include "./includes/header.php";

    ?>
    <div class="container-fluid bg-primary text-light py-5 d-flex flex-column align-items-center">
        <h1>Kategori</h1>
        <h3>
            <?php echo $tipe ?>
        </h3>
        <p>Tempat dimana kamu bisa beli produk produk keren bjir!</p>

    </div>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
        <path fill="#0d6eff" fill-opacity="1.2" d="M0,32L9.6,48C19.2,64,38,96,58,106.7C76.8,117,96,107,115,101.3C134.4,96,154,96,173,128C192,160,211,224,230,213.3C249.6,203,269,117,288,122.7C307.2,128,326,224,346,261.3C364.8,299,384,277,403,266.7C422.4,256,442,256,461,218.7C480,181,499,107,518,112C537.6,117,557,203,576,229.3C595.2,256,614,224,634,186.7C652.8,149,672,107,691,106.7C710.4,107,730,149,749,176C768,203,787,213,806,197.3C825.6,181,845,139,864,112C883.2,85,902,75,922,64C940.8,53,960,43,979,37.3C998.4,32,1018,32,1037,64C1056,96,1075,160,1094,202.7C1113.6,245,1133,267,1152,250.7C1171.2,235,1190,181,1210,181.3C1228.8,181,1248,235,1267,256C1286.4,277,1306,267,1325,229.3C1344,192,1363,128,1382,96C1401.6,64,1421,64,1430,64L1440,64L1440,0L1430.4,0C1420.8,0,1402,0,1382,0C1363.2,0,1344,0,1325,0C1305.6,0,1286,0,1267,0C1248,0,1229,0,1210,0C1190.4,0,1171,0,1152,0C1132.8,0,1114,0,1094,0C1075.2,0,1056,0,1037,0C1017.6,0,998,0,979,0C960,0,941,0,922,0C902.4,0,883,0,864,0C844.8,0,826,0,806,0C787.2,0,768,0,749,0C729.6,0,710,0,691,0C672,0,653,0,634,0C614.4,0,595,0,576,0C556.8,0,538,0,518,0C499.2,0,480,0,461,0C441.6,0,422,0,403,0C384,0,365,0,346,0C326.4,0,307,0,288,0C268.8,0,250,0,230,0C211.2,0,192,0,173,0C153.6,0,134,0,115,0C96,0,77,0,58,0C38.4,0,19,0,10,0L0,0Z"></path>
    </svg>
    <!-- Jumbotron (rehan) -->
    <div class="container-fluid bg-light py-3 mt-3 text-center">



        <!-- container -->
        <div class="container d-flex justify-content-around  mt-5">
            <?php foreach ($newdata as $kategori): ?>
                <div class="card " style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $kategori['nama'] ?></h5>
                        <h6 class="card-subtitle mb-2 text-body-secondary">...</h6>
                        <p class="card-text"><?php echo $kategori['deskripsi'] ?></p>
                        <button type="button" class="btn btn-primary text-light">klik deh !</button>
                    </div>
                </div>
            <?php endforeach; ?>



        </div>
    </div>

    <div class="card">

        <div class="card-body container d-flex justify-content-between">
            <div>
                <h5 class="card-title">Special title treatment</h5>
                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
            </div>
            <a href="#" class="btn btn-primary" style="height: fit-content;">Go somewhere</a>
        </div>
    </div>

    <div class="w-100 container text-center py-3">
        <p>@Copyright 2025, by (Nama Kalian)</p>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>
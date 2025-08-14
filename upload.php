<?php

if(!isset($_FILES['profileImage'])) {
    die("Niste prosledili profilnu sliku!");
}

$imageSize = $_FILES['profileImage']['size'];
$maxFileSize = 40 * 1024 * 1024;

if($imageSize > $maxFileSize) {
    die("Slika je prevelika, maksimalna dozvoljena velicina je 40MB.");
}

list($imageWidth, $imageHeight) = getimagesize($_FILES['profileImage']['tmp_name']);

if($imageWidth > 1920) {
    die("Slika je preširoka, maksimalna dozvoljena širina je 1920px.");
}


if($imageHeight > 1024) {
    die("Slika je previsoka, maksimalna dozvoljena visina je 1024px.");
}

$allowedExtensions = ["jpg", "jpeg", "png", "gif"];
$imageType = pathinfo($_FILES['profileImage']['name'], flags:PATHINFO_EXTENSION);

if(!in_array($imageType, $allowedExtensions)) {
    die ("Format slike nije dobar, mora biti: ".implode(', ', $allowedExtensions));
}

$imageName = time() . "." . $imageType;

$finalPath = "./uploads/$imageName";

$tmpFileName = $_FILES['profileImage']['tmp_name'];

if(!is_dir("./uploads")) {
    mkdir("./uploads", 0755, true);
}


$imageUploaded = move_uploaded_file($tmpFileName, $finalPath);

if(!$imageUploaded) {
    die("Nije uspelo uploadovanje slike.");
}
else {
    echo "Slika je uspesno uploadovana: <a href='$finalPath'>$imageName</a>";
}


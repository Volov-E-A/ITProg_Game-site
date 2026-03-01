<?php 
$image = trim(filter_var($_POST['image'], FILTER_SANITIZE_SPECIAL_CHARS));
$followers = trim(filter_var($_POST['followers'], FILTER_SANITIZE_SPECIAL_CHARS));


if (strlen($image) < 3) {
    echo "Image ERROR";
    exit;
}
if (strlen($followers) < 1) {
    echo "Followers ERROR";
    exit;
}

//DB 
require "../lib/db.php";


//SQL

$sql = 'INSERT INTO tranding(image, followers) VALUES(?, ?)';
$query = $pdo->prepare($sql);
$query->execute([$image, $followers]);

header('Location: /tranding.php');
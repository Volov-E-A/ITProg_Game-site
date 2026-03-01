<?php
$login = trim(filter_var($_POST['login'], FILTER_SANITIZE_SPECIAL_CHARS));
$username = trim(filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS));
$email = trim(filter_var($_POST['email'], FILTER_SANITIZE_SPECIAL_CHARS));
$password = trim(filter_var($_POST['password'], FILTER_SANITIZE_SPECIAL_CHARS));

if(strlen($login) < 2){
    echo "Login ERROR";
    exit;
}
if(strlen($username) < 2){
    echo "Name ERROR";
    exit;
}
if(strlen($email) < 2 && !str_contains($email, '@')){
    echo "email ERROR";
    exit;
}
if(strlen($password) < 2){
    echo "password ERROR";
    exit;
}

// Password
$salt = 'qwerty12345';
$password = md5($salt.$password);


//DB
require "db.php";



//INSERT

$sql = 'INSERT INTO users(login, username, email, password) VALUES(?, ?, ?, ?)';
$query = $pdo->prepare($sql);
$query->execute([$login, $username, $email, $password]);


header('Location: /');






echo $login;
echo $username;
echo $email;
echo $password;
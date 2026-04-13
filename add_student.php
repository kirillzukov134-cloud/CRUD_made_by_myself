<?php
require "./config.php";

$name = $_POST['name'];
$surname = $_POST['surname'];
$groups = $_POST['groups'];
$email = $_POST['email'];

try{
    $sql = 'INSERT INTO students (name, surname, groups, email) VALUES (:name, :surname, :groups, :email)';
    $statement = $pdo->prepare($sql);
    $statement->execute([
        ':name'=> $name,
        ':surname'=> $surname,
        ':groups'=> $groups,
        ':email'=> $email
    ]);
}catch(PDOException $error){
    die('Error: '. $error->getMessage());
}

header('Location: ./index.php');
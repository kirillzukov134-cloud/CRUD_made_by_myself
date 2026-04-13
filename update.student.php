<?php
require "./config.php";

$id = $_POST["id"];
$name = $_POST['name'];
$surname = $_POST['surname'];
$groups = $_POST['groups'];
$email = $_POST['email'];

try{
    $sql = "UPDATE `students` SET `name`= :name,`surname`= :surname, `groups`= :groups, `email`= :email WHERE id = :id";
    $statement = $pdo->prepare($sql);
    $statement->execute([
        ":name"=> $name,
        ":surname"=> $surname,
        ":groups"=> $groups,
        ":email"=> $email,
        ":id"=> $id
    ]);
}catch(PDOException $error){
    die("Error: " . $error->getMessage());
}

header("Location: ./index.php");
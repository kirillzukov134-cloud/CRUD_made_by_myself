<?php
require "./config.php";

try{
    $sql = "SELECT * FROM `students` WHERE id = :id";
    $statement = $pdo->prepare($sql);
    $statement->execute($_GET);
    $student = $statement->fetch();
}catch(PDOException $error){
    die("Error: ". $error->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div align="center">
        <fieldset style="display: inline-block; padding: 10px; border-radius: 10px; border: 2px solid #ccc; box-shadow: 0, 4px 10px rgba(0,0,0,0.1); background-color: #fafafa;">
        <legend align="center"><b>Форма редактирования</b></legend>
            <form action="update.student.php" method="post">
                <table>
                    <tr>
                        <input type="hidden" name="id" value="<?php echo $student['id']; ?>" required>
                        <td><label>Имя:</label></td>   
                        <td><input type="text" name="name" value="<?php echo $student['name']; ?>" required></td>
                    </tr>
                    <tr>
                        <td><label>Фамилия:</label></td>
                        <td><input type="text" name="surname" value="<?php echo $student['surname']; ?>" required></td>
                    </tr>
                    <tr>
                        <td><label>Группа:</label></td>
                        <td><input type="text" name="groups" value="<?php echo $student['groups'] ?>" required></td>
                    </tr>
                    <tr>
                        <td><label>Email</label></td>
                        <td><input type="email" name="email" value="<?php echo $student['email'] ?>" required></td>
                    </tr>
                </table>
                <p>
                    <button type="reset">Сбросить</button>
                    <button type="submit">Изменить</button>
                    <br><a href="index.php">Назад</a>                        
                </p>
            </form>  
        </fieldset>
    </div>    
</body>
</html>
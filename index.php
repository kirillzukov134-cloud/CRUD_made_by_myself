<?php
require "./config.php";

try{
    $sql = "SELECT * FROM students";
    $statement = $pdo->prepare($sql);
    $statement->execute();
    $students = $statement->fetchAll();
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
        <legend align="center"><b>Форма заполнения</b></legend>
            <form action="add_student.php" method="post">
                <table>
                    <tr>
                        <td><label>Имя:</label></td>   
                        <td><input type="text" name="name" placeholder="Введите имя" required></td>
                    </tr>
                    <tr>
                        <td><label>Фамилия:</label></td>
                        <td><input type="text" name="surname" placeholder="Введите фамилию" required></td>
                    </tr>
                    <tr>
                        <td><label>Группа:</label></td>
                        <td><input type="text" name="groups" placeholder="Введите группу" required></td>
                    </tr>
                    <tr>
                        <td><label>Email</label></td>
                        <td><input type="email" name="email" placeholder="Введите почту" required></td>
                    </tr>
                </table>
                <p>
                    <button type="reset">Сбросить</button>
                    <button type="submit">Добавить</button>                        
                </p>
            </form>  
        </fieldset>
    </div>
    <br><br><div align="center">
        <legend><b>Таблица данных</b></legend>
        <fieldset style="display: inline-block; padding: 10px; border-radius: 10px; border: 2px solid #ccc; box-shadow: 0, 4px 10px rgba(0,0,0,0.1); background-color: #fafafa;">
            <table style="border-collapse: collapse;" border="1" cellpadding="10">
                <thead style="background-color: #f2f2f2;">
                    <tr>
                        <th align="left">ID</th>
                        <th align="left">Имя</th>
                        <th align="left">Фамилия</th>
                        <th align="left">Группа</th>
                        <th align="center">Email</th>
                        <th align="center">Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($students as $student): ?>
                    <tr>
                        <th><?php echo $student['id'] ?></th>
                        <th><?php echo $student['name'] ?></th>
                        <th><?php echo $student['surname'] ?></th>
                        <th><?php echo $student['groups'] ?></th>
                        <th><?php echo $student['email'] ?></th>
                        <th>
                            <a href="delete.student.php?id=<?php echo $student['id']; ?>">Удалить ||</a>
                            <a href="edit.student.php?id=<?php echo $student['id']; ?>">Изменить</a>
                        </th>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </fieldset>
    </div>
</body>
</html>

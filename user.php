<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="/css/main.css">
</head>

<body>
    <?php require_once "blocks/header.php" ?>



    <div class="feedback">
        <div class="container">
            <h2>Личный кабинет</h2>
            <p>Привет: <b><?php echo $_COOKIE['login'] ?> </b></p>

            <form method="post" action="/lib/add-games.php">                
                <label>Изображение</label>
                <input type="text" class="one-line" name="image">

                <label>Подписчиуи</label>
                <input type="text" class="one-line" name="followers">

                <button type="submit">Добавить</button>
            </form>
        </div>
    </div>


    <?php require_once "blocks/footer.php" ?>


</body>

</html>
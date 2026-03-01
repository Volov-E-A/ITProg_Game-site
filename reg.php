<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="/css/main.css">
</head>

<body>
    <?php require_once "blocks/header.php" ?>

    

    <div class="feedback">
        <div class="container">
            <h2>Регистрация</h2>
            <p>Lorem Ipsum is simply dummy text of the printing .</p>

            <form method="post" action="/lib/reg.php">
                <div class="inline">
                    <div>
                        <label for="">Логин</label>
                        <input type="text" name="login">
                    </div>
                    <div>
                        <label for="">Имя</label>
                        <input type="text" name="username">
                    </div>
                </div>
                <label >Email</label>
                <input type="email" class="one-line" name="email">

                <label >Пароль</label>
                <input type="password" class="one-line" name="password">
                
                <button type="submit">Зарегистрировпться</button>
            </form>
        </div>
    </div>


    <?php require_once "blocks/footer.php" ?>


</body>

</html>
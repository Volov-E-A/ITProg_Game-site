 <header class="container">
     <span class="logo">logo</span>
     <nav>
         <ul>
             <li class="activ"><a href="/">Главная</a></li>
             <li class="#"><a href="/about.php">Про нас</a></li>

             <?php
                if (isset($_COOKIE['login']))
                    echo '<li class="#"><a href="/user.php">Личный кабинет</a></li>';
                else {
                    echo '<li class="#"><a href="/reg.php">Регистрация</a></li>
                    <li class="#"><a href="/auth.php">Авторизация</a></li>';
                }
                ?>


             <li class="btn"><a href="/contacts.php">Контакты</a></li>
         </ul>
     </nav>

 </header>
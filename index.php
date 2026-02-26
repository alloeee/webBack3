<?php

$user = 'u82272';
$pass = '9438423';
$db_name = 'u82272';
$host = 'localhost';

try {
    $db = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $user, $pass,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

    $langs_query = $db->query("SELECT id, name FROM languages ORDER BY id ASC");
    $languages = $langs_query->fetchAll();

}
catch (PDOException $e) {
    print('Ошибка подключения к БД: ' . $e->getMessage());
    exit();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <title>Задание 3</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="container">
        <div id="site-name">
            Задание №3 сохранение данных в БД
        </div>
    </div>
</header>

<div class="content">
    <div class="content-wrapper">
        <h2>Форма обратной связи</h2>

        <?php if (!empty($_GET['save'])): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 5px; text-align: center; border: 1px solid #c3e6cb;">
                 Данные успешно сохранены в базу!
            </div>
        <?php endif; ?>

        <form action="form.php" method="POST">

            <fieldset>
                <legend>Контактные данные</legend>
                <label>
                    ФИО:
                    <input type="text" name="name" placeholder="Введите ФИО" required>
                </label>
                <br><br>
                <label>
                    Телефон:
                    <input type="tel" name="phone" placeholder="+7 (999) 000-00-00" required>
                </label>
                <br><br>
                <label>
                    E-mail:
                    <input type="email" name="email" placeholder="example@mail.ru" required>
                </label>
            </fieldset>

            <br>
            <fieldset>
                <legend>Основная информация</legend>
                <label>
                    Дата рождения:
                    <input type="date" name="birthday" required>
                </label>
                <br><br>
                <label>Пол:</label>
                <label>
                    <input type="radio" name="gender" value="M" required> Мужской
                </label>
                <label>
                    <input type="radio" name="gender" value="F" required> Женский
                </label>
            </fieldset>

            <br>
            <fieldset>
                <legend>Профессиональные интересы</legend>
                <label>Любимый язык программирования:</label>
                <br>
                <!-- Генерация списка языков напрямую из БД -->
                <select name="languages[]" multiple="multiple" size="10" required>
                    <?php foreach ($languages as $lang): ?>
                        <option value="<?= $lang['id'] ?>">
                            <?= htmlspecialchars($lang['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </fieldset>

            <br>
            <fieldset>
                <legend>Дополнительно</legend>
                <label>Биография:</label>
                <br>
                <textarea name="biography" placeholder="Расскажите о себе" required></textarea>
            </fieldset>

            <br>
            <label>
                <input name="contract" type="checkbox" value="1" required>
                С контрактом ознакомлен(а)
            </label>

            <br><br>
            <input type="submit" value="Сохранить">
        </form>
    </div>
</div>

<footer class="footer1">
    Задание 3 — Шаршак Артём
</footer>
</body>
</html>
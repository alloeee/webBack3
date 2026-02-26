<?php
header('Content-Type: text/html; charset=UTF-8');


$errors = false;

//ФИО
if (empty($_POST['name']) || !preg_match('/^[А-Яа-яA-Za-z ]+$/u', $_POST['name'])) {
    echo "Ошибка в поле ФИО (только буквы и пробелы)<br>";
    $errors = true;
}

//Телефон
if (empty($_POST['phone']) || !preg_match('/^\+?[0-9]{10,15}$/', $_POST['phone'])) {
    echo "Ошибка в поле Телефон<br>";
    $errors = true;
}

//Email
if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    echo "Некорректный Email<br>";
    $errors = true;
}

//Дата рождения
if (empty($_POST['birthday'])) {
    echo "Укажите дату рождения<br>";
    $errors = true;
}

//Пол
if (empty($_POST['gender']) || !in_array($_POST['gender'], ['M', 'F'])) {
    echo "Выберите пол<br>";
    $errors = true;
}

//Языки
if (empty($_POST['languages']) || !is_array($_POST['languages'])) {
    echo "Выберите хотя бы один язык<br>";
    $errors = true;
}

//Биография
if (empty($_POST['biography'])) {
    echo "Заполните биографию<br>";
    $errors = true;
}

//Контракт
if (empty($_POST['contract'])) {
    echo "Вы не согласились с условиями контракта<br>";
    $errors = true;
}

if ($errors) {
    echo '<br><a href="index.php">Вернуться назад</a>';
    exit;
}

//Запись в базу данных
$user = 'u82272';
$pass = '9438423';
$db_name = 'u82272';
$host = 'localhost';

try {
    $db = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    //Вставляем основную анкету
    $stmt = $db->prepare("INSERT INTO application (name, phone, email, birthday, gender, biography) VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->execute([
        $_POST['name'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['birthday'],
        $_POST['gender'],
        $_POST['biography']
    ]);

    //Получаем ID новой анкеты
    $appId = $db->lastInsertId();

    //Вставляем языки в связующую таблицу
    $stmt2 = $db->prepare("INSERT INTO application_languages (application_id, language_id) VALUES (?, ?)");

    foreach ($_POST['languages'] as $langId) {
        $stmt2->execute([$appId, $langId]);
    }

} catch (PDOException $e) {
    echo "Ошибка сохранения: " . $e->getMessage();
    exit;
}

//На главную с меткой успеха
header('Location: index.php?save=1');
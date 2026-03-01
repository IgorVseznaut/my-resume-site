<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);

    // Проверка на пустые поля
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<h2>Ошибка</h2>";
        echo "<p>Пожалуйста, заполните все поля корректно.</p>";
        echo '<a href="javascript:history.back()">Вернуться назад</a>';
        exit;
    }

    // Просто показываем полученные данные
    echo "<h2>Спасибо, $name!</h2>";
    echo "<p>Ваше сообщение получено:</p>";
    echo "<p><em>$message</em></p>";
    echo "<p>Мы ответим вам на <strong>$email</strong>.</p>";
    echo '<p><a href="/">Вернуться на главную</a></p>';
} else {
    // Если кто-то зашёл напрямую
    header("Location: /");
    exit;
}
?>
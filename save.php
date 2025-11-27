<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Отримуємо дані з форми
$name  = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$q1    = $_POST['q1'] ?? '';
$q2    = $_POST['q2'] ?? '';
$q3    = $_POST['q3'] ?? '';

// Дані для запису
$data = [
    "name"     => $name,
    "email"    => $email,
    "q1"       => $q1,
    "q2"       => $q2,
    "q3"       => $q3,
    "datetime" => date("Y-m-d H:i:s")
];

// Створюємо папку, якщо немає
$folder = __DIR__ . "/survey";
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

// Ім’я файлу
$filename = $folder . "/survey_" . date("Y-m-d_H-i-s") . ".json";

// Запис у файл
$result = file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT));
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <title>Дякуємо!</title>

<style>
/* ЩОБ НІЧОГО НЕ ВИЛІЗАЛО */
* {
    box-sizing: border-box;
}

body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #0e0e12;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: 100vh;
    color: #e1e1e1;
}

.container {
    background: #16161c;
    width: 420px;
    padding: 30px 35px;
    margin-top: 80px;
    border-radius: 16px;
    box-shadow: 0 0 25px rgba(25, 31, 16, 0.1);
    border: 1px solid #22222a;
    text-align: center;
}

h1 {
    margin-bottom: 20px;
    color: #00eaff;
    text-shadow: 0 0 8px rgba(0, 255, 255, 0.6);
}

p {
    font-size: 16px;
    color: #cfcfcf;
}

/* КНОПКА — тепер не "вилазить" */
.button {
    display: block;
    margin-top: 20px;
    padding: 12px 20px;
    width: 100%;
    background: linear-gradient(90deg, #00eaff, #0078ff);
    color: #000;
    font-weight: bold;
    text-decoration: none;
    text-align: center;
    border-radius: 10px;
    text-shadow: 0 0 4px rgba(255,255,255,0.7);
    transition: 0.3s;
}

.button:hover {
    filter: brightness(1.15);
    box-shadow: 0 0 12px rgba(0, 200, 255, 0.6);
}

.button:active {
    transform: scale(0.97);
}
</style>

</head>
<body>
  <div class="container">

    <?php if ($result === false): ?>
      <h1 style="color:#ff4444; text-shadow:none;">❌ Помилка збереження</h1>
      <p>Сталася проблема при записі файлу.</p>

    <?php else: ?>
      <h1>✅ Дякуємо за відповідь!</h1>
      <p>Дата та час: <?= date("Y-m-d H:i:s") ?></p>
    <?php endif; ?>

    <a href="index.html" class="button">Повернутися назад</a>

  </div>
</body>
</html>

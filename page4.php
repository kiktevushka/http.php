<?php
session_start();



$count = isset($_SESSION['visit_count']) ? $_SESSION['visit_count'] : 0;

echo "<h1>Результат сессии</h1>";
echo "Страница 3 была открыта столько раз: " . $count;
echo "<br><a href='index.php'>Назад на главную</a>";
?>


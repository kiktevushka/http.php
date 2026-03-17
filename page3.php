<?php
session_start();

if (!isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count'] = 0;
}

$_SESSION['visit_count']++;

if ($_SESSION['visit_count'] % 3 === 0) {
    header('Location: page4.php');
    exit;
}

echo "Вы открыли эту страницу раз: " . $_SESSION['visit_count'];
echo "<br><a href='index.php'>Назад на главную</a>";



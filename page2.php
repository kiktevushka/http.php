<?php


$content = isset($_GET['text']) ? $_GET['text'] : 'Текст не передан';


header('Content-Type: text/plain'); 
header('Content-Disposition: attachment; filename="file.txt"'); 

echo $content;
exit;



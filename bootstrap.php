<?php
// Простой автозагрузчик
spl_autoload_register(function ($class) {
    // Преобразуем namespace в путь к файлу
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/src/';
    
    // Проверяем, начинается ли класс с нашего namespace
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    // Получаем относительное имя класса
    $relativeClass = substr($class, $len);
    
    // Заменяем разделители namespace на разделители директорий
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    // Если файл существует, подключаем его
    if (file_exists($file)) {
        require $file;
    }
});
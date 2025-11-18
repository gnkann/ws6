<?php
// api.php

// Шлях до файлу, де зберігаються дані меню
$data_file = 'menu_data.json';

// Встановлення заголовка для відповіді JSON
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ----------------------------------------------------
    // ЗБЕРЕЖЕННЯ ДАНИХ (Крок 2c)
    // ----------------------------------------------------
    
    $json_data = file_get_contents('php://input');
    
    // Перевірка на коректність JSON
    $menu_data = json_decode($json_data);
    if ($menu_data === null && json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => 'Invalid JSON format.']);
        exit;
    }

    // Запис даних у файл
    if (file_put_contents($data_file, $json_data) !== false) {
        echo json_encode(['status' => 'success', 'message' => 'Menu data saved successfully.']);
    } else {
        http_response_code(500); // Internal Server Error
        echo json_encode(['status' => 'error', 'message' => 'Failed to write data to file. Check file permissions.']);
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // ----------------------------------------------------
    // ОТРИМАННЯ ДАНИХ (Крок 2d та 2e)
    // ----------------------------------------------------

    if (file_exists($data_file)) {
        $data = file_get_contents($data_file);
        
        // Повернення даних (навіть якщо вони порожні або невалідна JSON, 
        // клієнтський скрипт це обробить)
        echo $data; 
    } else {
        // Якщо файл не існує, повертаємо порожній масив для запобігання помилок
        echo json_encode([]);
    }

} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed.']);
}
?>
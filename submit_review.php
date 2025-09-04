<?php
header('Content-Type: application/json');

// Проверяем, что запрос был отправлен методом POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

// Получаем данные из FormData
$name = $_POST['name'] ?? 'Аноним';
$service = $_POST['service'] ?? 'Не указано';
$rating = $_POST['rating'] ?? 'Не указано';
$review = $_POST['review'] ?? 'Отзыв не оставлен';

// Формируем строку для записи в файл
$data = sprintf(
    "Имя: %s\nУслуга: %s\nОценка: %s\nОтзыв: %s\n---\n",
    htmlspecialchars($name),
    htmlspecialchars($service),
    htmlspecialchars($rating),
    htmlspecialchars($review)
);

// Путь к файлу для сохранения отзывов
$filePath = 'reviews.txt';

// Записываем данные в файл, добавляя в конец (FILE_APPEND)
if (file_put_contents($filePath, $data, FILE_APPEND | LOCK_EX) !== false) {
    http_response_code(200);
    echo json_encode(['success' => 'Отзыв успешно отправлен!']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Не удалось сохранить отзыв.']);
}
?>
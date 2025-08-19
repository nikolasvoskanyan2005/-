<?php
header('Content-Type: application/json; charset=utf-8');

$dataFile = 'data.json';

// Инициализация данных, если файла нет
if (!file_exists($dataFile)) {
    $initialData = [
        'deals' => [
            '1' => [
                'name' => 'Продажа квартиры',
                'amount' => '5000000',
                'contacts' => ['1', '2']
            ],
            '2' => [
                'name' => 'Покупка офиса',
                'amount' => '10000000',
                'contacts' => ['2']
            ]
        ],
        'contacts' => [
            '1' => [
                'firstName' => 'Иван',
                'lastName' => 'Иванов',
                'deals' => ['1']
            ],
            '2' => [
                'firstName' => 'Петр',
                'lastName' => 'Петров',
                'deals' => ['1', '2']
            ]
        ]
    ];
    
    file_put_contents($dataFile, json_encode($initialData, JSON_UNESCAPED_UNICODE));
}

// Получение данных
if ($_GET['action'] === 'get_data') {
    if (file_exists($dataFile)) {
        $data = json_decode(file_get_contents($dataFile), true);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['error' => 'Файл данных не найден'], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

// Сохранение данных
if ($_GET['action'] === 'save_data') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input) {
        file_put_contents($dataFile, json_encode($input, JSON_UNESCAPED_UNICODE));
        echo json_encode(['status' => 'success'], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Неверные данные'], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

// Генерация нового ID
if ($_GET['action'] === 'generate_id') {
    $type = $_GET['type'] ?? '';
    
    if (!in_array($type, ['deals', 'contacts'])) {
        echo json_encode(['error' => 'Неверный тип'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    $data = json_decode(file_get_contents($dataFile), true);
    $items = $data[$type] ?? [];
    
    $ids = array_keys($items);
    $numericIds = array_filter($ids, 'is_numeric');
    $maxId = $numericIds ? max($numericIds) : 0;
    
    echo json_encode(['id' => (string)($maxId + 1)], JSON_UNESCAPED_UNICODE);
    exit;
}

// Если это не API запрос, отображаем HTML
include 'index.html';
?>
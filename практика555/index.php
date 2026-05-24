<?php
// index.php

// 1. Инициализация сессии для flash-сообщений
session_start();

// 2. Автозагрузка классов (PSR-4)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// 3. Подключение конфигурации БД и репозиториев
require_once 'config/database.php';
require_once 'src/Repository/BaseRepository.php';
require_once 'src/Repository/ClientRepository.php';
require_once 'src/Repository/ServiceRepository.php';
require_once 'src/Repository/EmployeeRepository.php';

// 4. Получение параметров из URL
$entity = $_GET['entity'] ?? 'client'; // По умолчанию клиенты
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// 5. Безопасность: проверка допустимых значений
$allowedEntities = ['client', 'service', 'employee'];
$allowedActions = ['list', 'create', 'store', 'edit', 'update', 'delete', 'destroy'];

if (!in_array($entity, $allowedEntities)) {
    die('Ошибка: Недопустимая сущность.');
}
if (!in_array($action, $allowedActions)) {
    die('Ошибка: Недопустимое действие.');
}

// 6. Создание экземпляра репозитория
$repositoryClass = "App\\Repository\\" . ucfirst($entity) . "Repository";
$repository = new $repositoryClass($pdo);

// 7. Обработка действий (CRUD)
switch ($action) {
    case 'list':
        // Логика для списка
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 10;
        $sort = $_GET['sort'] ?? 'id';
        $order = $_GET['order'] ?? 'ASC';
        $items = $repository->findAll($page, $perPage, $sort, $order);
        $totalItems = $repository->countAll();
        require "views/{$entity}/list.php";
        break;

    case 'create':
        require "views/{$entity}/create.php";
        break;

    case 'store':
        // Обработка формы создания
        // ... валидация ...
        if ($errors) {
            $_SESSION['form_data'] = $_POST;
            $_SESSION['errors'] = $errors;
            header("Location: index.php?entity={$entity}&action=create");
            exit();
        } else {
            // CSRF Token проверка
            if (!hash_equals($_SESSION['token'], $_POST['token'])) {
                die('Ошибка безопасности.');
            }
            unset($_POST['token']);
            $repository->create($_POST);
            $_SESSION['flash'] = ['success' => "Запись успешно создана."];
            header("Location: index.php?entity={$entity}&action=list");
            exit();
        }
        break;

    // Аналогично для edit/update/delete...
}
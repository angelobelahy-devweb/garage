<?php

require_once ROOT . '/config/env.php';
function DB() {
    $instance = null;
    try {
        $instance = new PDO('mysql:host='. HOST_NAME . ';dbname=' . DB_NAME . ';charset=utf8mb4;', USER_NAME, USER_PASSWORD);
    } catch (PDOException $e) {
        echo $e->getMessage();
        exit;
    }
    return $instance;
}
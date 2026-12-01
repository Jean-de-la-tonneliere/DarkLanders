<?php

$title = $_GET['title'] ?? '';

$filename = basename($title) . '.wav';

$path = __DIR__ . '/../../assets/recordings/' . $filename;

echo json_encode([
    'exists' => is_file($path)
]);
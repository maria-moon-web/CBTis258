<?php
// Test script: sends a POST request to the local form handler to simulate a user submission
// Usage (from project root): php test_form.php

$url = 'http://localhost:8000/form-handler.php';
$data = [
    'name' => 'Prueba Usuario',
    'email' => 'test+sender@example.local',
    'subject' => 'Prueba de formulario',
    'message' => 'Este es un mensaje de prueba enviado por test_form.php'
];

$options = [
    'http' => [
        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
        'method'  => 'POST',
        'content' => http_build_query($data),
        'ignore_errors' => true,
    ],
];

$context  = stream_context_create($options);
$result = @file_get_contents($url, false, $context);

// Show response headers and brief result
echo "Request sent to $url\n";
if ($http_response_header ?? false) {
    echo "Response headers:\n" . implode("\n", $http_response_header) . "\n";
}

// Check submissions file
$csv = __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'submissions.csv';
if (file_exists($csv)) {
    echo "\nLatest submission (last line of $csv):\n";
    $lines = file($csv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    echo end($lines) . "\n";
} else {
    echo "\nSubmissions file not found: $csv\n";
}

// Check email log
$log = __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'email.log';
if (file_exists($log)) {
    echo "\nRecent email log (last 10 lines):\n";
    $lines = array_slice(file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES), -10);
    echo implode("\n", $lines) . "\n";
} else {
    echo "\nEmail log not found: $log\n";
}

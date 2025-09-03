<?php

// Test the login API endpoint
$url = 'http://127.0.0.1:8000/api/login';

$data = [
    'email' => 'librarian@example.com',
    'password' => 'password123'
];

$options = [
    'http' => [
        'header'  => "Content-Type: application/json\r\n",
        'method' => 'POST',
        'content' => json_encode($data)
    ]
];

$context  = stream_context_create($options);
$result = file_get_contents($url, false, $context);

if ($result === FALSE) {
    echo "Error occurred while calling the API\n";
} else {
    echo "Response:\n";
    echo $result;
}

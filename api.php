<?php

header('Content-Type: application/json');


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;


if ($id <= 0) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Invalid id parameter',
        //'timestamp' => time()
    ]);
    exit;
}


//$sleepSeconds = rand(10, 50) / 1000;
$sleepSeconds = 0.2;  
usleep($sleepSeconds * 1000000);

//sleep($sleepSeconds); 
echo json_encode([
    'id' => $id,
    'name' => 'User ' . $id,
    'query_time_sec' => $sleepSeconds,
    'timestamp' => time()
]);
//для быстрого апи раскоментировать код и закоментировать с 20-29 строки

//$userData = [
    //'id' => $id,
    //'name' => 'User ' . $id,
    //'email' => 'user' . $id . '@example.com',
    //'query_time_sec' => $sleepSeconds,
    //'server_time' => time()
//];

//http_response_code(200);
//echo json_encode($userData);
?>
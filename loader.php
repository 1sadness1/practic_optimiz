<?php
function sendRequest($url, $id) {
    $fullUrl = $url . "?id=" . $id;
    
    $start = microtime(true);
    
    
    $options = [
        'http' => [
            'method' => 'GET',
            'timeout' => 30,  
            'ignore_errors' => true  
        ]
    ];
    
    $context = stream_context_create($options);
    $response = @file_get_contents($fullUrl, false, $context);
    
    $end = microtime(true);
    

    $success = ($response !== false);
    
    return [
        'success' => $success,
        'responseTime' => $end - $start
    ];
}

function runLoadTest($url, $totalRequests, $testName) {
    
    echo "ТЕСТ: $testName\n";
    echo "Запросов: $totalRequests\n";
   
    
    $startTime = microtime(true);
    $successCount = 0;
    $responseTimes = [];
    
    for ($i = 1; $i <= $totalRequests; $i++) {
        $result = sendRequest($url, $i);
        
        if ($result['success']) {
            $successCount++;
            $responseTimes[] = $result['responseTime'];
        }
        
        
        if ($i % 10 == 0 || $i == $totalRequests) {
            echo "   Прогресс: $i/$totalRequests запросов\n";
        }
    }
    
    $endTime = microtime(true);
    $totalTime = $endTime - $startTime;
    $avgTime = count($responseTimes) > 0 ? array_sum($responseTimes) / count($responseTimes) : 0;
    $errors = $totalRequests - $successCount;
    
    echo "\nРЕЗУЛЬТАТЫ:\n";
    echo str_repeat("-", 50) . "\n";
    echo "Успешно: $successCount/$totalRequests\n";
    echo "Ошибок: $errors\n";
    echo "Общее время: " . round($totalTime, 4) . " сек\n";
    echo "Среднее время ответа: " . round($avgTime, 4) . " сек\n";
    
    if ($totalTime > 0) {
        $rps = $totalRequests / $totalTime;
        echo "RPS (запросов/сек): " . round($rps, 2) . "\n";
    }
    
    return [
        'totalTime' => $totalTime,
        'avgTime' => $avgTime,
        'errors' => $errors,
        'rps' => $totalRequests / $totalTime
    ];
}



echo "\n НАГРУЗОЧНОЕ ТЕСТИРОВАНИЕ API\n";

$apiUrl = "http://localhost:8000/api.php";  

$testConnection = @file_get_contents($apiUrl . "?id=1");
if ($testConnection === false) {
    echo " API не доступен по адресу $apiUrl\n";
    echo "\nХотите продолжить тест? (y/n): ";
    $answer = trim(fgets(STDIN));
    if (strtolower($answer) != 'y') {
        exit("Тест остановлен.\n");
    }
} else {
    echo "API доступен, начинаем тестирование...\n";
}


$result50 = runLoadTest($apiUrl, 50, "50 запросов");

echo "\n Пауза 2 секунды перед следующим тестом...\n";
sleep(2);


$result100 = runLoadTest($apiUrl, 100, "100 запросов");

echo "\n\n";
echo "ИТОГОВАЯ ТАБЛИЦА РЕЗУЛЬТАТОВ\n";
echo str_pad("Тест", 20) . 
     str_pad("Общее время", 15) . 
     str_pad("Ср. время", 15) . 
     str_pad("Ошибки", 10) . 
     str_pad("RPS", 10) . "\n";
echo str_repeat("-", 70) . "\n";

echo str_pad("50 запросов", 20) .
     str_pad(round($result50['totalTime'], 4) . " сек", 15) .
     str_pad(round($result50['avgTime'], 4) . " сек", 15) .
     str_pad($result50['errors'], 10) .
     str_pad(round($result50['rps'], 2), 10) . "\n";

echo str_pad("100 запросов", 20) .
     str_pad(round($result100['totalTime'], 4) . " сек", 15) .
     str_pad(round($result100['avgTime'], 4) . " сек", 15) .
     str_pad($result100['errors'], 10) .
     str_pad(round($result100['rps'], 2), 10) . "\n";

echo "\nТестирование завершено\n";
?>
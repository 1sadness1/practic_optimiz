<?php

require_once 'calculator.php';

function runTest($name, $callback) {
    try {
        $callback();
        echo "Тест '{$name}' пройден.\n";
    } catch (Exception $e) {
        echo "Тест '{$name}' провален: " . $e->getMessage() . "\n";
    }
}


runTest('Скидка 10% на 1000 рублей', function() {
    $result = calculateDiscount(1000, 10);
    if ($result !== 900.0) {
        throw new Exception("Неверный результат. Ожидалось: 900, Получено: " . $result);
    }
});


runTest('Скидка 0% на 5000 рублей', function() {
    $result = calculateDiscount(5000, 0);
    if ($result !== 5000.0) {
        throw new Exception("Неверный результат. Ожидалось: 5000, Получено: " . $result);
    }
});


runTest('Скидка 100% на 2500 рублей', function() {
    $result = calculateDiscount(2500, 100);
    if ($result !== 0.0) {
        throw new Exception("Неверный результат. Ожидалось: 0, Получено: " . $result);
    }
});


runTest('Отрицательная скидка', function() {
    calculateDiscount(1000, -5);
    throw new Exception("Ожидалось исключение, но функция выполнилась успешно");
});


runTest('Скидка 150% (превышает 100%)', function() {
    calculateDiscount(1000, 150);
    throw new Exception("Ожидалось исключение, но функция выполнилась успешно");
});


runTest('Отрицательная цена (-1000 рублей)', function() {
    calculateDiscount(-1000, 10);
    throw new Exception("Ожидалось исключение, но функция выполнилась успешно");
});


runTest('Скидка 15.5% на 1200.50 рублей', function() {
    $result = calculateDiscount(1200.50, 15.5);
    $expected = 1200.50 - (1200.50 * 0.155);
    if (abs($result - $expected) > 0.0001) {
        throw new Exception("Неверный результат. Ожидалось: {$expected}, Получено: " . $result);
    }
});


runTest('Нечисловое значение цены', function() {
    calculateDiscount("abc", 10);
    throw new Exception("Ожидалось исключение, но функция выполнилась успешно");
});


runTest('Нечисловое значение процента', function() {
    calculateDiscount(1000, "xyz");
    throw new Exception("Ожидалось исключение, но функция выполнилась успешно");
});


runTest('Цена 0 рублей со скидкой 50%', function() {
    $result = calculateDiscount(0, 50);
    if ($result !== 0.0) {
        throw new Exception("Неверный результат. Ожидалось: 0, Получено: " . $result);
    }
});

echo "\n=== Все тесты завершены ===\n";

?>
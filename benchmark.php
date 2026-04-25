<?php

/**
 * Алгоритм 1: Наивный (проверка делителей до N)
 * Сложность: O(n²)
 */
function findPrimesNaive($n) {
    $primes = [];
    
    for ($i = 2; $i <= $n; $i++) {
        $isPrime = true;
        
        
        for ($j = 2; $j < $i; $j++) {
            if ($i % $j == 0) {
                $isPrime = false;
                break;
            }
        }
        
        if ($isPrime) {
            $primes[] = $i;
        }
    }
    
    return $primes;
}

/**
 * Алгоритм 2: Оптимизированный (Решето Эратосфена)
 * Сложность: O(n log log n)
 */
function findPrimesSieve($n) {
    $sieve = array_fill(0, $n + 1, true);
    $sieve[0] = $sieve[1] = false;
    
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($sieve[$i]) {
            for ($j = $i * $i; $j <= $n; $j += $i) {
                $sieve[$j] = false;
            }
        }
    }
    
    $primes = [];
    for ($i = 2; $i <= $n; $i++) {
        if ($sieve[$i]) {
            $primes[] = $i;
        }
    }
    
    return $primes;
}

/**
 * Альтернативный оптимизированный алгоритм: проверка делителей до √N
 * Сложность: O(n√n)
 */
function findPrimesOptimizedRoot($n) {
    $primes = [2];
    
    for ($i = 3; $i <= $n; $i += 2) { 
        $isPrime = true;
        $limit = (int)sqrt($i);
        
        for ($j = 2; $j <= $limit; $j++) {
            if ($i % $j == 0) {
                $isPrime = false;
                break;
            }
        }
        
        if ($isPrime) {
            $primes[] = $i;
        }
    }
    
    return $primes;
}

function benchmark($functionName, $n, $runs = 10) {
    $times = [];
    
    for ($i = 0; $i < $runs; $i++) {
        $start = microtime(true);
        $functionName($n);
        $end = microtime(true);
        $times[] = $end - $start;
    }
    
    $averageTime = array_sum($times) / $runs;
    $minTime = min($times);
    $maxTime = max($times);
    
    return [
        'average' => $averageTime,
        'min' => $minTime,
        'max' => $maxTime,
        'all' => $times
    ];
}


$N = 10000;
$RUNS = 10;


echo "БЕНЧМАРК АЛГОРИТМОВ ПОИСКА ПРОСТЫХ ЧИСЕЛ\n";
echo "N = $N, Количество запусков = $RUNS\n";


echo "1. Запуск наивного алгоритма\n";
$naiveResults = benchmark('findPrimesNaive', $N, $RUNS);
echo sprintf("   Среднее время: %.6f сек.\n", $naiveResults['average']);
echo sprintf("   Мин/Макс: %.6f / %.6f сек.\n", $naiveResults['min'], $naiveResults['max']);
echo "\n";

echo "2. Запуск оптимизированного алгоритма (Решето Эратосфена)\n";
$sieveResults = benchmark('findPrimesSieve', $N, $RUNS);
echo sprintf("   Среднее время: %.6f сек.\n", $sieveResults['average']);
echo sprintf("   Мин/Макс: %.6f / %.6f сек.\n", $sieveResults['min'], $sieveResults['max']);
echo "\n";

echo "3. Запуск оптимизированного алгоритма (Проверка до √N)\n";
$optimizedRootResults = benchmark('findPrimesOptimizedRoot', $N, $RUNS);
echo sprintf("   Среднее время: %.6f сек.\n", $optimizedRootResults['average']);
echo sprintf("   Мин/Макс: %.6f / %.6f сек.\n", $optimizedRootResults['min'], $optimizedRootResults['max']);
echo "\n";


$speedupFactorSieve = $naiveResults['average'] / $sieveResults['average'];
$speedupFactorRoot = $naiveResults['average'] / $optimizedRootResults['average'];
$speedupSieveVsRoot = $optimizedRootResults['average'] / $sieveResults['average'];


echo "КОЭФФИЦИЕНТЫ УСКОРЕНИЯ\n";
echo sprintf("Наивный -> Решето Эратосфена: %.2fx\n", $speedupFactorSieve);
echo sprintf("Наивный -> Проверка до √N: %.2fx\n", $speedupFactorRoot);
echo sprintf("Решето Эратосфена -> Проверка до √N: %.2fx \n", $speedupSieveVsRoot);


echo "ВЫВОД\n";
echo "1. Алгоритмическая сложность влияет на производительность:\n";
echo "   - Наивный: самый медленный\n";
echo "   - Проверка до √N: средний\n";
echo "   - Решето Эратосфена: самый быстрый\n\n";

echo "2. Для N = 10 000 оптимизированные алгоритмы работают в ";
echo sprintf("%.0f", $speedupFactorSieve);
echo " раз быстрее наивного\n\n";

echo "3. Практическое значение для веб-приложений:\n";
echo "   Эффективные алгоритмы уменьшают время ответа сервера\n";
echo "   Экономят ресурсы CPU при масштабировании\n";
echo "   Позволяют обрабатывать большие объемы данных\n";
echo "   Улучшают пользовательский опыт (быстрее загрузка)\n\n";

echo "ПРОВЕРКА КОРРЕКТНОСТИ\n";
$naivePrimes = findPrimesNaive($N);
$sievePrimes = findPrimesSieve($N);
$optimizedRootPrimes = findPrimesOptimizedRoot($N);

echo "Количество простых чисел до $N: " . count($naivePrimes) . "\n";
echo "Алгоритмы дают одинаковый результат: " . 
    (($naivePrimes == $sievePrimes && $sievePrimes == $optimizedRootPrimes) ? "ДА " : "НЕТ ") . "\n";
echo "Первые 10 простых чисел: " . implode(", ", array_slice($naivePrimes, 0, 10)) . "...\n";

?>
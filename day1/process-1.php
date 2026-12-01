<?php

require __DIR__ . '/../helpers.php';

$lines = readLines(__DIR__ . '/input');
$numbers = array_map('intval', $lines);

$buckets = [];

foreach ($numbers as $number) {
    $buckets[$number] = array_key_exists($number, $buckets) ? $buckets[$number] + 1 : 1;
}

uasort($buckets, function ($a, $b) {
    return ($a <=> $b) * -1;
});

$i = 0;
$mul = 1;
foreach ($buckets as $number => $count) {
    $mul *= $number;
    if (++$i > 2) break;
}

echo 'Answer: ' . $mul . PHP_EOL;

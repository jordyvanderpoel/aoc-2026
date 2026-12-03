<?php

require __DIR__ . '/../helpers.php';

const TREE = "#";

$matrix = readMatrix(__DIR__ . '/input');

# Assuming square input
$inputSize = count($matrix);
$squares = 0;

$validCell = function (int $rowIndex, int $columnIndex) use ($matrix): bool {
    return !empty($matrix[$rowIndex][$columnIndex]);
};
$hasTree = function (int $rowIndex, int $columnIndex) use ($matrix, $validCell): bool {
    return $validCell($rowIndex, $columnIndex) && $matrix[$rowIndex][$columnIndex] === TREE;
};

foreach ($matrix as $rowIndex => $row) {
    foreach ($row as $columnIndex => $cell) {
        if ($cell !== TREE) {
            continue;
        }

        for ($i = 1; $i < $inputSize; $i++) {
            if (
                $hasTree($rowIndex + $i, $columnIndex + $i) && // Far corner
                $hasTree($rowIndex, $columnIndex + $i) && // Horizontal corner
                $hasTree($rowIndex + $i, $columnIndex) // Vertical corner
            ) {
                $squares++;
            }
        }
    }
}

echo "Number of squares: " . $squares . PHP_EOL;

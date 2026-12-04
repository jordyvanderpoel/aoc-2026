<?php

require __DIR__ . '/../helpers.php';

const UNKNOWN = '?';

/**
 * @var string[][] $barcodes
 */
$barcodes = readMatrix(__DIR__ . '/input');

$numInstructions = 0;

function fitsPeriod(array $barcode, int $period): bool
{
    $slots = [];

    foreach ($barcode as $position => $color) {
        if ($color === UNKNOWN) {
            continue;
        }

        $slot = $position % $period;

        if (isset($slots[$slot]) && $slots[$slot] !== $color) {
            return false;
        }
        $slots[$slot] = $color;
    }

    return true;
}

function minInstructions(array $barcode): int
{
    for ($period = 1; ; $period++) {
        if (fitsPeriod($barcode, $period)) {
            return $period;
        }
    }
}

foreach ($barcodes as $barcode) {
    $numInstructions += minInstructions($barcode);
}

echo 'Total instructions: ' . $numInstructions . PHP_EOL;

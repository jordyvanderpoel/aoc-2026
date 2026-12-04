<?php

require __DIR__ . '/../helpers.php';

const UNKNOWN = '?';

$barcode = str_split(implode('', readLines(__DIR__ . '/input')));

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

echo 'Instructions: ' . minInstructions($barcode) . PHP_EOL;

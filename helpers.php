<?php

/**
 * Read a file as an array of lines (no trailing newlines, empty lines skipped).
 */
function readLines(string $path): array
{
    return file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}

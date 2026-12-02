<?php

/**
 * Read a file as an array of lines (no trailing newlines, empty lines skipped).
 */
function readLines(string $path): array
{
    return file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}

/**
 * Read a file as an array of single characters (trailing newline stripped).
 */
function readChars(string $path): array
{
    $content = rtrim(file_get_contents($path), "\r\n");

    return $content === '' ? [] : str_split($content);
}

<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

function convertFileEncoding(string $text, string $encFormat): string
{
    $detectedEncoding = mb_detect_encoding($text, 'auto');
    return iconv($detectedEncoding, $encFormat, $text);
}
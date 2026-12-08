<?php

declare(strict_types=1);

namespace MyApp\Core\utils;

function truncateNumber(float $number)
{
    $roundedFloat = $number > 0 ? floor($number * 100) / 100 : ceil($number * 100) / 100;
    $floatToStr = (string) $roundedFloat;
    $floatPosition = strpos($floatToStr, '.');
    return (int) ($floatPosition ? substr($floatToStr, 0, $floatPosition) : $floatToStr);
}
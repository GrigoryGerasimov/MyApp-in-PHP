<?php

declare(strict_types=1);

function isFieldPresent(array $data, string $fieldname)
{
    return !empty($data) && isset($data[$fieldname]);
}
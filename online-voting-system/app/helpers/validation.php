<?php
declare(strict_types=1);
function sanitize(string $v): string {
    return trim(filter_var($v, FILTER_SANITIZE_STRING));
}
function valid_date(string $d): bool {
    $ts = strtotime($d);
    return $ts !== false;
}
function valid_range(string $s, string $e): bool {
    return strtotime($s) !== false && strtotime($e) !== false && strtotime($s) <= strtotime($e);
}
function not_empty(array $fields, array $src): bool {
    foreach ($fields as $f) {
        if (!isset($src[$f]) || $src[$f] === '') {
            return false;
        }
    }
    return true;
}

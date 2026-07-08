<?php

$required = function (array &$errors, string $message, string $value, string $key) {
    if (empty($value)) {
        $errors[$key]["required"] = $message;
    }
};

$unique = function (array $datas, array &$errors, string $message, string $value, string $key) {
    if (in_array($value, $datas)) {
        $errors[$key]["unique"] = $message;
    }
};

$errorExist = function (array $errors): bool {
    return count($errors) !== 0;
};
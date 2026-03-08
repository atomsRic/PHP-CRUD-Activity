<?php

function validateNumber($value) {
    return is_numeric($value) && $value >= 0;
}

function computeTotal($price, $qty) {
    return floatval($price) * intval($qty);
}

function redirectTo($url) {
    header("Location: $url");
    exit();
}
?>

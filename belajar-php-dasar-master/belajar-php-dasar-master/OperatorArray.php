<?php

$first = [
    "first_name" => "Eko"
];

$last = [
    "first_name" => "Budi",
    "last_name" => "Khannesy"
];

$full = $first + $last;
var_dump($full);

$a = [
    "first_name" => "Eko",
    "last_name" => "Khannesy"
];

$b = [
    "last_name" => "Khannesy",
    "first_name" => "Eko"
];

var_dump($a == $b);
var_dump($a === $b);
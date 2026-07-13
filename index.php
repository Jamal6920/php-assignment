<?php

// 1.

$s1 = "42";

$s2 = "3.14";

echo (int)$s1 + (float)$s2;

echo "\n";



// 2.

$value = "25abc";

$casted = (int)$value;

echo $casted;

echo "\n";



// 3.

function convertAndSum($items) {

    $total = 0;

    foreach ($items as $item) {

        $total += (float)$item;

    }

    return $total;

}

echo convertAndSum(["10", "20.5", "5"]);

echo "\n";



// 4.

$s = "10";

$b = true;

$f = 5.5;

$result = $s + $b + $f;

echo $result;

echo "\n";



// 5.

function sanitizeFormInput($data) {

    return [

        "age" => (int)$data["age"],

        "price" => (float)$data["price"],

        "subscribed" => (bool)$data["subscribed"]

    ];

}



// 6.

$n = 10;

if ($n > 0) echo "Positive";

elseif ($n < 0) echo "Negative";

else echo "Zero";



// 7.

$m = 85;

if ($m >= 90) echo "A";

elseif ($m >= 80) echo "B";

elseif ($m >= 70) echo "C";

elseif ($m >= 60) echo "D";

else echo "F";



// 8.

$num = 4;

echo ($num % 2 == 0) ? "Even" : "Odd";



// 9.

$month = 2;

switch ($month) {

    case 2: echo "28 or 29 days (leap year)"; break;

    case 4: case 6: case 9: case 11: echo "30 days"; break;

    default: echo "31 days";

}



// 10.

function classifyTriangle($a, $b, $c) {

    if ($a + $b <= $c || $a + $c <= $b || $b + $c <= $a) return "Invalid";

    if ($a == $b && $b == $c) return "Equilateral";

    if ($a == $b || $b == $c || $a == $c) return "Isosceles";

    return "Scalene";

}



// 11.

function getFinalGrade($marks, $attendance) {

    if ($attendance < 75) return "Detained";

    else {

        if ($marks >= 50) return "Pass";

        else return "Fail";

    }

}



// 12.

for ($i = 1; $i <= 50; $i++) {

    if ($i % 2 == 0) echo $i . " ";

}



// 13.

$num = 5;

$fact = 1;

$i = 1;

while ($i <= $num) {

    $fact *= $i;

    $i++;

}

echo $fact;



// 14.

$inputs = [5, 2, 8, 0];

$count = 0;

$i = 0;

do {

    $val = $inputs[$i++];

    if ($val != 0) $count++;

} while ($val != 0);

echo $count;



// 15.

for ($i = 1; $i <= 5; $i++) {

    for ($j = 1; $j <= $i; $j++) echo $j . " ";

    echo "/ ";

}



// 16.

for ($n = 2; $n <= 100; $n++) {

    $prime = true;

    for ($i = 2; $i < $n; $i++) {

        if ($n % $i == 0) { $prime = false; break; }

    }

    if ($prime) echo $n . " ";

}



// 17.

function printMultiplicationTable($num, $limit) {

    for ($i = 1; $i <= $limit; $i++) {

        if (($num * $i) % 5 == 0) continue;

        echo $num * $i . " ";

    }

}



// 18.

function isPalindrome($string) {

    return $string == strrev($string);

}



// 19.

function calculateBMI($weight = 70, $height = 1.75) {

    return $weight / ($height * $height);

}



// 20.

function convertTemperature(float $value, string $unit = "C"): float {

    return ($unit == "C") ? ($value * 9/5 + 32) : (($value - 32) * 5/9);

}



// 21.

function findMedian(...$numbers) {

    sort($numbers);

    $mid = floor(count($numbers) / 2);

    return $numbers[$mid];

}



// 22.

declare(strict_types=1);

function divide(int $a, int $b): float {

    if ($b == 0) throw new Exception("Cannot divide by zero");

    return $a / $b;

}



// 23.

function generateInvoice(string $customer, array $items, float $taxRate = 0.05) {

    $sub = 0;

    foreach ($items as $p) $sub += $p;

    $tax = $sub * $taxRate;

    return ["customer" => $customer, "total" => $sub + $tax];

}



// 24.

$arr = [10, 5, 20, 2];

$min = $max = $arr[0];

foreach ($arr as $n) {

    if ($n > $max) $max = $n;

    if ($n < $min) $min = $n;

}



// 25.

$students = ["Ali" => 85, "Sara" => 45];

foreach ($students as $name => $m) {

    $grade = ($m >= 50) ? "A" : "F";

    echo "$name: $grade\n";

}



// 26.

function removeDuplicates($arr) {

    $res = [];

    foreach ($arr as $v) {

        if (!in_array($v, $res)) $res[] = $v;

    }

    return $res;

}



// 27.

function reverseWithoutBuiltin($arr) {

    $res = [];

    for ($i = count($arr) - 1; $i >= 0; $i--) $res[] = $arr[$i];

    return $res;

}



// 28.

$products = [["price" => 10, "stock" => 2], ["price" => 20, "stock" => 3]];

$total = 0;

foreach ($products as $p) $total += ($p["price"] * $p["stock"]);



// 29.

function mergeAndSortInventory($storeA, $storeB) {

    $res = array_merge($storeA, $storeB);

    ksort($res);

    return $res;

}



// 30.

$cart = [];

array_push($cart, "Apple");

array_pop($cart);

array_shift($cart);



// 31.

function combineCoordinates(...$points) {

    $x = 0; $y = 0;

    foreach ($points as [$px, $py]) {

        $x += $px; $y += $py;

    }

    return [$x, $y];